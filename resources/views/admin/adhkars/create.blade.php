@extends('layouts.admin')
@section('title') {{ __('messages.add_adhkar') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.adhkars.index') }}">{{ __('messages.adhkar') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.add_adhkar') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.add_adhkar') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.adhkars.store') }}" method="POST">
            @csrf
            @include('admin.adhkars._form')
            <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
            <a href="{{ route('admin.adhkars.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
