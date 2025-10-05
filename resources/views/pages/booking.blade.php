@extends('layouts.app')

@section('title', 'Book Now - Real Massage Bali')

@section('content')
<section class="section">
  <div class="container">
    <h2>Make an Appointment</h2>
    <p class="muted">Schedule your relaxing spa session today.</p>

    <form method="post" action="{{ route('booking.submit') }}" class="card" style="margin-top:16px;">
      @csrf
      <div class="body" style="display:grid; gap:12px;">
        <div style="display:grid; gap:8px;">
          <label for="name">Name *</label>
          <input id="name" name="name" value="{{ old('name') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('name')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('email')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="phone">Phone number *</label>
          <input id="phone" name="phone" value="{{ old('phone') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('phone')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="date">Date *</label>
          <input id="date" type="date" name="date" value="{{ old('date') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('date')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="time">Time *</label>
          <input id="time" type="time" name="time" value="{{ old('time') }}" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;"/>
          @error('time')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="service">Service *</nlabel>
          <select id="service" name="service" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
            <option value="">Select service</option>
            <option {{ old('service')==='Balinese Massage'?'selected':'' }}>Balinese Massage</option>
            <option {{ old('service')==='Thai Massage'?'selected':'' }}>Thai Massage</option>
            <option {{ old('service')==='Foot Reflexology'?'selected':'' }}>Foot Reflexology</option>
            <option {{ old('service')==='Deep Tissue'?'selected':'' }}>Deep Tissue</option>
            <option {{ old('service')==='Body Scrub'?'selected':'' }}>Body Scrub</option>
            <option {{ old('service')==='Head & Shoulder'?'selected':'' }}>Head & Shoulder</option>
          </select>
          @error('service')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div style="display:grid; gap:8px;">
          <label for="notes">Notes</label>
          <textarea id="notes" name="notes" rows="4" style="padding:10px; border:1px solid #e2e8f0; border-radius:8px;">{{ old('notes') }}</textarea>
          @error('notes')<small style="color:#b91c1c;">{{ $message }}</small>@enderror
        </div>
        <div>
          <button class="btn-primary" type="submit">Submit Booking</button>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection


