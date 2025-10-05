@extends('layouts.app')

@section('title', 'Contact - Real Massage Bali')

@section('content')
<section class="section">
  <div class="container">
    <h2>Contact Us</h2>
    <p class="muted">Open 24 hours • Phone: +62 812-2025-9505 • Email: realmassagebali@gmail.com</p>

    <form method="post" action="{{ route('contact.submit') }}" class="card" style="margin-top:16px;">
      @csrf
      <div class="body" style="display:grid; gap:12px;">
        <div style="display:grid; gap:8px;">
          <label for="name">Name *</label>
          <input id="name" name="name" value="{{ old('name') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('name')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="email">Email *</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('email')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="phone">Phone number *</label>
          <input id="phone" name="phone" value="{{ old('phone') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('phone')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="message">Message *</label>
          <textarea id="message" name="message" rows="5" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;">{{ old('message') }}</textarea>
          @error('message')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div>
          <button class="btn-primary" type="submit">Send Message</button>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection


