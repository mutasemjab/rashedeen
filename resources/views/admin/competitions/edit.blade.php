@extends('layouts.admin')
@section('title') {{ __('messages.edit_competition') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.competitions.show', $competition) }}">{{ $competition->title }}</a> @endsection
@section('contentheaderactive') {{ __('messages.edit_competition') }} @endsection

@section('content')
<form action="{{ route('admin.competitions.update', $competition) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card">
        <div class="card-header"><h4>{{ __('messages.edit_competition') }}</h4></div>
        <div class="card-body">
            @include('admin.includes.alerts.success')
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>{{ __('messages.Name') }}</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $competition->title) }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.competition_status') }}</label>
                        <select name="status" class="form-control">
                            @foreach(['draft','active','ended'] as $s)
                            <option value="{{ $s }}" {{ old('status', $competition->status) == $s ? 'selected' : '' }}>
                                {{ __('messages.status_'.$s) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.starts_at') }}</label>
                        <input type="datetime-local" name="starts_at" class="form-control"
                               value="{{ old('starts_at', \Carbon\Carbon::parse($competition->starts_at)->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.ends_at') }}</label>
                        <input type="datetime-local" name="ends_at" class="form-control"
                               value="{{ old('ends_at', \Carbon\Carbon::parse($competition->ends_at)->format('Y-m-d\TH:i')) }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.time_limit') }}</label>
                        <input type="number" name="time_limit_minutes" class="form-control" min="1"
                               value="{{ old('time_limit_minutes', $competition->time_limit_minutes) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.prize') }}</label>
                        <input type="text" name="prize" class="form-control" value="{{ old('prize', $competition->prize) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.image') }}</label>
                        <input type="file" name="prize_image" class="form-control-file" accept="image/*">
                        @if($competition->prize_image)
                            <img src="{{ asset('storage/'.$competition->prize_image) }}" height="60" class="mt-1 rounded">
                        @endif
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>{{ __('messages.description') }}</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $competition->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">{{ __('messages.Update') }}</button>
            <a href="{{ route('admin.competitions.show', $competition) }}" class="btn btn-secondary">{{ __('messages.Cancel') }}</a>
        </div>
    </div>
</form>
@endsection
