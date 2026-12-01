@extends('layouts.app')

@section('title', $ticket->name)

@section('content')
    <h1>{{ $ticket->name }}</h1>

    <p><span class="topic">{{ $ticket->topic }}</span> Ã‚Â· {{ $ticket->status }}</p>

    <p>{{ $ticket->description ?? 'No description.' }}</p>

    <p>Asked {{ $ticket->created_at->diffForHumans() }}</p>
@if ($ticket->status === 'waiting')
    <p><strong>{{ $ahead }}</strong> {{ $ahead === 1 ? 'person' : 'people' }} ahead of you.</p>
@endif

    <p><a href="{{ route('tickets.index') }}">Ã¢â€ Â Back to the queue</a></p>
@endsection 
