@extends('site.layout')

@section('title', 'Employee Registration – '.$site->company_name)

@section('content')
<section class="bg-gradient-to-b from-white via-seba-mist/60 to-seba-mist py-12 sm:py-16">
  <div class="mx-auto max-w-lg px-4">
    <div class="rounded-3xl bg-white p-6 shadow-[0_24px_60px_-38px_rgba(11,37,69,.45)] ring-1 ring-seba-line sm:p-9">
      <h1 class="font-display text-2xl font-bold text-seba-navy sm:text-3xl">Employee <span class="text-seba-green">Registration</span></h1>
      <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
        <span class="h-1 w-12 rounded-full bg-seba-green"></span>
        <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
      </span>
      <p class="mt-4 text-sm text-seba-ink">Create your {{ $site->company_name }} staff account and get your reference ID.</p>

      @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
      @endif

      <form action="{{ url('/employee/register') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        @php($field = 'block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-seba-blue')
        <div>
          <label for="er-name" class="mb-1.5 block text-sm font-semibold text-seba-navy">Full Name</label>
          <input id="er-name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Enter your full name" class="{{ $field }}">
        </div>
        <div>
          <label for="er-email" class="mb-1.5 block text-sm font-semibold text-seba-navy">Email</label>
          <input id="er-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="example@email.com" class="{{ $field }}">
        </div>
        <div>
          <label for="er-phone" class="mb-1.5 block text-sm font-semibold text-seba-navy">Phone <span class="font-normal text-seba-ink/60">(optional)</span></label>
          <input id="er-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="01XXXXXXXXX" class="{{ $field }}">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="er-pass" class="mb-1.5 block text-sm font-semibold text-seba-navy">Password</label>
            <input id="er-pass" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" class="{{ $field }}">
          </div>
          <div>
            <label for="er-pass2" class="mb-1.5 block text-sm font-semibold text-seba-navy">Confirm Password</label>
            <input id="er-pass2" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password" class="{{ $field }}">
          </div>
        </div>
        <button type="submit" class="btn-primary w-full !py-3.5">Create Employee Account</button>
        <p class="text-center text-sm text-seba-ink">Already registered? <a href="/employee/login" class="font-semibold text-seba-blue hover:underline">Login</a></p>
      </form>
    </div>
  </div>
</section>
@endsection
