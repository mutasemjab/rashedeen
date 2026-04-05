@extends('layouts.admin')
@section('title') {{ __('messages.add_competition') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.competitions.index') }}">{{ __('messages.competitions') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.add_competition') }} @endsection

@section('content')
<form action="{{ route('admin.competitions.store') }}" method="POST" enctype="multipart/form-data" id="compForm">
    @csrf

    {{-- Basic Info --}}
    <div class="card">
        <div class="card-header"><h4>{{ __('messages.competition') }}</h4></div>
        <div class="card-body">
            @include('admin.includes.alerts.success')
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>{{ __('messages.Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.competition_status') }}</label>
                        <select name="status" class="form-control">
                            @foreach(['draft','active','ended'] as $s)
                            <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ __('messages.status_'.$s) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.starts_at') }} <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at') }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.ends_at') }} <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at') }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.time_limit') }}</label>
                        <input type="number" name="time_limit_minutes" class="form-control" min="1" value="{{ old('time_limit_minutes', 30) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.prize') }}</label>
                        <input type="text" name="prize" class="form-control" value="{{ old('prize') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{{ __('messages.image') }}</label>
                        <input type="file" name="prize_image" class="form-control-file" accept="image/*">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>{{ __('messages.description') }}</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Questions --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>{{ __('messages.comp_questions') }}</h4>
            <button type="button" class="btn btn-sm btn-success" id="addQuestionBtn">
                <i class="fas fa-plus"></i> {{ __('messages.add_question') }}
            </button>
        </div>
        <div class="card-body" id="questionsContainer">
            {{-- JS will inject question blocks here --}}
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-success btn-lg">{{ __('messages.Submit') }}</button>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary btn-lg">{{ __('messages.Cancel') }}</a>
    </div>
</form>
@endsection

@section('js')
<script>
let questionIndex = 0;
const labels = ['أ', 'ب', 'ج', 'د'];

function addQuestion() {
    const idx = questionIndex++;
    const html = `
    <div class="card border mb-3" id="q_${idx}">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <strong>{{ __('messages.question') }} #<span class="q-num"></span></strong>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeQuestion('q_${idx}')">✕</button>
            </div>
            <div class="form-group">
                <label>{{ __('messages.question') }} <span class="text-danger">*</span></label>
                <textarea name="questions[${idx}][question]" class="form-control" rows="2" required style="direction:rtl"></textarea>
            </div>
            <div class="row">
                ${[0,1,2,3].map(i => `
                <div class="col-md-6">
                    <div class="form-group">
                        <label>${labels[i]} - {{ __('messages.options') }}</label>
                        <input type="text" name="questions[${idx}][options][${i}]" class="form-control" required style="direction:rtl">
                    </div>
                </div>`).join('')}
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.correct_option') }}</label>
                        <select name="questions[${idx}][correct_option]" class="form-control" required>
                            ${[0,1,2,3].map(i => `<option value="${i}">${labels[i]}</option>`).join('')}
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ __('messages.points') }}</label>
                        <input type="number" name="questions[${idx}][points]" class="form-control" value="10" min="1">
                    </div>
                </div>
            </div>
        </div>
    </div>`;
    document.getElementById('questionsContainer').insertAdjacentHTML('beforeend', html);
    updateNumbers();
}

function removeQuestion(id) {
    document.getElementById(id).remove();
    updateNumbers();
}

function updateNumbers() {
    document.querySelectorAll('.q-num').forEach((el, i) => el.textContent = i + 1);
}

document.getElementById('addQuestionBtn').addEventListener('click', addQuestion);
addQuestion(); // start with 1 question
</script>
@endsection
