@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Podspan offers Pod Placement Skills Diagnostic, Pod Math Coaching, Shared Literacy Block, Second Ave Pod Lab, Neighborhood Pod Cohort, and Pod Mentor Progress Review across Seattle, Bellevue, Kirkland, Redmond & Greater Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['pod-placement-skills-diagnostic','Pod Placement Skills Diagnostic','https://images.unsplash.com/photo-1493240634651-382db7e4564e?auto=format&fit=crop&w=1600&q=80'],
                ['pod-math-coaching','Pod Math Coaching','https://images.unsplash.com/photo-1540206390-9481c89a1f8f?auto=format&fit=crop&w=1600&q=80'],
                ['shared-literacy-block','Shared Literacy Block','https://images.unsplash.com/photo-1559827260-4313c8078892?auto=format&fit=crop&w=1600&q=80'],
                ['second-ave-pod-lab','Second Ave Pod Lab','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['neighborhood-pod-cohort','Neighborhood Pod Cohort','https://images.unsplash.com/photo-1544551763-77f43693d310?auto=format&fit=crop&w=1600&q=80'],
                ['pod-mentor-progress-review','Pod Mentor Progress Review','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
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
