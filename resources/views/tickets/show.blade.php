@extends('layouts.app')

@section('title', 'Ticket details')

@section('content')
    <h1>Ticket details</h1>

    <article class="ticket">
        <p><strong>Name:</strong> {{ $ticket->name }}</p>

        <p><strong>Topic:</strong> {{ $ticket->topic }}</p>

        <p><strong>Description:</strong> {{ $ticket->description }}</p>

        <p><strong>Date:</strong> {{ $ticket->created_at->diffForHumans() }}</p>
    </article>

    <a href="/tickets">Back to queue</a>
@endsection