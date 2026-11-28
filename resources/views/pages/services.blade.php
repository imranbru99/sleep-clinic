@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenrest offers sleep consults, home sleep apnea testing, in-lab referrals, CPAP/BiPAP onboarding, mask refits, and insomnia CBT-I pathways across the Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['sleep-consult','Sleep Consult','https://images.unsplash.com/photo-1541781774489-74e69bce4298?auto=format&fit=crop&w=1600&q=80'],
                ['home-sleep-test','Home Sleep Apnea Test','https://images.unsplash.com/photo-1511295742362-92cda1c5443d?auto=format&fit=crop&w=1600&q=80'],
                ['in-lab-referral','In-Lab Study Referral','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
                ['cpap-onboarding','CPAP Onboarding','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['mask-refit','Mask Refit Clinic','https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1600&q=80'],
                ['insomnia-cbti','Insomnia CBT-I Pathway','https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80'],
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
