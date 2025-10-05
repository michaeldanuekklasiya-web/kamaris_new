@extends('layouts.app')

@section('title', 'Real Massage Bali - 24 Hour Home Service')

@section('content')
    <section class="hero" style="background-image:url('{{ asset('img/bg.jpg') }}'); background-size:cover; background-position:center;">
        <div class="overlay"></div>
        <div class="container content">
            <div class="badges">
                <span class="badge">Home Service 24 Jam</span>
                <span class="badge">Best Therapist</span>
                <span class="badge">Best Price</span>
                <span class="badge">Best Service</span>
            </div>
            <h1>Real Massage Bali<br>Home Service Pijat & Spa</h1>
            <p>Dengan terapis berpengalaman dan profesional, kami siap datang ke lokasi Anda kapan pun. Canggu, Seminyak, Kuta, Ubud, dan lainnya.</p>
            <div class="flex-between" style="gap:12px; flex-wrap:wrap;">
                <a class="btn-primary" href="{{ route('booking') }}">Booking Sekarang</a>
                <a class="btn-outline" href="tel:+6281220259505">Hubungi WhatsApp</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Nikmati Pijat & Spa Terbaik di Bali</h2>
            <p class="muted">Pilihan treatment lengkap, kapan pun tanpa perlu keluar rumah.</p>
            <div class="cards" style="margin-top:16px;">
                <article class="card">
                    <img src="{{ asset('img/service/Real Massage.png') }}" alt="Traditional Balinese Massage">
                    <div class="body">
                        <h3>Traditional Balinese Massage</h3>
                        <p>Ancient techniques combining stretching, acupressure, and aromatherapy oils.</p>
                    </div>
                </article>
                <article class="card">
                    <img src="{{ asset('img/service/icon2.png') }}" alt="Thai Massage">
                    <div class="body">
                        <h3>Thai Massage</h3>
                        <p>Acupressure and assisted yoga to improve flexibility and relieve tension.</p>
                    </div>
                </article>
                <article class="card">
                    <img src="{{ asset('img/service/icon3.png') }}" alt="Foot Reflexology">
                    <div class="body">
                        <h3>Foot Reflexology Massage</h3>
                        <p>Pressure points in the feet to promote healing and full-body relaxation.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff0f6;">
        <div class="container">
            <h2>Mengapa Memilih Kami</h2>
            <div class="features">
                <div class="feature">
                    <div class="icon">✓</div>
                    <h3>Profesional & Bersertifikat</h3>
                    <p class="muted">Terapis berpengalaman, menjaga privasi, dan ramah.</p>
                </div>
                <div class="feature">
                    <div class="icon">⏰</div>
                    <h3>24 Jam</h3>
                    <p class="muted">Siap datang kapan pun di area layanan kami.</p>
                </div>
                <div class="feature">
                    <div class="icon">🏠</div>
                    <h3>Home Service</h3>
                    <p class="muted">Nikmati perawatan tanpa perlu keluar rumah/villa.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Kata Mereka</h2>
            <div class="testimonials">
                <div class="testimonial">
                    <p>Pelayanannya luar biasa, datang tepat waktu dan pijatannya bikin rileks banget!</p>
                    <div class="author">Ayu • Seminyak</div>
                </div>
                <div class="testimonial">
                    <p>Terapis sangat profesional, aromatherapy-nya enak, tidur nyenyak setelahnya.</p>
                    <div class="author">Michael • Canggu</div>
                </div>
                <div class="testimonial">
                    <p>Harga terjangkau, kualitas premium. Recommended untuk yang capek setelah trip!</p>
                    <div class="author">Putri • Ubud</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="background:#f8fafc;">
        <div class="container">
            <h2>FAQ</h2>
            <div class="faq">
                <div class="faq-item">
                    <button class="faq-q">Apakah tersedia 24 jam? <span>+</span></button>
                    <div class="faq-a">Ya, layanan kami tersedia 24 jam setiap hari.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">Area layanan mana saja? <span>+</span></button>
                    <div class="faq-a">Canggu, Pererenan, Seminyak, Kuta, Nusa Dua, Uluwatu, Jimbaran, Sanur, Denpasar, Ubud.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q">Metode pembayaran? <span>+</span></button>
                    <div class="faq-a">Tunai dan transfer bank lokal. Hubungi kami untuk detail.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="background:#f8fafc;">
        <div class="container grid-3">
            <div>
                <h3>Balinese Massage With Aroma Therapy</h3>
                <p class="muted">Enhanced with essential oils for deep relaxation and rejuvenation.</p>
                <a class="btn-primary" href="{{ route('booking') }}">Book Now</a>
            </div>
            <div>
                <h3>Home Service Massage</h3>
                <p class="muted">Professional therapists bring treatments to the comfort of your home.</p>
                <a class="btn-primary" href="{{ route('booking') }}">Book Now</a>
            </div>
            <div>
                <h3>Face Massage by Natural Oil</h3>
                <p class="muted">Reduce stress and rejuvenate your skin with natural oils.</p>
                <a class="btn-primary" href="{{ route('booking') }}">Book Now</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Serving the Bali Area</h2>
            <p class="muted">Canggu, Pererenan, Seminyak, Kuta, Nusa Dua, Uluwatu, Jimbaran, Sanur, Denpasar, Ubud.</p>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="card">
                <div class="body">
                    <h3>Need 24 Hour Home Massage in Bali?</h3>
                    <p class="muted">Hubungi Real Massage Bali di +62 812-2025-9505 atau booking langsung.</p>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a class="btn-primary" href="{{ route('booking') }}">Book Home Massage</a>
                        <a class="btn" href="tel:+6281220259505" style="padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px;">Call Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


