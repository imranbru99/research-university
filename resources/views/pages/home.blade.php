@extends('layouts.app')

@section('title', 'Helixgate Research University')
@section('meta_description', 'Helixgate wires research admissions, graduate lab onboarding, undergraduate research pathways, sponsored-project desks, graduate housing, and professional continuing ed into one ERP — so IRB packets, stipends, and registrar holds stop conflicting.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Helixgate<br>Research University</h1>
        <p>Helixgate wires research admissions, graduate lab onboarding, undergraduate research pathways, sponsored-project desks, graduate housing, and professional continuing ed into one ERP — so IRB packets, stipends, and registrar holds stop conflicting.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a research admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore research programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Helixgate offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Durham, Chapel Hill, Raleigh, Cary & Research Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1504384308090-d2ff3e8198d1?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','Majors with shared degree maps.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','Aid, wellness, and career desks.','https://images.unsplash.com/photo-1531482615710-2aabfd1cf51c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why the Research Triangle chooses Helixgate</h2>
        <p class="lede">A research campus that treats grant intake, lab safety, graduate advising, and housing as facets of one researcher record — not separate ticketing systems.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lab intake with compliance checkpoints</h3>
                <p>Safety training and equipment reservations gate lab access before bench time.</p>
            </div>
            <div class="panel">
                <h3>Grant-ready graduate workflows</h3>
                <p>Admissions, stipends, and registrar enrollments sync on the same graduate job record.</p>
            </div>
            <div class="panel">
                <h3>Undergraduate research tied to faculty labs</h3>
                <p>URAP placements log mentor hours advisers and PIs both reference.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Helixgate ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12,260</strong> Enrolled students</div>
                    <div class="metric"><strong>$186M</strong> Sponsored pipeline</div>
                    <div class="metric"><strong>320</strong> Lab onboarding open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
