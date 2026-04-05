<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>{{ __('messages.Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $model->title ?? '') }}" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.sheikh') }}</label>
            <select name="sheikh_id" class="form-control">
                <option value="">-- {{ __('messages.select') }} --</option>
                @foreach($sheikhs as $s)
                <option value="{{ $s->id }}" {{ old('sheikh_id', $model->sheikh_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->name_ar }}
                </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.lesson_category') }}</label>
            <select name="category_id" class="form-control">
                <option value="">-- {{ __('messages.select') }} --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $model->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name_ar }}
                </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.series_name') }}</label>
            <input type="text" name="series_name" class="form-control" value="{{ old('series_name', $model->series_name ?? '') }}">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>{{ __('messages.episode_number') }}</label>
            <input type="number" name="episode_number" class="form-control" min="1"
                   value="{{ old('episode_number', $model->episode_number ?? '') }}">
        </div>
    </div>
    <div class="col-md-2 d-flex align-items-center mt-2">
        <div class="form-check">
            <input type="checkbox" name="is_published" id="is_published" class="form-check-input"
                   value="1" {{ old('is_published', ($model->is_published ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}>
            <label for="is_published" class="form-check-label">{{ __('messages.published') }}</label>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('messages.video_url') }} <span class="text-danger">*</span></label>
            <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror"
                   value="{{ old('video_url', $model->video_url ?? '') }}" required>
            @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-group">
            <label>{{ __('messages.description') }}</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $model->description ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.duration') }}</label>
            <input type="number" name="duration_seconds" class="form-control" min="0"
                   value="{{ old('duration_seconds', $model->duration_seconds ?? '') }}">
        </div>
        <div class="form-group">
            <label>{{ __('messages.thumbnail') }}</label>
            <input type="file" name="thumbnail" class="form-control-file" accept="image/*">
            @if(!empty($model->thumbnail))
                <img src="{{ asset('storage/'.$model->thumbnail) }}" class="mt-2 rounded" height="70">
            @endif
        </div>
    </div>
</div>
