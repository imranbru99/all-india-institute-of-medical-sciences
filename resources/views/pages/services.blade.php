@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aiimsline offers Clinical Skills Diagnostic, Biostatistics Coaching, Evidence Review Block, Clinical Lab Studio, Residency Research Cohort, and Attending Progress Review across Boston, Cambridge, Brookline, Quincy & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['clinical-skills-diagnostic','Clinical Skills Diagnostic','https://images.unsplash.com/photo-1576091160550-2173dba07c6d?auto=format&fit=crop&w=1600&q=80'],
                ['biostatistics-coaching','Biostatistics Coaching','https://images.unsplash.com/photo-1579684453423-bf4640f43add?auto=format&fit=crop&w=1600&q=80'],
                ['evidence-review-block','Evidence Review Block','https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-lab-studio','Clinical Lab Studio','https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80'],
                ['residency-research-cohort','Residency Research Cohort','https://images.unsplash.com/photo-1519494020810-7be9ea4acefc?auto=format&fit=crop&w=1600&q=80'],
                ['attending-progress-review','Attending Progress Review','https://images.unsplash.com/photo-1576678922294-8b40e3331ce7?auto=format&fit=crop&w=1600&q=80'],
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
