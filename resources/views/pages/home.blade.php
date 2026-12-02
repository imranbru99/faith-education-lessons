@extends('layouts.app')

@section('title', 'Faithlesson')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Faithlesson</h1>
        <p>Faithlesson plans a class about one tradition, the teacher from that tradition if you have one, and the text for the hour.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Lessons</a></div>
        <ul><li><strong>Class</strong> — recorded on each lessons row.</li><li><strong>Tradition</strong> — recorded on each lessons row.</li><li><strong>Teacher</strong> — recorded on each lessons row.</li><li><strong>Taught</strong> — recorded on each lessons row.</li><li><strong>Text</strong> — recorded on each lessons row.</li><li><strong>Guest teacher confirmed</strong> — recorded on each lessons row.</li><li><strong>Plan</strong> — recorded on each lessons row.</li></ul>
    </div>
</section>
@endsection
