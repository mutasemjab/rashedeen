@extends('layouts.admin')
@section('title') {{ __('messages.sermons') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.sermons') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.sermons') }}</h3>
        @can('sermon-add')
        <a href="{{ route('admin.sermons.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.add_sermon') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        <form action="{{ route('admin.sermons.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.Search') }}" value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">{{ __('messages.Search') }}</button>
                </div>
            </div>
        </form>

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th style="width:80px">{{ __('messages.thumbnail') }}</th>
                    <th>{{ __('messages.Name') }}</th>
                    <th>{{ __('messages.sheikh') }}</th>
                    <th>{{ __('messages.sermon_date') }}</th>
                    <th>{{ __('messages.views') }}</th>
                    <th>{{ __('messages.Status') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $sermon)
                <tr>
                    <td>
                        @if($sermon->thumbnail)
                            <img src="{{ asset('storage/'.$sermon->thumbnail) }}" height="45" class="rounded">
                        @else
                            <i class="fas fa-video fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>{{ $sermon->title }}</td>
                    <td>{{ $sermon->sheikh->name_ar ?? '—' }}</td>
                    <td>{{ $sermon->sermon_date?->format('Y-m-d') ?? '—' }}</td>
                    <td>{{ number_format($sermon->views) }}</td>
                    <td>
                        <span class="badge badge-{{ $sermon->is_published ? 'success' : 'warning' }}">
                            {{ $sermon->is_published ? __('messages.published') : __('messages.hidden') }}
                        </span>
                    </td>
                    <td>
                        @can('sermon-edit')
                        <a href="{{ route('admin.sermons.edit', $sermon) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                        @endcan
                        @can('sermon-delete')
                        <form action="{{ route('admin.sermons.destroy', $sermon) }}" method="POST" class="d-inline"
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
        {{ $data->appends(['search' => $search])->links() }}
        @else
        <p class="text-center text-muted py-4">{{ __('messages.No_data') }}</p>
        @endif
    </div>
</div>
@endsection
