@extends('layouts.admin')
@section('title') {{ __('messages.Edit') }} {{ __('messages.users') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('users.index') }}">{{ __('messages.users') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.Edit') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.Edit') }} {{ __('messages.users') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.users._form', ['model' => $user])
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
