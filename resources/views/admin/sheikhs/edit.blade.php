@extends('layouts.admin')
@section('title') {{ __('messages.edit_sheikh') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.sheikhs.index') }}">{{ __('messages.sheikhs') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.edit_sheikh') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.edit_sheikh') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.sheikhs.update', $sheikh) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.sheikhs._form', ['model' => $sheikh])
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('admin.sheikhs.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
