@extends('layouts.admin')
@section('title') {{ __('messages.Add_New') }} {{ __('messages.users') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('users.index') }}">{{ __('messages.users') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.Add_New') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.Add_New') }} {{ __('messages.users') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.users._form')
            <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
