@extends('layouts.admin')
@section('title') {{ __('messages.adhkar') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.adhkar') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.adhkar') }}</h3>
        @can('adhkar-add')
        <a href="{{ route('admin.adhkars.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.add_adhkar') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        <form action="{{ route('admin.adhkars.index') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="{{ __('messages.Search') }}" value="{{ $search }}">
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-control">
                        <option value="">{{ __('messages.all') }} {{ __('messages.adhkar_categories') }}</option>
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
                    <th>{{ __('messages.adhkar_category') }}</th>
                    <th>{{ __('messages.adhkar_text') }}</th>
                    <th>{{ __('messages.source') }}</th>
                    <th>{{ __('messages.repeat_count') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $dhikr)
                <tr>
                    <td><span class="badge badge-info">{{ $dhikr->category->name_ar }}</span></td>
                    <td style="max-width:350px;direction:rtl">{{ Str::limit($dhikr->text, 80) }}</td>
                    <td>{{ $dhikr->source ?? '—' }}</td>
                    <td>{{ $dhikr->repeat_count }}×</td>
                    <td>
                        @can('adhkar-edit')
                        <a href="{{ route('admin.adhkars.edit', $dhikr) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                        @endcan
                        @can('adhkar-delete')
                        <form action="{{ route('admin.adhkars.destroy', $dhikr) }}" method="POST" class="d-inline"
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
