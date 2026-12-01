@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oslospan offers Nordic Skills Diagnostic, Quantitative Methods Coaching, Scandinavian Source Review, Fjord Quarter Lab Studio, Arctic Scholar Cohort, and Mentor Progress Review across Oslo, Bærum, Asker, Drammen & Greater Oslo.</p>
        <div class="grid-3">
            @foreach([
                ['nordic-skills-diagnostic','Nordic Skills Diagnostic','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1518611012118-a696a353e566?auto=format&fit=crop&w=1600&q=80'],
                ['scandinavian-source-review','Scandinavian Source Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['fjord-quarter-lab-studio','Fjord Quarter Lab Studio','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['arctic-scholar-cohort','Arctic Scholar Cohort','https://images.unsplash.com/photo-1528164343709-0636f72af76f?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
