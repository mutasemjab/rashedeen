@extends('layouts.admin')
@section('title') {{ __('messages.add_sermon') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.sermons.index') }}">{{ __('messages.sermons') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.add_sermon') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.add_sermon') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.sermons.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.sermons._form')
            <button type="submit" class="btn btn-success">{{ __('messages.Submit') }}</button>
            <a href="{{ route('admin.sermons.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
