@extends('layouts.admin')
@section('title') {{ $competition->title }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.competitions.index') }}">{{ __('messages.competitions') }}</a> @endsection
@section('contentheaderactive') {{ $competition->title }} @endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        {{-- Competition Info --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>{{ $competition->title }}</h4>
                @can('competition-edit')
                <a href="{{ route('admin.competitions.edit', $competition) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                @endcan
            </div>
            <div class="card-body">
                @include('admin.includes.alerts.success')
                <div class="row text-center mb-3">
                    <div class="col-3">
                        <div class="small text-muted">{{ __('messages.competition_status') }}</div>
                        @php $badge = ['draft'=>'secondary','active'=>'success','ended'=>'warning'][$competition->status] @endphp
                        <span class="badge badge-{{ $badge }} badge-pill">{{ __('messages.status_'.$competition->status) }}</span>
                    </div>
                    <div class="col-3">
                        <div class="small text-muted">{{ __('messages.participants') }}</div>
                        <strong>{{ $competition->participants_count }}</strong>
                    </div>
                    <div class="col-3">
                        <div class="small text-muted">{{ __('messages.starts_at') }}</div>
                        <strong>{{ \Carbon\Carbon::parse($competition->starts_at)->format('Y-m-d') }}</strong>
                    </div>
                    <div class="col-3">
                        <div class="small text-muted">{{ __('messages.ends_at') }}</div>
                        <strong>{{ \Carbon\Carbon::parse($competition->ends_at)->format('Y-m-d') }}</strong>
                    </div>
                </div>
                @if($competition->description)
                    <p>{{ $competition->description }}</p>
                @endif
            </div>
        </div>

        {{-- Questions --}}
        <div class="card">
            <div class="card-header">
                <h5>{{ __('messages.comp_questions') }} ({{ $competition->questions->count() }})</h5>
            </div>
            <div class="card-body">
                @foreach($competition->questions as $i => $q)
                <div class="card border mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $i+1 }}. {{ $q->question }}</strong>
                            @can('competition-edit')
                            <form action="{{ route('admin.competitions.destroy-question', $q) }}" method="POST"
                                  onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">✕</button>
                            </form>
                            @endcan
                        </div>
                        <ul class="mt-2 mb-0">
                            @foreach($q->options as $idx => $opt)
                            <li class="{{ $idx == $q->correct_option ? 'text-success font-weight-bold' : '' }}">
                                {{ ['أ','ب','ج','د'][$idx] }}) {{ $opt }}
                                @if($idx == $q->correct_option) ✓ @endif
                            </li>
                            @endforeach
                        </ul>
                        <small class="text-muted">{{ __('messages.points') }}: {{ $q->points }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Leaderboard --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5>{{ __('messages.leaderboard') }}</h5></div>
            <div class="card-body p-0">
                @if($leaderboard->count())
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('messages.User') }}</th>
                            <th>{{ __('messages.score') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaderboard as $i => $p)
                        <tr class="{{ $i < 3 ? 'table-warning' : '' }}">
                            <td>{{ $i+1 }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td><strong>{{ $p->score }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-muted text-center py-3">{{ __('messages.No_data') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
