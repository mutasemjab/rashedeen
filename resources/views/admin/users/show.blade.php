@extends('layouts.admin')
@section('title') {{ __('messages.Show') }} {{ __('messages.users') }} @endsection

@section('contentheaderlink')
    <a href="{{ route('users.index') }}">{{ __('messages.users') }}</a>
@endsection
@section('contentheaderactive') {{ __('messages.Show') }} @endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                @if($user->avatar)
                    <img src="{{ asset('storage/'.$user->avatar) }}" class="img-circle elevation-2 mb-3" width="100" height="100">
                @else
                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:100px;height:100px;margin:auto">
                        <i class="fas fa-user fa-3x text-white"></i>
                    </div>
                @endif
                <h5>{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->phone }}</p>
                <p class="text-muted mb-2">{{ $user->email ?? '—' }}</p>
                <span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }} badge-pill px-3">
                    {{ $user->status === 'active' ? __('messages.active') : 'محظور' }}
                </span>
                <div class="mt-3">
                    <span class="badge badge-warning px-3 py-2">
                        <i class="fas fa-star"></i> {{ number_format($user->points) }} {{ __('messages.points') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>{{ __('messages.Show') }}</h5>
                @can('user-edit')
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                @endcan
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">{{ __('messages.Name') }}</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('messages.Phone') }}</th>
                        <td>{{ $user->phone }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('messages.Email') }}</th>
                        <td>{{ $user->email ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('messages.country') }}</th>
                        <td>{{ $user->city ? $user->city.', '.$user->country : ($user->country ?? '—') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('messages.Address') }}</th>
                        <td>{{ $user->address ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('messages.Created_At') }}</th>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Competition stats --}}
        <div class="card">
            <div class="card-header"><h6>{{ __('messages.competitions') }}</h6></div>
            <div class="card-body">
                @php $participations = $user->competitionParticipations()->with('competition')->latest()->take(5)->get(); @endphp
                @if($participations->count())
                <table class="table table-sm">
                    <thead><tr><th>{{ __('messages.competition') }}</th><th>{{ __('messages.score') }}</th><th>{{ __('messages.Date') }}</th></tr></thead>
                    <tbody>
                        @foreach($participations as $p)
                        <tr>
                            <td>{{ $p->competition->title }}</td>
                            <td><strong>{{ $p->score }}</strong></td>
                            <td>{{ $p->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-muted mb-0">{{ __('messages.No_data') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
