@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Saharidge offers Nuclear Science Skills Diagnostic, Detector Methods Coaching, Nuclear Literature Review Block, Bidhannagar Lab Studio, Graduate Nuclear Physics Cohort, and Division Head Progress Review across Kolkata, Bidhannagar, Salt Lake, New Town & Greater Kolkata.</p>
        <div class="grid-3">
            @foreach([
                ['nuclear-science-skills-diagnostic','Nuclear Science Skills Diagnostic','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['detector-methods-coaching','Detector Methods Coaching','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['nuclear-literature-review-block','Nuclear Literature Review Block','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['bidhannagar-lab-studio','Bidhannagar Lab Studio','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-nuclear-physics-cohort','Graduate Nuclear Physics Cohort','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['division-head-progress-review','Division Head Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
