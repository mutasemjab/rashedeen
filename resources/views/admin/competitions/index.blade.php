@extends('layouts.admin')
@section('title') {{ __('messages.competitions') }} @endsection
@section('contentheaderlink') <a href="{{ route('admin.dashboard') }}">{{ __('messages.Home') }}</a> @endsection
@section('contentheaderactive') {{ __('messages.competitions') }} @endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('messages.competitions') }}</h3>
        @can('competition-add')
        <a href="{{ route('admin.competitions.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> {{ __('messages.add_competition') }}
        </a>
        @endcan
    </div>
    <div class="card-body">
        @include('admin.includes.alerts.success')

        @if($data->count())
        <table class="table table-bordered table-hover">
            <thead class="custom_thead">
                <tr>
                    <th>{{ __('messages.Name') }}</th>
                    <th>{{ __('messages.starts_at') }}</th>
                    <th>{{ __('messages.ends_at') }}</th>
                    <th>{{ __('messages.participants') }}</th>
                    <th>{{ __('messages.competition_status') }}</th>
                    <th>{{ __('messages.Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $comp)
                <tr>
                    <td>{{ $comp->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($comp->starts_at)->format('Y-m-d') }}</td>
                    <td>{{ \Carbon\Carbon::parse($comp->ends_at)->format('Y-m-d') }}</td>
                    <td><span class="badge badge-info">{{ $comp->participants_count }}</span></td>
                    <td>
                        @php $badge = ['draft'=>'secondary','active'=>'success','ended'=>'warning'][$comp->status] @endphp
                        <span class="badge badge-{{ $badge }}">{{ __('messages.status_'.$comp->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.competitions.show', $comp) }}" class="btn btn-sm btn-info">{{ __('messages.Show') }}</a>
                        @can('competition-edit')
                        <a href="{{ route('admin.competitions.edit', $comp) }}" class="btn btn-sm btn-primary">{{ __('messages.Edit') }}</a>
                        @endcan
                        @can('competition-delete')
                        <form action="{{ route('admin.competitions.destroy', $comp) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">{{ __('messages.Delete') }}</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $data->appends(['search' => $search])->links() }}
        @else
        <p class="text-center text-muted py-4">{{ __('messages.No_data') }}</p>
        @endif
    </div>
</div>
@endsection
