@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stackridge delivers full-stack cohorts, part-time evening tracks, mentorship blocks, career services, employer demo days, and prep workshops across Greater Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['full-stack-cohort','Full-Stack Cohort','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['evening-track','Evening Track','https://images.unsplash.com/photo-1498050108023-c44161f42dfe?auto=format&fit=crop&w=1600&q=80'],
                ['mentorship-block','Mentorship Block','https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1600&q=80'],
                ['career-services','Career Services','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80'],
                ['employer-demo-day','Employer Demo Day','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['prep-workshop','Prep Workshop','https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1600&q=80'],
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
