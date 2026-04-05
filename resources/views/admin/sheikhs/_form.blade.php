<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.Name_ar') }} <span class="text-danger">*</span></label>
            <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                   value="{{ old('name_ar', $model->name_ar ?? '') }}" required>
            @error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.Name_en') }} <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $model->name ?? '') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.country') }}</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', $model->country ?? '') }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('messages.sort_order') }}</label>
            <input type="number" name="sort_order" class="form-control" min="0"
                   value="{{ old('sort_order', $model->sort_order ?? 0) }}">
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-center mt-2">
        <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                   value="1" {{ old('is_active', ($model->is_active ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">{{ __('messages.active') }}</label>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('messages.bio') }}</label>
            <textarea name="bio" class="form-control" rows="3">{{ old('bio', $model->bio ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.image') }}</label>
            <input type="file" name="image" class="form-control-file @error('image') is-invalid @enderror" accept="image/*">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if(!empty($model->image))
                <img src="{{ asset('storage/'.$model->image) }}" class="mt-2 rounded" height="80">
            @endif
        </div>
    </div>
</div>
