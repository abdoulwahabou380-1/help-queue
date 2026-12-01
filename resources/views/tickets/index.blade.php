@extends('layouts.app')

@section('title', 'Queue')

@section('content')
<div>
    <a href="{{ route('tickets.index') }}">All</a>

    @foreach (\App\Models\Ticket::TOPICS as $topic)
        <a href="{{ route('tickets.index', ['topic' => $topic]) }}">
            {{ $topic }}
        </a>
    @endforeach
</div>

    <h1>Help queue</h1>
    <p>{{ $tickets->count() }} waiting</p>

    @forelse ($tickets as $ticket)
        <article class="ticket">
            <strong>{{ $loop->iteration }}. {{ $ticket->name }}</strong>

            <span class="topic">{{ $ticket->topic }}</span>

            <p>{{ $ticket->description }}</p>

            <a href="{{ route('tickets.show', $ticket) }}">Details</a>
        </article>
    @empty
        <p>Nobody is waiting.</p>
    @endforelse
@endsection
