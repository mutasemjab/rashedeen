<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $data = Question::with('user')
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($status === 'answered', fn($q) => $q->where('is_answered', true))
            ->when($status === 'unanswered', fn($q) => $q->where('is_answered', false))
            ->when($status === 'hidden', fn($q) => $q->where('is_published', false))
            ->latest()
            ->paginate(PAGINATION_COUNT);

        return view('admin.questions.index', compact('data', 'search', 'status'));
    }

    public function show(Question $question)
    {
        $question->load(['user', 'answers.user', 'comments.user']);
        return view('admin.questions.show', compact('question'));
    }

    public function togglePublish(Question $question)
    {
        abort_unless(auth()->user()->can('question-edit'), 403);
        $question->update(['is_published' => !$question->is_published]);

        return redirect()->back()->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Question $question)
    {
        abort_unless(auth()->user()->can('question-delete'), 403);
        $question->delete();

        return redirect()->route('admin.questions.index')->with('success', __('messages.deleted_successfully'));
    }

    public function markBestAnswer(Answer $answer)
    {
        abort_unless(auth()->user()->can('question-edit'), 403);
        $answer->markAsBest();

        return redirect()->back()->with('success', __('messages.updated_successfully'));
    }

    public function destroyAnswer(Answer $answer)
    {
        abort_unless(auth()->user()->can('question-delete'), 403);
        $questionId = $answer->question_id;
        $answer->delete();

        return redirect()->route('admin.questions.show', $questionId)->with('success', __('messages.deleted_successfully'));
    }
}
