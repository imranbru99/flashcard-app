@extends('layouts.app')

@section('title', 'Cardstack')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Cardstack</h1>
        <p>Cardstack is a front, a back, a deck, and whether you knew it last time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Cards</a>
        </div>
        <ul><li><strong>Front</strong> — stored on each Flashcard App record.</li><li><strong>Back</strong> — stored on each Flashcard App record.</li><li><strong>Deck</strong> — stored on each Flashcard App record.</li><li><strong>Knew it</strong> — stored on each Flashcard App record.</li></ul>
    </div>
</section>
@endsection
