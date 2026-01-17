@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container mt-4">
    <h1>📬 Mes notifications</h1>

    @if($notifications->isEmpty())
        <p>Aucune notification pour le moment.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notif)
                <li class="list-group-item {{ $notif->is_read ? '' : 'fw-bold' }}">
                    {{ $notif->message }}
                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
