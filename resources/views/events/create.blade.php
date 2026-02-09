@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>Venue</label>
            <input type="text" name="venue" value="{{ old('venue') }}" />
        </div>
        <div>
            <label>Start At</label>
            <input type="datetime-local" name="start_at" value="{{ old('start_at') }}" required />
        </div>
        <div>
            <label>End At</label>
            <input type="datetime-local" name="end_at" value="{{ old('end_at') }}" />
        </div>
        <div>
            <label>Capacity</label>
            <input type="number" name="capacity" value="{{ old('capacity', 0) }}" min="0" />
        </div>
        <div>
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', 0) }}" />
        </div>
        <button type="submit">Create</button>
    </form>
</div>
@endsection
