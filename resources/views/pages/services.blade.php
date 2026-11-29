@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Redmesa provides cohort briefs, spa program desks, breathwork stacks, nutrition itineraries, amenity kit routing, and retreat-week support across Sedona campuses.</p>
        <div class="grid-3">
            @foreach([
                ['cohort-brief','Cohort Brief','https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80'],
                ['spa-program-desk','Spa Program Desk','https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=1600&q=80'],
                ['breathwork-stack','Breathwork Stack','https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-itinerary','Nutrition Itinerary','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['amenity-kit-routing','Amenity Kit Routing','https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=1600&q=80'],
                ['retreat-week-support','Retreat-Week Support','https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1600&q=80'],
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
