@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Helixgate offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Durham, Chapel Hill, Raleigh, Cary & Research Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','https://images.unsplash.com/photo-1504384308090-d2ff3e8198d1?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research','Graduate Research','https://images.unsplash.com/photo-1531482615710-2aabfd1cf51c?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['housing-registrar','Housing & Registrar','https://images.unsplash.com/photo-1573164574574-737f39e1d05c?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-education','Continuing Education','https://images.unsplash.com/photo-1522071822681-64f3fbb4d738?auto=format&fit=crop&w=1600&q=80'],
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
