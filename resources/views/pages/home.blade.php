@extends('layouts.app')

@section('title', 'Stackridge Bootcamp')
@section('meta_description', 'Seattle full-stack cohorts with mentor reviews, capstone demos, and hiring-partner intros — enrollments, laptops, and tuition tracked in one ERP from day one to offer letter.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stackridge<br>Bootcamp</h1>
        <p>Seattle full-stack cohorts with mentor reviews, capstone demos, and hiring-partner intros — enrollments, laptops, and tuition tracked in one ERP from day one to offer letter.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Apply for next cohort</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See curriculum tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stackridge delivers full-stack cohorts, part-time evening tracks, mentorship blocks, career services, employer demo days, and prep workshops across Greater Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['full-stack-cohort','Full-Stack Cohort','Immersive build-and-ship labs.','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['evening-track','Evening Track','Part-time path for working adults.','https://images.unsplash.com/photo-1498050108023-c44161f42dfe?auto=format&fit=crop&w=1600&q=80'],
                ['career-services','Career Services','Portfolio and interview coaching.','https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound switchers pick Stackridge</h2>
        <p class="lede">A bootcamp that treats projects, mentor hours, and career milestones as one system — not three Slack channels.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Projects over slides</h3>
                <p>Capstones live on the enrollment job with review notes.</p>
            </div>
            <div class="panel">
                <h3>Mentors who show up</h3>
                <p>1:1 hours are scheduled and logged in ERP.</p>
            </div>
            <div class="panel">
                <h3>Hiring-partner visibility</h3>
                <p>Demo days match portfolios to open roles.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stackridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>112</strong> Active students</div>
                    <div class="metric"><strong>$318k</strong> Pipeline</div>
                    <div class="metric"><strong>4</strong> Open cohorts</div>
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
