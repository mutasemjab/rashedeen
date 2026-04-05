@extends('layouts.admin')
@section('title') {{ __('messages.sheikhs') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.sheikhs') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.sheikhs') }}</h3>
        @can('sheikh-add')
        <a href="{{ route('admin.sheikhs.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.add_sheikh') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        <form action="{{ route('admin.sheikhs.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.Search') }}" value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">{{ __('messages.Search') }}</button>
                    @if($search)
                        <a href="{{ route('admin.sheikhs.index') }}" class="btn btn-secondary">✕</a>
                    @endif
                </div>
            </div>
        </form>

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th style="width:60px">{{ __('messages.image') }}</th>
                    <th>{{ __('messages.Name_ar') }}</th>
                    <th>{{ __('messages.Name_en') }}</th>
                    <th>{{ __('messages.country') }}</th>
                    <th>{{ __('messages.active') }}</th>
                    <th>{{ __('messages.sort_order') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $sheikh)
                <tr>
                    <td>
                        @if($sheikh->image)
                            <img src="{{ asset('storage/'.$sheikh->image) }}" width="45" height="45" class="img-circle">
                        @else
                            <span class="badge badge-secondary">—</span>
                        @endif
                    </td>
                    <td>{{ $sheikh->name_ar }}</td>
                    <td>{{ $sheikh->name }}</td>
                    <td>{{ $sheikh->country ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $sheikh->is_active ? 'success' : 'secondary' }}">
                            {{ $sheikh->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </td>
                    <td>{{ $sheikh->sort_order }}</td>
                    <td>
                        @can('sheikh-edit')
                        <a href="{{ route('admin.sheikhs.edit', $sheikh) }}" class="btn btn-sm btn-primary">
                            {{ __('messages.Edit') }}
                        </a>
                        @endcan
                        @can('sheikh-delete')
                        <form action="{{ route('admin.sheikhs.destroy', $sheikh) }}" method="POST" class="d-inline"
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
