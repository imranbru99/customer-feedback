@extends('layouts.app')

@section('title', 'Feedbackline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Feedbackline</h1>
        <p>Feedbackline stores what a customer said, the score, and whether you replied.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Feedback</a>
        </div>
        <ul><li><strong>Customer</strong> — stored on each Customer Feedback record.</li><li><strong>Said</strong> — stored on each Customer Feedback record.</li><li><strong>Score</strong> — stored on each Customer Feedback record.</li><li><strong>Replied</strong> — stored on each Customer Feedback record.</li></ul>
    </div>
</section>
@endsection
