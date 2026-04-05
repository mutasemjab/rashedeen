@extends('layouts.admin')
@section('title') {{ __('messages.lesson_categories') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.lesson_categories') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.lesson_categories') }}</h3>
        @can('lesson-add')
        <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#createModal">
            <i class="fas fa-plus"></i> {{ __('messages.Add_New') }}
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
                    <td>{{ $cat->name_ar }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>
                        <span class="badge badge-{{ $cat->is_active ? 'success' : 'secondary' }}">
                            {{ $cat->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </td>
                    <td>{{ $cat->sort_order }}</td>
                    <td>
                        @can('lesson-edit')
                        <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editModal{{ $cat->id }}">
                            {{ __('messages.Edit') }}
                        </button>
                        @endcan
                        @can('lesson-delete')
                        <form action="{{ route('admin.lesson-categories.destroy', $cat) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                {{-- Edit Modal --}}
                <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('messages.Edit') }}</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <form action="{{ route('admin.lesson-categories.update', $cat) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>{{ __('messages.Name_ar') }}</label>
                                    <input type="text" name="name_ar" class="form-control" value="{{ $cat->name_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('messages.Name_en') }}</label>
                                    <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('messages.sort_order') }}</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ $cat->sort_order }}">
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $cat->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ __('messages.active') }}</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.Cancel') }}</button>
                            </div>
                        </form>
                    </div></div>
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
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">{{ __('messages.lesson_category') }}</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form action="{{ route('admin.lesson-categories.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>{{ __('messages.Name_ar') }}</label>
                    <input type="text" name="name_ar" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>{{ __('messages.Name_en') }}</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>{{ __('messages.sort_order') }}</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                    <label class="form-check-label">{{ __('messages.active') }}</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.Cancel') }}</button>
            </div>
        </form>
    </div></div>
</div>
@endsection
