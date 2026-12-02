@extends('layouts.app')

@section('title', 'Movelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Movelog</h1>
        <p>Movelog records an activity, the minutes, the place, and how hard it felt.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Activity</a>
        </div>
        <ul><li><strong>Activity</strong> — stored on each Activity Tracker record.</li><li><strong>Minutes</strong> — stored on each Activity Tracker record.</li><li><strong>Place</strong> — stored on each Activity Tracker record.</li><li><strong>Hard</strong> — stored on each Activity Tracker record.</li></ul>
    </div>
</section>
@endsection
