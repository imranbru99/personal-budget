@extends('layouts.app')

@section('title', 'Homepurse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Homepurse</h1>
        <p>Homepurse is a month plan for one household: rent, food, and what is left.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Home budget</a>
        </div>
        <ul><li><strong>Month</strong> — stored on each Personal Budget record.</li><li><strong>Rent</strong> — stored on each Personal Budget record.</li><li><strong>Food</strong> — stored on each Personal Budget record.</li><li><strong>Left</strong> — stored on each Personal Budget record.</li><li><strong>Note</strong> — stored on each Personal Budget record.</li></ul>
    </div>
</section>
@endsection
