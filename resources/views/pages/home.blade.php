@extends('layouts.app')

@section('title', 'Sangharoll')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Sangharoll</h1>
        <p>Sangharoll lists a center, the tradition, the guiding teacher, a phone, and whether the listing is still active.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Directory</a></div>
        <ul><li><strong>Center</strong> — recorded on each directory row.</li><li><strong>Tradition</strong> — recorded on each directory row.</li><li><strong>Teacher</strong> — recorded on each directory row.</li><li><strong>Phone</strong> — recorded on each directory row.</li><li><strong>City</strong> — recorded on each directory row.</li><li><strong>Active</strong> — recorded on each directory row.</li><li><strong>Updated</strong> — recorded on each directory row.</li><li><strong>Note</strong> — recorded on each directory row.</li></ul>
    </div>
</section>
@endsection
