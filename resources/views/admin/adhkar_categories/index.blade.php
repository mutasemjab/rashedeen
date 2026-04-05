@extends('layouts.admin')
@section('title') {{ __('messages.adhkar_categories') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.adhkar_categories') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.adhkar_categories') }}</h3>
        @can('adhkar-add')
        <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#createModal">
            <i class="fas fa-plus"></i> {{ __('messages.add_adhkar_category') }}
        </button>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th>{{ __('messages.Name_ar') }}</th>
                    <th>{{ __('messages.Name_en') }}</th>
                    <th>{{ __('messages.active') }}</th>
                    <th>{{ __('messages.sort_order') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $cat)
                <tr>
                    <td>
                        @if($cat->color)
                            <span class="badge" style="background:{{ $cat->color }}">{{ $cat->name_ar }}</span>
                        @else
                            {{ $cat->name_ar }}
                        @endif
                    </td>
                    <td>{{ $cat->name }}</td>
                    <td>
                        <span class="badge badge-{{ $cat->is_active ? 'success' : 'secondary' }}">
                            {{ $cat->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </td>
                    <td>{{ $cat->sort_order }}</td>
                    <td>
                        @can('adhkar-edit')
                        <button class="btn btn-sm btn-primary" data-toggle="modal"
                                data-target="#editModal{{ $cat->id }}">{{ __('messages.Edit') }}</button>
                        @endcan
                        @can('adhkar-delete')
                        <form action="{{ route('admin.adhkar-categories.destroy', $cat) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
                        </form>
                        @endcan
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ __('messages.edit_adhkar_category') }}</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <form action="{{ route('admin.adhkar-categories.update', $cat) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    @include('admin.adhkar_categories._form', ['model' => $cat])
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.Cancel') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-center text-muted py-4">{{ __('messages.No_data') }}</p>
        @endif
    </div>
</div>

{{-- Create Modal --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('messages.add_adhkar_category') }}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.adhkar-categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @include('admin.adhkar_categories._form')
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.Cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
