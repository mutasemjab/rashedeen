<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $data = Competition::withCount('participants')
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(PAGINATION_COUNT);

        return view('admin.competitions.index', compact('data', 'search'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('competition-add'), 403);
        return view('admin.competitions.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('competition-add'), 403);

        $request->validate([
            'title'              => 'required|string|max:255',
            'description'        => 'nullable|string',
            'prize'              => 'nullable|string|max:255',
            'prize_image'        => 'nullable|image|max:2048',
            'starts_at'          => 'required|date',
            'ends_at'            => 'required|date|after:starts_at',
            'time_limit_minutes' => 'required|integer|min:1',
            'status'             => 'required|in:draft,active,ended',
            // Questions
            'questions'          => 'required|array|min:1',
            'questions.*.question'       => 'required|string',
            'questions.*.options'        => 'required|array|size:4',
            'questions.*.options.*'      => 'required|string',
            'questions.*.correct_option' => 'required|integer|between:0,3',
            'questions.*.points'         => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $data = $request->only(['title', 'description', 'prize', 'starts_at', 'ends_at', 'time_limit_minutes', 'status']);

            if ($request->hasFile('prize_image')) {
                $data['prize_image'] = $request->file('prize_image')->store('competitions', 'public');
            }

            $competition = Competition::create($data);

            foreach ($request->questions as $index => $q) {
                $competition->questions()->create([
                    'question'       => $q['question'],
                    'options'        => $q['options'],
                    'correct_option' => $q['correct_option'],
                    'points'         => $q['points'] ?? 10,
                    'sort_order'     => $index,
                ]);
            }
        });

        return redirect()->route('admin.competitions.index')->with('success', __('messages.created_successfully'));
    }

    public function show(Competition $competition)
    {
        $competition->load('questions');
        $leaderboard = $competition->leaderboard()->with('user')->take(50)->get();
        return view('admin.competitions.show', compact('competition', 'leaderboard'));
    }

    public function edit(Competition $competition)
    {
        abort_unless(auth()->user()->can('competition-edit'), 403);
        $competition->load('questions');
        return view('admin.competitions.edit', compact('competition'));
    }

    public function update(Request $request, Competition $competition)
    {
        abort_unless(auth()->user()->can('competition-edit'), 403);

        $request->validate([
            'title'              => 'required|string|max:255',
            'description'        => 'nullable|string',
            'prize'              => 'nullable|string|max:255',
            'prize_image'        => 'nullable|image|max:2048',
            'starts_at'          => 'required|date',
            'ends_at'            => 'required|date|after:starts_at',
            'time_limit_minutes' => 'required|integer|min:1',
            'status'             => 'required|in:draft,active,ended',
        ]);

        $data = $request->only(['title', 'description', 'prize', 'starts_at', 'ends_at', 'time_limit_minutes', 'status']);

        if ($request->hasFile('prize_image')) {
            if ($competition->prize_image) Storage::disk('public')->delete($competition->prize_image);
            $data['prize_image'] = $request->file('prize_image')->store('competitions', 'public');
        }

        $competition->update($data);

        return redirect()->route('admin.competitions.show', $competition)->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Competition $competition)
    {
        abort_unless(auth()->user()->can('competition-delete'), 403);
        if ($competition->prize_image) Storage::disk('public')->delete($competition->prize_image);
        $competition->delete();

        return redirect()->route('admin.competitions.index')->with('success', __('messages.deleted_successfully'));
    }

    public function destroyQuestion(CompetitionQuestion $question)
    {
        abort_unless(auth()->user()->can('competition-edit'), 403);
        $competitionId = $question->competition_id;
        $question->delete();

        return redirect()->route('admin.competitions.show', $competitionId)->with('success', __('messages.deleted_successfully'));
    }
}
