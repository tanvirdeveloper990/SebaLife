@extends('site.layout')

@section('title', 'Our Mission & Vision – '.$site->company_name)

@section('content')
    <!-- ================= ICON SPRITE (paste once, anywhere in <body>) ================= -->
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
      <defs>
        <symbol id="i-hand-heart" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z" />
            <path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
            <path d="m7 20 1.6 1.4c.3.4.8.6 1.4.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9" />
            <path d="m2 15 6 6" />
          </g>
        </symbol>
        <symbol id="i-clock" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 6v6l4 2" />
          </g>
        </symbol>
        <symbol id="i-banknote" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="6" width="20" height="12" rx="2" />
            <circle cx="12" cy="12" r="2" />
            <path d="M6 12h.01M18 12h.01" />
          </g>
        </symbol>
        <symbol id="i-shield" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
            <path d="m9 12 2 2 4-4" />
          </g>
        </symbol>
        <symbol id="i-heart-pulse" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
            <path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27" />
          </g>
        </symbol>
        <symbol id="i-phone" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="2" width="14" height="20" rx="2" />
            <path d="M12 18h.01" />
          </g>
        </symbol>
        <symbol id="i-users" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </g>
        </symbol>
        <symbol id="i-unlock" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 9.9-1" />
          </g>
        </symbol>
        <symbol id="i-badge" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
            <path d="m9 12 2 2 4-4" />
          </g>
        </symbol>
        <symbol id="i-cpu" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2" />
            <rect x="9" y="9" width="6" height="6" />
            <path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2" />
          </g>
        </symbol>
        <symbol id="i-home" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            <path d="M9 22V12h6v10" />
          </g>
        </symbol>
        <symbol id="i-trend" viewBox="0 0 24 24">
          <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 7 13.5 15.5l-5-5L2 17" />
            <path d="M16 7h6v6" />
          </g>
        </symbol>
      </defs>
    </svg>


    <!-- ================= BANNER ================= -->
    <section class="relative isolate overflow-hidden bg-seba-mist">
      <!-- Banner image -->
      <img src="{{ $site->mission_banner_url }}" alt=""
        class="absolute inset-0 -z-20 h-full w-full object-cover object-right" />
      <!-- readability overlay (text left, image right) -->
      <div aria-hidden="true"
        class="absolute inset-0 -z-10 bg-gradient-to-r from-white/95 via-white/80 to-white/20 sm:from-white sm:to-transparent">
      </div>

      <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24">
        <div class="max-w-xl">
          <h1
            class="font-display font-bold leading-tight tracking-tight text-3xl sm:text-4xl lg:text-5xl text-seba-navy">
            Our <span class="text-seba-green">Mission &amp; Vision</span>
          </h1>
          <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
            <span class="h-1 w-12 rounded-full bg-seba-green"></span>
            <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
            <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
          </span>
          <p class="mt-5 font-display text-base sm:text-lg font-semibold text-seba-blue">
            A healthier people, a stronger Bangladesh
          </p>

        </div>
      </div>
    </section>


    <!-- ================= MISSION + VISION ================= -->
    <section class="relative overflow-hidden bg-white py-12 sm:py-16 lg:py-20">
      <div class="mx-auto max-w-6xl space-y-8 sm:space-y-10 px-4 sm:px-6 lg:px-8">

        @foreach ($missions as $index => $item)
@include('site.partials.mission-article')
@endforeach


        <!-- ---------- CLOSING CTA ---------- -->
        <div
          class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-seba-navy via-seba-blueDark to-seba-blue px-6 py-8 sm:px-10 sm:py-10 shadow-[0_24px_50px_-24px_rgba(11,37,69,.7)]">
          <div aria-hidden="true"
            class="pointer-events-none absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10"></div>
          <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-16 left-1/4 h-40 w-40 rounded-full bg-seba-green/20 blur-2xl">
          </div>

          <div
            class="relative flex flex-col items-center gap-6 text-center sm:flex-row sm:justify-between sm:text-left">
            <div>
              <p class="font-display text-lg sm:text-2xl font-semibold leading-snug text-white">
                Together for a Healthier, Stronger Bangladesh
              </p>
              <span class="mt-3 mx-auto sm:mx-0 block h-[3px] w-14 rounded-full bg-seba-green"
                aria-hidden="true"></span>
            </div>
            <a href="{{ route('register') }}"
              class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-seba-green px-7 py-3.5 text-sm font-semibold text-white shadow-[0_12px_26px_-10px_rgba(58,154,44,.8)] transition duration-300 hover:-translate-y-0.5 hover:bg-seba-greenDark focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 motion-reduce:transition-none">
              Join Seba Life Today
              <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 20 20"
                fill="currentColor" aria-hidden="true">
                <path d="M7 4l6 6-6 6-1.4-1.4L10.2 10 5.6 5.4z" />
              </svg>
            </a>
          </div>
        </div>

      </div>
    </section>




  @endsection
