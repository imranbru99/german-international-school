@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Deutschwell offers Admissions Skills Diagnostic, IB Math Coaching, German Literacy Block, Unter den Linden Homework Lab, International Learner Cohort, and Head of School Progress Review across Berlin, Mitte, Charlottenburg, Pankow & Greater Berlin.</p>
        <div class="grid-3">
            @foreach([
                ['admissions-skills-diagnostic','Admissions Skills Diagnostic','https://images.unsplash.com/photo-1523054095088-730842fa8617?auto=format&fit=crop&w=1600&q=80'],
                ['ib-math-coaching','IB Math Coaching','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['german-literacy-block','German Literacy Block','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['unter-den-linden-homework-lab','Unter den Linden Homework Lab','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['international-learner-cohort','International Learner Cohort','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['head-of-school-progress-review','Head of School Progress Review','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
