@extends('site.layout')

@section('content')


    <!-- ===================== HERO SLIDER ===================== -->
    <section id="home" class="relative w-full overflow-hidden bg-white" aria-roledescription="carousel"
      aria-label="SEBA Life highlights">

      <div class="relative w-full">
        <div id="slides" class="grid w-full items-start overflow-hidden" aria-live="off">
          @forelse ($banners as $banner)
          <article class="slide {{ $loop->first ? 'is-active' : '' }} w-full" role="group" aria-roledescription="slide"
            aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @if (! $loop->first) aria-hidden="true" @endif>
            <img src="{{ $banner->banner_image_url }}" alt="{{ $site->company_name }} banner {{ $loop->iteration }}" width="1600" height="600"
              @if (! $loop->first) loading="lazy" @endif class="block aspect-[10/5] w-full object-cover object-center" />
          </article>
          @empty
          <article class="slide is-active w-full" role="group" aria-roledescription="slide" aria-label="1 of 1">
            <img src="{{ asset('site/assets/img/banner/1.jpg') }}" alt="{{ $site->company_name }} banner" width="1600" height="600"
              class="block aspect-[10/5] w-full object-cover object-center" />
          </article>
          @endforelse
        </div>

        <!-- Prev / Next arrows (over the image) -->
        <button id="prev" type="button"
          class="absolute left-2 top-1/2 z-10 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-seba-navy shadow-md transition duration-300 hover:scale-110 hover:bg-white hover:text-seba-blue motion-reduce:transition-none sm:left-5 sm:h-11 sm:w-11"
          aria-label="Previous slide">
          <svg class="ico h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true">
            <use href="#i-left" />
          </svg>
        </button>
        <button id="next" type="button"
          class="absolute right-2 top-1/2 z-10 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-seba-navy shadow-md transition duration-300 hover:scale-110 hover:bg-white hover:text-seba-blue motion-reduce:transition-none sm:right-5 sm:h-11 sm:w-11"
          aria-label="Next slide">
          <svg class="ico h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true">
            <use href="#i-right" />
          </svg>
        </button>
      </div>

      <!-- Dots -->
      <div id="dots" class="flex items-center justify-center gap-2 py-3" role="group" aria-label="Choose slide">
        @foreach (range(1, max($banners->count(), 1)) as $n)
        <button type="button" class="dot" aria-label="Go to slide {{ $n }}" @if ($loop->first) aria-current="true" @endif></button>
        @endforeach
      </div>

    </section>


    @include('site.partials.about')


    <!-- services -->
    <section id="services" class="py-10 md:py-16 bg-white text-seba-ink font-sans">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-8 md:mb-12">
          <div class="text-center sm:text-left">
            <div class="flex items-center justify-center sm:justify-start gap-2 mb-3">
              <span class="h-1.5 w-10 rounded-full bg-seba-green"></span>
              <span class="h-1.5 w-2 rounded-full bg-seba-blue"></span>
              <span class="text-xs sm:text-sm font-semibold text-seba-green tracking-wide">What We Offer</span>
            </div>
            <h2 class="font-display font-bold text-seba-navy tracking-tight text-3xl sm:text-4xl lg:text-5xl">Our
              Services</h2>
            <p class="mt-3 max-w-xl mx-auto sm:mx-0 text-sm sm:text-base text-seba-ink/80">
              Trained caregivers and nursing support, available at home or at our care centre.
            </p>
          </div>

          @if ($moreServices)
<!-- Desktop / tablet: View all button (hidden on mobile) -->
          <a href="{{ route('services') }}"
            class="hidden sm:inline-flex items-center gap-2 shrink-0 rounded-full bg-seba-blue hover:bg-seba-blueDark text-white font-semibold text-sm px-6 py-3 shadow-sm hover:shadow-md transition-colors">
            View all services
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
          </a>
@endif
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
@foreach ($services as $service)
<a href="{{ route('service', $service->slug) }}"
            class="svc-card group flex flex-col overflow-hidden rounded-2xl bg-white border border-seba-line shadow-sm hover:shadow-xl hover:border-seba-blue/40 hover:-translate-y-1 transition-all duration-300">
            <div class="relative aspect-[3/2] overflow-hidden bg-seba-mist">
              <img src="{{ $service->card_image_url ?: asset('site/assets/img/services/1.jpg') }}" alt="{{ $service->title }}" loading="lazy"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
              <div
                class="absolute inset-0 bg-gradient-to-t from-seba-navy/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              </div>
            </div>
            <div
              class="flex flex-1 items-center justify-between gap-2 px-3 py-3 sm:px-5 sm:py-4 border-t-4 border-t-transparent group-hover:border-t-seba-green transition-colors">
              <h3 class="font-display text-[13px] sm:text-base font-semibold text-seba-navy leading-snug line-clamp-2">{{ $service->title }}</h3>
              <span
                class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-full bg-seba-mist text-seba-blue group-hover:bg-seba-blue group-hover:text-white transition-colors"><svg
                  class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg></span>
            </div>
          </a>
@endforeach

        </div>
        <!-- /Grid -->

        @if ($moreServices)
<!-- Mobile only: View all button below the grid -->
        <div class="mt-8 flex justify-center sm:hidden">
          <a href="{{ route('services') }}"
            class="inline-flex items-center justify-center gap-2 rounded-full bg-seba-blue hover:bg-seba-blueDark text-white font-semibold text-sm px-5 py-2.5 shadow-sm hover:shadow-md transition-colors">
            View all services
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        </div>
@endif

      </div>
    </section>


    <!-- ===================== MEMBERSHIP PLANS ===================== -->
    <section id="membership" class="py-8 md:py-8 bg-white text-seba-ink font-sans">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-8 md:mb-12">
          <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-seba-green">Membership
            Plans</span>
          <h2 class="mt-2 font-display font-bold text-seba-navy tracking-tight text-3xl sm:text-4xl lg:text-5xl">
            Choose <span class="text-seba-blue">Your Plan</span>
          </h2>
          <div class="mt-3 flex items-center justify-center gap-1.5">
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
            <span class="h-1.5 w-12 rounded-full bg-seba-blue"></span>
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
          </div>
        </div>

        <!-- ================= PACKAGES ================= -->
        <div class="grid gap-6 sm:gap-8 lg:grid-cols-2">

          <!-- ---------- SILVER ---------- -->
          @foreach ($packages as $package)
@include('site.partials.package')
@endforeach

        </div>
      </div>
    </section>



    <!-- review section -->
    @if ($reviews->count())
@include('site.partials.faq-section')

    <section id="testimonials" class="relative overflow-hidden bg-white py-8 md:py-8 text-seba-ink font-sans">
      <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-seba-green/10 blur-3xl"
        aria-hidden="true"></div>
      <div class="pointer-events-none absolute -bottom-24 left-0 h-72 w-72 rounded-full bg-seba-blue/10 blur-3xl"
        aria-hidden="true"></div>

      <div class="relative max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mx-auto mb-10 max-w-2xl text-center md:mb-14">
          <span
            class="inline-flex items-center gap-2 rounded-full border border-seba-green/20 bg-seba-mint px-4 py-1.5 text-xs font-semibold text-seba-greenDark">
            <span class="h-1.5 w-1.5 rounded-full bg-seba-green"></span>Client Testimonials
          </span>
          <h2 class="mt-4 font-display font-bold tracking-tight text-seba-navy text-3xl sm:text-4xl lg:text-5xl">What
            Our Patients Say</h2>
          <div class="mt-4 flex items-center justify-center gap-1.5" aria-hidden="true">
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
            <span class="h-1.5 w-12 rounded-full bg-seba-blue"></span>
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
          </div>
        </div>

        <!-- Slider -->
        <div class="testimonialSwiper swiper !px-1 !pt-3 !pb-14">
          <div class="swiper-wrapper">

            @foreach ($reviews as $review)
<div class="swiper-slide !h-auto">
              <figure
                class="t-card relative flex h-full flex-col rounded-3xl border border-seba-line bg-white p-5 sm:p-6 shadow-sm">
                <svg class="absolute right-5 top-5 h-8 w-8 text-seba-blue/10" viewBox="0 0 24 24" fill="currentColor"
                  aria-hidden="true">
                  <path
                    d="M9.500 6C6.500 7 4 9.800 4 13.500V18h6v-6H7c0-2 1.200-3.300 3-4zM19.500 6c-3 1-5.500 3.800-5.500 7.500V18h6v-6h-3c0-2 1.200-3.300 3-4z" />
                </svg>
                <div class="flex items-center gap-3.5">
                  @if ($review->image_url)
<img src="{{ $review->image_url }}" alt="" class="h-12 w-12 shrink-0 rounded-full object-cover ring-4 ring-seba-mist">
@else
<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-seba-blue to-seba-blueDark font-display text-sm font-bold text-white ring-4 ring-seba-mist">{{ mb_strtoupper(mb_substr($review->name, 0, 2)) }}</span>
@endif
                  <div>
                    <figcaption class="font-display text-base font-semibold text-seba-navy leading-tight">{{ $review->name }}</figcaption>
                    <div class="mt-1 flex items-center gap-0.5" role="img" aria-label="{{ $review->rating }} out of 5 stars">
@for ($s = 1; $s <= 5; $s++)
<svg class="h-4 w-4 {{ $s <= $review->rating ? 'text-amber-400' : 'text-slate-300' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6L10 15.100 4.700 18l1.100-6L1.400 7.800l6-.8z" /></svg>
@endfor
</div>
                  </div>
                </div>
                <blockquote
                  class="mt-4 flex-1 rounded-2xl bg-seba-mist px-4 py-4 text-sm leading-relaxed text-seba-ink sm:text-[15px]">{{ $review->text }}</blockquote>
              </figure>
            </div>
@endforeach


          </div>
          <div class="swiper-pagination !bottom-2"></div>
        </div>

      </div>
    </section>
@endif
  @endsection

@push('scripts')
<script>
    (function () {
      var CSS = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css';
      var JS = 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js';

      // Swiper page e na thakle nijei load kore nibe
      function ensureSwiper(cb) {
        if (!document.querySelector('link[href*="swiper"]')) {
          var l = document.createElement('link'); l.rel = 'stylesheet'; l.href = CSS; document.head.appendChild(l);
        }
        if (window.Swiper) return cb();
        var s = document.createElement('script'); s.src = JS; s.onload = cb;
        s.onerror = function () { console.error('Swiper load hoyni — internet/CDN check korun'); };
        document.head.appendChild(s);
      }

      function init() {
        new Swiper('#testimonials .testimonialSwiper', {
          slidesPerView: 1.08,
          spaceBetween: 16,
          centeredSlides: true,
          loop: true,
          grabCursor: true,
          speed: 600,
          autoplay: { delay: 4500, disableOnInteraction: false, pauseOnMouseEnter: true },
          pagination: { el: '#testimonials .swiper-pagination', clickable: true },
          breakpoints: {
            640: { slidesPerView: 1.6, spaceBetween: 20 },
            768: { slidesPerView: 2.2, spaceBetween: 24 },
            1024: { slidesPerView: 3, spaceBetween: 28 }
          }
        });
      }

      function start() { ensureSwiper(init); }
      if (document.readyState === 'complete') start();
      else window.addEventListener('load', start);
    })();
  </script>
@endpush
