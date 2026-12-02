@extends('layouts.app')

@section('title', 'Glasslog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Glasslog</h1>
        <p>Glasslog counts glasses for a date and the hour you drank the last one.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Water</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Water Reminder record.</li><li><strong>Glasses</strong> — stored on each Water Reminder record.</li><li><strong>Last hour</strong> — stored on each Water Reminder record.</li><li><strong>Target</strong> — stored on each Water Reminder record.</li></ul>
    </div>
</section>
@endsection
