@extends('layouts.app')

@section('title', 'Axlespan Van Tours')
@section('meta_description', 'Bend van-life tours with route boards, campsite windows, and gear holds on one chart - not a group chat that loses the next BLM pullout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Axlespan<br>Van Tours</h1>
        <p>Bend van-life tours with route boards, campsite windows, and gear holds on one chart - not a group chat that loses the next BLM pullout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a van tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse van-life services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Axlespan provides route briefs, campsite-match desks, desert stacks, kit routing, transfer logistics, and trip-week support across Central Oregon van-life corridors.</p>
        <div class="grid-3">
            @foreach([
                ['route-brief','Route Brief','Miles and dates first.','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
                ['campsite-match-desk','Campsite Match Desk','BLM notes before tickets.','https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80'],
                ['desert-stack','Desert Stack','Days through last desert evening.','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Bend travelers choose Axlespan</h2>
        <p class="lede">A van-life tour operator that treats route briefs, campsite desks, and gear logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route boards that stick</h3>
                <p>Mile markers and campsite notes live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Campsite windows that do not drift</h3>
                <p>BLM holds sit beside fuel maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run van ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Axlespan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Van tours in pipeline</div>
                    <div class="metric"><strong>$520k</strong> Booking pipeline</div>
                    <div class="metric"><strong>14</strong> Open brief slots</div>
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
