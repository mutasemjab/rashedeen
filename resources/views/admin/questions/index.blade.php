@extends('layouts.admin')
@section('title') {{ __('messages.questions') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.questions') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.questions') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        <form action="{{ route('admin.questions.index') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="{{ __('messages.Search') }}" value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">{{ __('messages.all') }}</option>
                        <option value="answered" {{ $status == 'answered' ? 'selected' : '' }}>{{ __('messages.answered') }}</option>
                        <option value="unanswered" {{ $status == 'unanswered' ? 'selected' : '' }}>{{ __('messages.unanswered') }}</option>
                        <option value="hidden" {{ $status == 'hidden' ? 'selected' : '' }}>{{ __('messages.hidden') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary btn-block" type="submit">{{ __('messages.Search') }}</button>
                </div>
            </div>
        </form>

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th>{{ __('messages.question') }}</th>
                    <th>{{ __('messages.User') }}</th>
                    <th>{{ __('messages.answers') }}</th>
                    <th>{{ __('messages.views') }}</th>
                    <th>{{ __('messages.Status') }}</th>
                    <th>{{ __('messages.Date') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $question)
                <tr>
                    <td>{{ Str::limit($question->title, 60) }}</td>
                    <td>{{ $question->user->name }}</td>
                    <td><span class="badge badge-info">{{ $question->answers_count }}</span></td>
                    <td>{{ number_format($question->views) }}</td>
                    <td>
                        @if(!$question->is_published)
                            <span class="badge badge-warning">{{ __('messages.hidden') }}</span>
                        @elseif($question->is_answered)
                            <span class="badge badge-success">{{ __('messages.answered') }}</span>
                        @else
                            <span class="badge badge-secondary">{{ __('messages.unanswered') }}</span>
                        @endif
                    </td>
                    <td>{{ $question->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.questions.show', $question) }}" class="btn btn-sm btn-info">{{ __('messages.Show') }}</a>
                        @can('question-edit')
                        <form action="{{ route('admin.questions.toggle-publish', $question) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-warning">{{ __('messages.toggle_publish') }}</button>
                        </form>
                        @endcan
                        @can('question-delete')
                        <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $data->appends(request()->query())->links() }}
        @else
        <p class="text-center text-muted py-4">{{ __('messages.No_data') }}</p>
        @endif
    </div>
</div>
@endsection
