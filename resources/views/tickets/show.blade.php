@extends('layouts.app')

@section('title', $ticket->name)

@section('content')
    <h1>{{ $ticket->name }}</h1>

    <p><span class="topic">{{ $ticket->topic }}</span> Â· {{ $ticket->status }}</p>

    <p>{{ $ticket->description ?? 'No description.' }}</p>

    <p>Asked {{ $ticket->created_at->diffForHumans() }}</p>

    <p><a href="{{ route('tickets.index') }}">â† Back to the queue</a></p>
@endsection 
