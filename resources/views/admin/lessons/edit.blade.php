@extends('layouts.admin')
@section('title') {{ __('messages.edit_lesson') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.lessons.index') }}">{{ __('messages.lessons') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.edit_lesson') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.edit_lesson') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.lessons.update', $lesson) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.lessons._form', ['model' => $lesson])
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
