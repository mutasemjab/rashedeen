<div class="form-group">
    <label>{{ __('messages.Name_ar') }} <span class="text-danger">*</span></label>
    <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', $model->name_ar ?? '') }}" required
           placeholder="مثال: أذكار الصباح">
</div>
<div class="form-group">
    <label>{{ __('messages.Name_en') }} <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $model->name ?? '') }}" required
           placeholder="e.g. Morning Adhkar">
</div>
<div class="row">
    <div class="col-md-5">
        <div class="form-group">
            <label>{{ __('messages.sort_order') }}</label>
            <input type="number" name="sort_order" class="form-control" min="0"
                   value="{{ old('sort_order', $model->sort_order ?? 0) }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Color</label>
            <input type="color" name="color" class="form-control form-control-color"
                   value="{{ old('color', $model->color ?? '#4caf50') }}">
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-center mt-3">
        <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active_cat_{{ $model->id ?? 'new' }}" class="form-check-input"
                   value="1" {{ old('is_active', ($model->is_active ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}>
            <label for="is_active_cat_{{ $model->id ?? 'new' }}" class="form-check-label">{{ __('messages.active') }}</label>
        </div>
    </div>
</div>
