@extends('layouts.admin')
@section('title') {{ __('messages.add_lesson') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.lessons.index') }}">{{ __('messages.lessons') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.add_lesson') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.add_lesson') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.lessons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.lessons._form')
            <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
            <a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
