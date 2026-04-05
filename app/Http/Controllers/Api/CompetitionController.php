<?php

namespace App\Http\Controllers\Api;

use App\Models\Competition;
use App\Models\CompetitionParticipant;
use App\Models\CompetitionParticipantAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompetitionController extends BaseApiController
{
    /** GET /api/competitions?status=active */
    public function index(Request $request)
    {
        $competitions = Competition::withCount('participants')
            ->when(
                $request->get('status', 'active') === 'active',
                fn($q) => $q->active(),
                fn($q) => $q->where('status', $request->status ?? 'active')
            )
            ->latest()
            ->paginate(10);

        return $this->paginated($competitions->through(fn($c) => $this->competitionResource($c)));
    }

    /** GET /api/competitions/{id} */
    public function show(Competition $competition)
    {
        $competition->loadCount('participants');

        // Questions without correct_option (hidden by Model $hidden)
        $questions = $competition->questions()
            ->get()
            ->map(fn($q) => [
                'id'           => $q->id,
                'question'     => $q->question,
                'options'      => $q->options,
                'points'       => $q->points,
                'surah_number' => $q->surah_number,
                'ayah_number'  => $q->ayah_number,
                'sort_order'   => $q->sort_order,
            ]);

        return $this->success([
            'competition' => $this->competitionResource($competition),
            'questions'   => $questions,
        ]);
    }

    /** POST /api/competitions/{id}/start — بدء المسابقة */
    public function start(Request $request, Competition $competition)
    {
        if (!$competition->isActive()) {
            return $this->error('هذه المسابقة غير متاحة الآن', 422);
        }

        $user = $request->user();

        $existing = CompetitionParticipant::where([
            'competition_id' => $competition->id,
            'user_id'        => $user->id,
        ])->first();

        if ($existing?->isCompleted()) {
            return $this->error('لقد شاركت في هذه المسابقة من قبل', 422);
        }

        if (!$existing) {
            $existing = CompetitionParticipant::create([
                'competition_id'  => $competition->id,
                'user_id'         => $user->id,
                'total_questions' => $competition->questions()->count(),
            ]);
            $competition->increment('participants_count');
        }

        return $this->success([
            'participant_id'     => $existing->id,
            'time_limit_minutes' => $competition->time_limit_minutes,
            'total_questions'    => $existing->total_questions,
        ], 'تم البدء في المسابقة');
    }

    /** POST /api/competitions/{id}/submit — رفع الإجابات */
    public function submit(Request $request, Competition $competition)
    {
        if (!$competition->isActive()) {
            return $this->error('انتهت مدة المسابقة', 422);
        }

        $request->validate([
            'answers'              => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:competition_questions,id',
            'answers.*.chosen_option' => 'required|integer|between:0,3',
            'time_taken_seconds'   => 'nullable|integer|min:0',
        ]);

        $user = $request->user();

        $participant = CompetitionParticipant::where([
            'competition_id' => $competition->id,
            'user_id'        => $user->id,
        ])->first();

        if (!$participant) {
            return $this->error('يجب بدء المسابقة أولاً', 422);
        }

        if ($participant->isCompleted()) {
            return $this->error('لقد أرسلت إجاباتك بالفعل', 422);
        }

        // Load questions with correct answers
        $questions = $competition->questions()->get()->keyBy('id');

        $score          = 0;
        $correctAnswers = 0;
        $answerRecords  = [];

        DB::transaction(function () use ($request, $participant, $questions, &$score, &$correctAnswers, &$answerRecords) {
            foreach ($request->answers as $answer) {
                $question  = $questions->get($answer['question_id']);
                if (!$question) continue;

                $isCorrect = (int) $answer['chosen_option'] === $question->correct_option;
                if ($isCorrect) {
                    $score += $question->points;
                    $correctAnswers++;
                }

                $answerRecords[] = [
                    'participant_id' => $participant->id,
                    'question_id'    => $question->id,
                    'chosen_option'  => $answer['chosen_option'],
                    'is_correct'     => $isCorrect,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            // Bulk insert answers
            CompetitionParticipantAnswer::upsert(
                $answerRecords,
                ['participant_id', 'question_id'],
                ['chosen_option', 'is_correct']
            );

            $participant->update([
                'score'             => $score,
                'correct_answers'   => $correctAnswers,
                'time_taken_seconds' => $request->time_taken_seconds,
                'completed_at'      => now(),
            ]);
        });

        // Give points to user
        $user->addPoints($score);

        // User rank
        $rank = CompetitionParticipant::where('competition_id', $competition->id)
            ->where('score', '>', $score)
            ->count() + 1;

        return $this->success([
            'score'           => $score,
            'correct_answers' => $correctAnswers,
            'total_questions' => $participant->total_questions,
            'rank'            => $rank,
            'points_earned'   => $score,
        ], 'تم إرسال إجاباتك');
    }

    /** GET /api/competitions/{id}/leaderboard */
    public function leaderboard(Competition $competition)
    {
        $leaderboard = $competition->leaderboard()
            ->with('user:id,name,avatar')
            ->take(50)
            ->get()
            ->map(fn($p, $i) => [
                'rank'             => $i + 1,
                'score'            => $p->score,
                'correct_answers'  => $p->correct_answers,
                'total_questions'  => $p->total_questions,
                'time_taken'       => $p->time_taken_seconds,
                'user'             => [
                    'id'     => $p->user->id,
                    'name'   => $p->user->name,
                    'avatar' => $p->user->avatar_url,
                ],
            ]);

        return $this->success($leaderboard);
    }

    /** GET /api/competitions/{id}/my-result — نتيجة المستخدم */
    public function myResult(Request $request, Competition $competition)
    {
        $participant = CompetitionParticipant::where([
            'competition_id' => $competition->id,
            'user_id'        => $request->user()->id,
        ])->with('answers.question')->first();

        if (!$participant) {
            return $this->error('لم تشارك في هذه المسابقة', 404);
        }

        $rank = CompetitionParticipant::where('competition_id', $competition->id)
            ->where('score', '>', $participant->score)
            ->count() + 1;

        return $this->success([
            'score'           => $participant->score,
            'correct_answers' => $participant->correct_answers,
            'total_questions' => $participant->total_questions,
            'rank'            => $rank,
            'completed_at'    => $participant->completed_at?->format('Y-m-d H:i'),
            'answers'         => $participant->answers->map(fn($a) => [
                'question'       => $a->question->question,
                'chosen_option'  => $a->chosen_option,
                'is_correct'     => $a->is_correct,
            ]),
        ]);
    }

    private function competitionResource(Competition $competition): array
    {
        return [
            'id'                 => $competition->id,
            'title'              => $competition->title,
            'description'        => $competition->description,
            'prize'              => $competition->prize,
            'prize_image'        => $competition->prize_image ? asset('storage/' . $competition->prize_image) : null,
            'starts_at'          => $competition->starts_at->format('Y-m-d H:i'),
            'ends_at'            => $competition->ends_at->format('Y-m-d H:i'),
            'time_limit_minutes' => $competition->time_limit_minutes,
            'status'             => $competition->status,
            'is_active'          => $competition->isActive(),
            'participants_count' => $competition->participants_count,
        ];
    }
}
