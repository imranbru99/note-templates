@extends('layouts.app')

@section('title', 'Stencil')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Stencil</h1>
        <p>Stencil is a reusable note shape: a name, the prompts it asks, and whether it is the default.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Stencils</a>
        </div>
        <ul><li><strong>Stencil</strong> — stored on each Note Templates record.</li><li><strong>Prompts</strong> — stored on each Note Templates record.</li><li><strong>Default</strong> — stored on each Note Templates record.</li><li><strong>Used for</strong> — stored on each Note Templates record.</li></ul>
    </div>
</section>
@endsection
