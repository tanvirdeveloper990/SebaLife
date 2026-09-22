@extends('site.layout')

@section('title', 'Our Services – '.$site->company_name)

@section('content')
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

        </div>
    </section>
@endsection
