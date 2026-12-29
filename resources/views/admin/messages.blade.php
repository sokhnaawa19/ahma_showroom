@extends('layouts.admin')

@section('titre', 'Messages')

@section('contenu')
<h1 style="margin-bottom:24px">Messages reçus</h1>

@if($messages->isEmpty())
    <div class="vide"><b>Aucun message pour le moment.</b></div>
@else
    <div class="table-scroll">
        <table class="table-admin">
            <thead><tr><th>Date</th><th>De</th><th>Message</th><th></th></tr></thead>
            <tbody>
                @foreach($messages as $message)
                    <tr>
                        <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $message->name }}<br><span class="petit">{{ $message->phone }}</span></td>
                        <td style="white-space:pre-line;max-width:480px">{{ $message->message }}</td>
                        <td>
                            <form action="{{ route('admin.messages.toggle', $message) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-petit {{ $message->handled ? 'btn-clair' : '' }}" type="submit">{{ $message->handled ? 'Traité ✓' : 'Marquer traité' }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $messages->links('partials.pagination') }}
@endif
@endsection
