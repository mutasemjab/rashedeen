@extends('layouts.admin')
@section('title') {{ __('messages.lessons') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.lessons') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.lessons') }}</h3>
        @can('lesson-add')
        <a href="{{ route('admin.lessons.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.add_lesson') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.lessons.index') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="{{ __('messages.Search') }}" value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="sheikh_id" class="form-control">
                        <option value="">{{ __('messages.all') }} {{ __('messages.sheikhs') }}</option>
                        @foreach($sheikhs as $s)
                        <option value="{{ $s->id }}" {{ $sheikhId == $s->id ? 'selected' : '' }}>{{ $s->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-control">
                        <option value="">{{ __('messages.all') }} {{ __('messages.lesson_categories') }}</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary btn-block" type="submit">{{ __('messages.Search') }}</button>
                </div>
            </div>
        </form>

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th style="width:70px">{{ __('messages.thumbnail') }}</th>
                    <th>{{ __('messages.Name') }}</th>
                    <th>{{ __('messages.sheikh') }}</th>
                    <th>{{ __('messages.series_name') }}</th>
                    <th>{{ __('messages.views') }}</th>
                    <th>{{ __('messages.Status') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $lesson)
                <tr>
                    <td>
                        @if($lesson->thumbnail)
                            <img src="{{ asset('storage/'.$lesson->thumbnail) }}" height="45" class="rounded">
                        @else
                            <i class="fas fa-play-circle fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>
                        {{ $lesson->title }}
                        @if($lesson->episode_number)
                            <span class="badge badge-light">#{{ $lesson->episode_number }}</span>
                        @endif
                    </td>
                    <td>{{ $lesson->sheikh->name_ar ?? '—' }}</td>
                    <td>{{ $lesson->series_name ?? '—' }}</td>
                    <td>{{ number_format($lesson->views) }}</td>
                    <td>
                        <span class="badge badge-{{ $lesson->is_published ? 'success' : 'warning' }}">
                            {{ $lesson->is_published ? __('messages.published') : __('messages.hidden') }}
                        </span>
                    </td>
                    <td>
                        @can('lesson-edit')
                        <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                        @endcan
                        @can('lesson-delete')
                        <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST" class="d-inline"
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
