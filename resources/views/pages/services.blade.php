@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tidewell stocks live bait, frozen packs, tackle kits, charter pre-orders, cooler ice, and launch-day pickup holds across Terrebonne Parish.</p>
        <div class="grid-3">
            @foreach([
                ['live-bait-hold','Live Bait Hold','https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1600&q=80'],
                ['frozen-pack-order','Frozen Pack Order','https://images.unsplash.com/photo-1544551763-77ef2d0c0852?auto=format&fit=crop&w=1600&q=80'],
                ['tackle-kit','Coastal Tackle Kit','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['charter-pre-order','Charter Pre-Order','https://images.unsplash.com/photo-1519708547112-622ee95aa886?auto=format&fit=crop&w=1600&q=80'],
                ['ice-cooler-fill','Ice & Cooler Fill','https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1600&q=80'],
                ['launch-pickup-hold','Launch Pickup Hold','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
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
