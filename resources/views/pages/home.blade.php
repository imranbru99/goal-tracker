@extends('layouts.app')

@section('title', 'Aimline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Aimline</h1>
        <p>Aimline names a goal, a percent, a review date, and the obstacle in the way.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Goals</a>
        </div>
        <ul><li><strong>Goal</strong> — stored on each Goal Tracker record.</li><li><strong>Percent</strong> — stored on each Goal Tracker record.</li><li><strong>Review</strong> — stored on each Goal Tracker record.</li><li><strong>Obstacle</strong> — stored on each Goal Tracker record.</li></ul>
    </div>
</section>
@endsection
