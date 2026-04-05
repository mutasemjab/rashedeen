<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.adhkar_category') }} <span class="text-danger">*</span></label>
            <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                <option value="">-- {{ __('messages.select') }} --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $model->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name_ar }}
                </option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('messages.repeat_count') }} <span class="text-danger">*</span></label>
            <input type="number" name="repeat_count" class="form-control" min="1"
                   value="{{ old('repeat_count', $model->repeat_count ?? 1) }}" required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>{{ __('messages.sort_order') }}</label>
            <input type="number" name="sort_order" class="form-control" min="0"
                   value="{{ old('sort_order', $model->sort_order ?? 0) }}">
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('messages.adhkar_text') }} <span class="text-danger">*</span></label>
            <textarea name="text" class="form-control @error('text') is-invalid @enderror" rows="4"
                      style="direction:rtl;font-size:18px" required>{{ old('text', $model->text ?? '') }}</textarea>
            @error('text')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.virtue') }}</label>
            <textarea name="virtue" class="form-control" rows="3" style="direction:rtl">{{ old('virtue', $model->virtue ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.translation') }}</label>
            <textarea name="translation" class="form-control" rows="3">{{ old('translation', $model->translation ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.source') }}</label>
            <input type="text" name="source" class="form-control" value="{{ old('source', $model->source ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.audio_url') }}</label>
            <input type="url" name="audio_url" class="form-control" value="{{ old('audio_url', $model->audio_url ?? '') }}">
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('messages.transliteration') }}</label>
            <input type="text" name="transliteration" class="form-control" value="{{ old('transliteration', $model->transliteration ?? '') }}">
        </div>
    </div>
</div>
