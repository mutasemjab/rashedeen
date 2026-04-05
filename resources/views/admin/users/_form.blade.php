<div class="row">
    {{-- Avatar --}}
    <div class="col-md-12 text-center mb-3">
        @if(!empty($model->avatar))
            <img src="{{ asset('storage/'.$model->avatar) }}" class="img-circle elevation-2" width="80" height="80">
        @endif
        <div class="form-group mt-2">
            <label>{{ __('messages.image') }}</label>
            <input type="file" name="avatar" class="form-control-file" accept="image/*">
        </div>
    </div>

    {{-- Name --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $model->name ?? '') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Phone --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.Phone') }} <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $model->phone ?? '') }}" required>
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>{{ __('messages.Email') }}</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $model->email ?? '') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>
                {{ __('messages.Password') }}
                @isset($model) <small class="text-muted">({{ __('messages.Note') }}: اتركه فارغاً للإبقاء على كلمة المرور)</small> @endisset
            </label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Country --}}
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.country') }}</label>
            <input type="text" name="country" class="form-control"
                   value="{{ old('country', $model->country ?? '') }}">
        </div>
    </div>

    {{-- City --}}
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.Address') }}</label>
            <input type="text" name="city" class="form-control"
                   value="{{ old('city', $model->city ?? '') }}" placeholder="{{ __('messages.Address') }}">
        </div>
    </div>

    {{-- Status --}}
    <div class="col-md-4">
        <div class="form-group">
            <label>{{ __('messages.Status') }}</label>
            <select name="status" class="form-control">
                <option value="active"  {{ old('status', $model->status ?? 'active') === 'active'  ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="banned"  {{ old('status', $model->status ?? '') === 'banned'  ? 'selected' : '' }}>محظور</option>
            </select>
        </div>
    </div>

    {{-- Address --}}
    <div class="col-md-12">
        <div class="form-group">
            <label>{{ __('messages.Address') }} ({{ __('messages.Note') }})</label>
            <input type="text" name="address" class="form-control"
                   value="{{ old('address', $model->address ?? '') }}">
        </div>
    </div>
</div>
