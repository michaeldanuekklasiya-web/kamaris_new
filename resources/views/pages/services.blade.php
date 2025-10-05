@extends('layouts.app')

@section('title', 'Services - Real Massage Bali')

@section('content')
<section class="section">
  <div class="container">
    <h2>Treatments & Pricing</h2>
    <p class="muted">Terinspirasi dari layanan dan paket harga Candy Massage Bali.</p>
    <div class="cards" style="margin-top:16px;">
      @php
        $services = [
          ['title' => 'Balinese Massage', 'img' => 'img/service/Real Massage.png', 'desc' => 'Classic full-body massage with aromatherapy.'],
          ['title' => 'Thai Massage', 'img' => 'img/service/icon2.png', 'desc' => 'Assisted stretching and acupressure techniques.'],
          ['title' => 'Foot Reflexology', 'img' => 'img/service/icon3.png', 'desc' => 'Reflex points in the feet to relax the whole body.'],
          ['title' => 'Deep Tissue', 'img' => 'img/service/icon4.png', 'desc' => 'Targets deeper muscle layers to relieve chronic tension.'],
          ['title' => 'Body Scrub', 'img' => 'img/service/logo3.png', 'desc' => 'Natural scrub for smoother, brighter skin.'],
          ['title' => 'Head & Shoulder', 'img' => 'img/service/logo2.png', 'desc' => 'Focused relief for head, neck and shoulders.'],
        ];
      @endphp
      @foreach($services as $s)
        <article class="card">
          <img src="{{ asset($s['img']) }}" alt="{{ $s['title'] }}">
          <div class="body">
            <h3>{{ $s['title'] }}</h3>
            <p>{{ $s['desc'] }}</p>
            <div class="price">
              <span class="amount">250K</span>
              <span class="unit">60 menit</span>
              <span class="amount">• 350K</span>
              <span class="unit">90 menit</span>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <div style="margin-top:24px;">
      <a class="btn-primary" href="{{ route('booking') }}">Book Now</a>
    </div>
  </div>
  </section>
@endsection


