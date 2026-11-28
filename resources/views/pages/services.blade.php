@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulpguard Shredding delivers mobile shredding, plant destruction, hard-drive media wipe, locked-bin programs, one-time purge events, and certificate of destruction reporting across Greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['mobile-shredding','Mobile Shredding','https://images.unsplash.com/photo-1568667256549-094345857637?auto=format&fit=crop&w=1600&q=80'],
                ['plant-destruction','Plant Destruction','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['hard-drive-media-wipe','Hard-Drive / Media Wipe','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['locked-bin-program','Locked Bin Program','https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?auto=format&fit=crop&w=1600&q=80'],
                ['office-purge-event','Office Purge Event','https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80'],
                ['certificate-reporting','Certificate Reporting','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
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
