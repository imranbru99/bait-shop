@extends('layouts.app')

@section('title', 'Tidewell Bait Co')
@section('meta_description', 'Live shrimp, minnows, and frozen packs for Terrebonne launches — tank health, cooler stock, and charter pre-orders tracked before dawn.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tidewell<br>Bait Co</h1>
        <p>Live shrimp, minnows, and frozen packs for Terrebonne launches — tank health, cooler stock, and charter pre-orders tracked before dawn.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve bait for launch</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse bait & tackle</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tidewell stocks live bait, frozen packs, tackle kits, charter pre-orders, cooler ice, and launch-day pickup holds across Terrebonne Parish.</p>
        <div class="grid-3">
            @foreach([
                ['live-bait-hold','Live Bait Hold','Dawn shrimp and minnow holds from live tanks.','https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1600&q=80'],
                ['frozen-pack-order','Frozen Pack Order','Lot-dated shrimp, squid, and cut bait.','https://images.unsplash.com/photo-1544551763-77ef2d0c0852?auto=format&fit=crop&w=1600&q=80'],
                ['charter-pre-order','Charter Pre-Order','Standing holds for guide boats.','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why anglers stop at Tidewell</h2>
        <p class="lede">A Houma bait counter that treats aeration, ice, and pre-dawn holds as seriously as the shrimp count.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Live tanks that hold</h3>
                <p>Aeration checks and density notes keep shrimp and minnows lively at the ramp.</p>
            </div>
            <div class="panel">
                <h3>Charter pre-orders</h3>
                <p>Guide holds pull from real cooler inventory — not guesswork at 4am.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retail</h3>
                <p>Tanks, freezers, and invoices stay visible for counter staff and charter accounts.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tidewell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Open holds</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Live tanks</div>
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
