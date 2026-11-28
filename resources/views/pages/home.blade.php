@extends('layouts.app')

@section('title', 'Lumenrest Sleep Clinic')
@section('meta_description', 'Home sleep tests, CPAP fitting, and insomnia pathways for Portland nights — adherence data and follow-ups on one care record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenrest<br>Sleep Clinic</h1>
        <p>Home sleep tests, CPAP fitting, and insomnia pathways for Portland nights — adherence data and follow-ups on one care record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a sleep consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View sleep services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenrest offers sleep consults, home sleep apnea testing, in-lab referrals, CPAP/BiPAP onboarding, mask refits, and insomnia CBT-I pathways across the Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['home-sleep-test','Home Sleep Test','Guided HSAT kits with coaching.','https://images.unsplash.com/photo-1541781774489-74e69bce4298?auto=format&fit=crop&w=1600&q=80'],
                ['cpap-onboarding','CPAP Onboarding','Fit, pressure start, adherence.','https://images.unsplash.com/photo-1511295742362-92cda1c5443d?auto=format&fit=crop&w=1600&q=80'],
                ['insomnia-cbti','Insomnia CBT-I','Behavioral nights without gadget-first leaps.','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland adults choose Lumenrest</h2>
        <p class="lede">Sleep care that measures nights and device fit — not just a study report left unexplained.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Home-first testing</h3>
                <p>We start with home studies when clinically appropriate so travel and waitlists shrink.</p>
            </div>
            <div class="panel">
                <h3>Device onboarding</h3>
                <p>Mask fits and pressure starts are scheduled with adherence check-ins.</p>
            </div>
            <div class="panel">
                <h3>ERP-run DME stock</h3>
                <p>Machines, masks, and supplies track with invoices for transparent refills.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>44</strong> Active patients</div>
                    <div class="metric"><strong>$168k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Device kits</div>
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
