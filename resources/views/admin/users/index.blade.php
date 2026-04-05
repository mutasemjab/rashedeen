@extends('layouts.admin')
@section('title') {{ __('messages.users') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.users') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.users') }}</h3>
        @can('user-add')
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.Add_New') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        <form action="{{ route('users.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="{{ __('messages.Search by name or phone') }}"
                       value="{{ $search }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">{{ __('messages.Search') }}</button>
                    @if($search)
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">✕</a>
                    @endif
                </div>
            </div>
        </form>

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th style="width:55px">{{ __('messages.image') }}</th>
                    <th>{{ __('messages.Name') }}</th>
                    <th>{{ __('messages.Phone') }}</th>
                    <th>{{ __('messages.Email') }}</th>
                    <th>{{ __('messages.country') }}</th>
                    <th>{{ __('messages.points') }}</th>
                    <th>{{ __('messages.Status') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $user)
                <tr>
                    <td>
                        @if($user->avatar)
                            <img src="{{ asset('storage/'.$user->avatar) }}" width="40" height="40" class="img-circle">
                        @else
                            <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px">
                                <i class="fas fa-user text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->email ?? '—' }}</td>
                    <td>{{ $user->city ? $user->city.', '.$user->country : ($user->country ?? '—') }}</td>
                    <td><span class="badge badge-warning">{{ number_format($user->points) }}</span></td>
                    <td>
                        <span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                            {{ $user->status === 'active' ? __('messages.active') : __('messages.Cancelled') }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">{{ __('messages.Show') }}</a>
                        @can('user-edit')
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                        @endcan
                        @can('user-delete')
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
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
