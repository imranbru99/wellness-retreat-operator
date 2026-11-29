@extends('layouts.app')

@section('title', 'Redmesa Wellness Retreats')
@section('meta_description', 'Sedona wellness retreats with cohort boards, spa windows, and meal holds on one chart - not a shared doc that loses the next integration call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Redmesa<br>Wellness Retreats</h1>
        <p>Sedona wellness retreats with cohort boards, spa windows, and meal holds on one chart - not a shared doc that loses the next integration call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a retreat cohort</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse wellness services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Redmesa provides cohort briefs, spa program desks, breathwork stacks, nutrition itineraries, amenity kit routing, and retreat-week support across Sedona campuses.</p>
        <div class="grid-3">
            @foreach([
                ['cohort-brief','Cohort Brief','Rooms and goals captured first.','https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80'],
                ['spa-program-desk','Spa Program Desk','Therapist windows before tickets.','https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-itinerary','Nutrition Itinerary','Meals through checkout.','https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Sedona guests choose Redmesa</h2>
        <p class="lede">A wellness retreat operator that treats cohorts, spa programs, and integration as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cohort boards that stick</h3>
                <p>Room notes and spa windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Spa programs that do not drift</h3>
                <p>Therapist holds sit beside meal plans.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retreat ops</h3>
                <p>Cohorts, amenity inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Redmesa ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Cohorts in pipeline</div>
                    <div class="metric"><strong>$402k</strong> Booking pipeline</div>
                    <div class="metric"><strong>8</strong> Open brief slots</div>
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
