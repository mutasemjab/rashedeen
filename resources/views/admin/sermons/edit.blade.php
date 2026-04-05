@extends('layouts.admin')
@section('title') {{ __('messages.edit_sermon') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.sermons.index') }}">{{ __('messages.sermons') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.edit_sermon') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.edit_sermon') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.sermons.update', $sermon) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.sermons._form', ['model' => $sermon])
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('admin.sermons.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
