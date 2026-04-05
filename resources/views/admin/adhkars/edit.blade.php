@extends('layouts.admin')
@section('title') {{ __('messages.edit_adhkar') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('admin.adhkars.index') }}">{{ __('messages.adhkar') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.edit_adhkar') }} @endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ __('messages.edit_adhkar') }}</h3></div>
    <div class="card-body">
        @include('admin.includes.alerts.success')
        <form action="{{ route('admin.adhkars.update', $adhkar) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.adhkars._form', ['model' => $adhkar])
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('admin.adhkars.index') }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </form>
    </div>
</div>
@endsection
