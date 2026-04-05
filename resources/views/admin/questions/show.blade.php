@extends('layouts.admin')
@section('title') {{ __('messages.question') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.questions.index') }}">{{ __('messages.questions') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.question') }} @endsection

@section('content')
{{-- Question Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>{{ $question->title }}</h4>
        <div>
            @can('question-edit')
            <form action="{{ route('admin.questions.toggle-publish', $question) }}" method="POST" class="d-inline">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm btn-{{ $question->is_published ? 'warning' : 'success' }}">
                    {{ $question->is_published ? __('messages.hidden') : __('messages.published') }}
                </button>
            </form>
            @endcan
            @can('question-delete')
            <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
            </form>
            @endcan
        </div>
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <div class="d-flex align-items-center mb-3">
            <strong>{{ __('messages.User') }}:</strong>&nbsp;{{ $question->user->name }}
            <span class="ml-3 text-muted">{{ $question->created_at->diffForHumans() }}</span>
            <span class="ml-3"><i class="fas fa-eye"></i> {{ number_format($question->views) }}</span>
        </div>
        <p class="lead" style="direction:rtl">{{ $question->body }}</p>
        @if($question->image)
            <img src="{{ asset('storage/'.$question->image) }}" class="img-fluid rounded" style="max-height:300px">
        @endif
    </div>
</div>

{{-- Answers --}}
<div class="card">
    <div class="card-header">
        <h5>{{ __('messages.answers') }} ({{ $question->answers->count() }})</h5>
    </div>
    <div class="card-body">
        @forelse($question->answers as $answer)
        <div class="card mb-3 border-{{ $answer->is_best ? 'success' : 'light' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $answer->user->name }}</strong>
                        <span class="text-muted ml-2">{{ $answer->created_at->diffForHumans() }}</span>
                        @if($answer->is_best)
                            <span class="badge badge-success ml-2">{{ __('messages.best_answer') }}</span>
                        @endif
                    </div>
                    <div>
                        @if(!$answer->is_best)
                        @can('question-edit')
                        <form action="{{ route('admin.questions.best-answer', $answer) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-success">{{ __('messages.mark_best_answer') }}</button>
                        </form>
                        @endcan
                        @endif
                        @can('question-delete')
                        <form action="{{ route('admin.questions.destroy-answer', $answer) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
                        </form>
                        @endcan
                    </div>
                </div>
                <p class="mt-2 mb-0" style="direction:rtl">{{ $answer->body }}</p>
            </div>
        </div>
        @empty
        <p class="text-muted">{{ __('messages.No_data') }}</p>
        @endforelse
    </div>
</div>

{{-- Comments --}}
@if($question->comments->count())
<div class="card">
    <div class="card-header"><h5>{{ __('messages.comments') }} ({{ $question->comments->count() }})</h5></div>
    <div class="card-body">
        @foreach($question->comments as $comment)
        <div class="media mb-3">
            <div class="media-body">
                <strong>{{ $comment->user->name }}</strong>
                <span class="text-muted ml-2 small">{{ $comment->created_at->diffForHumans() }}</span>
                <p class="mb-0" style="direction:rtl">{{ $comment->body }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
