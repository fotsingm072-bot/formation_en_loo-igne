@extends('layouts.app')

@section('title', 'Mes Messages')

@section('content')
<div class="container">
    <h1>Mes Messages</h1>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Bouton pour envoyer un nouveau message --}}
    <a href="{{ route('messages.create') }}" class="btn btn-primary mb-3">Nouveau Message</a>

    @if($messages->count() > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Expéditeur</th>
                    <th>Destinataire</th>
                    <th>Contenu</th>
                    <th>Lu</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $message)
                    <tr>
                        <td>{{ $message->sender->name ?? $message->sender_type }}</td>
                        <td>{{ $message->receiver->name ?? $message->receiver_type }}</td>
                        <td>{{ Str::limit($message->contenu, 50) }}</td>
                        <td>
                            @if($message->lu)
                                ✅
                            @else
                                ❌
                            @endif
                        </td>
                        <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if(!$message->lu && $message->receiver_id == auth()->id() && $message->receiver_type == auth()->user()->role)
                                <form action="{{ route('messages.markAsRead', $message->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Marquer comme lu</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        {{ $messages->links() }}
    @else
        <p>Aucun message pour le moment.</p>
    @endif
</div>
@endsection
