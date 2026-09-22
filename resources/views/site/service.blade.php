@extends('site.layout')

@section('title', $service->title.' – '.$site->company_name)

@section('content')
        <!-- ================= ICON SPRITE (paste once, anywhere in <body>) ================= -->
        <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
            <defs>
                <symbol id="s-stethoscope" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M11 2v2" />
                        <path d="M5 2v2" />
                        <path d="M5 3H4a2 2 0 0 0-2 2v4a6 6 0 0 0 12 0V5a2 2 0 0 0-2-2h-1" />
                        <path d="M8 15a6 6 0 0 0 12 0v-3" />
                        <circle cx="20" cy="10" r="2" />
                    </g>
                </symbol>
                <symbol id="s-file-check" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="m9 15 2 2 4-4" />
                    </g>
                </symbol>
                <symbol id="s-heart-pulse" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        <path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27" />
                    </g>
                </symbol>
                <symbol id="s-video" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m22 8-6 4 6 4V8Z" />
                        <rect x="2" y="6" width="14" height="12" rx="2" />
                    </g>
                </symbol>
                <symbol id="s-check" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </g>
                </symbol>
                <symbol id="s-arrow" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </g>
                </symbol>
                <symbol id="s-headset" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                        <path d="M21 16v2a4 4 0 0 1-4 4h-5" />
                    </g>
                </symbol>
                <symbol id="s-heart" viewBox="0 0 24 24">
                    <g fill="currentColor">
                        <path
                            d="M12 21s-7-4.5-9-9.2C1.6 8.4 3.6 5 7 5c2 0 3.4 1 5 3 1.6-2 3-3 5-3 3.4 0 5.4 3.4 4 6.8C19 16.5 12 21 12 21z" />
                    </g>
                </symbol>
            </defs>
        </svg>


        <!-- ================= SERVICE PAGE ================= -->
        <section class="relative bg-white">

            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pt-6 pb-14 lg:pb-20">

                <!-- Breadcrumb -->
                <nav aria-label="Breadcrumb" class="text-[11px] sm:text-xs text-seba-ink/80">
                    <ol class="flex flex-wrap items-center gap-1.5">
                        <li><a href="/" class="hover:text-seba-blue transition-colors">Home</a></li>
                        <li aria-hidden="true"><svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7 4l6 6-6 6-1.4-1.4L10.2 10 5.6 5.4z" />
                            </svg></li>
                        <li><a href="{{ route('services') }}" class="hover:text-seba-blue transition-colors">Our Services</a></li>
                        <li aria-hidden="true"><svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7 4l6 6-6 6-1.4-1.4L10.2 10 5.6 5.4z" />
                            </svg></li>
                        <li aria-current="page" class="font-medium text-seba-blue">{{ $service->title }}</li>
                    </ol>
                </nav>

                <div class="mt-6 space-y-10 sm:space-y-14">

                    <!-- ================= HERO ================= -->
                    <header
                        class="rounded-2xl bg-gradient-to-r from-seba-blueDark to-seba-blue px-6 py-9 sm:px-10 sm:py-12">
                        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                            <div class="max-w-2xl">
                                <h1
                                    class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-4xl">{{ $service->hero_title ?: $service->title }}</h1>
                                <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                                    <span class="h-1 w-12 rounded-full bg-seba-green"></span>
                                    <span class="h-1 w-3 rounded-full bg-white/70"></span>
                                </span>
                                <p class="mt-4 text-[13.5px] leading-[1.75] text-white/85 sm:text-[15px]">{{ $service->hero_text }}</p>
                            </div>

                            <a href="{{ route('contact') }}"
                                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-seba-blue shadow-sm transition duration-300 hover:bg-seba-mist focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 motion-reduce:transition-none">{{ $service->button_text ?: 'Request Service Now' }}</a>
                        </div>
                    </header>


                    <!-- ================= SERVICE OVERVIEW ================= -->
                    <section aria-labelledby="overview-title" class="bg-white">
                        <div class="grid items-center gap-8 lg:gap-14 lg:grid-cols-[1fr_1.05fr]">

                            <!-- image -->
                            <div class="group/img relative mx-auto w-full max-w-md lg:max-w-none">
                                <div
                                    class="relative aspect-[4/3] overflow-hidden rounded-2xl shadow-[0_10px_30px_-12px_rgba(11,37,69,.25)]">
                                    <img src="{{ $service->overview_image_url ?: asset('site/assets/img/services/1.jpg') }}" alt="{{ $service->title }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover/img:scale-105 motion-reduce:transition-none" />
                                </div>
                            </div>

                            <!-- text -->
                            <div>
                                <h2 id="overview-title"
                                    class="font-display text-2xl font-bold tracking-tight text-seba-navy sm:text-3xl">{!! two_tone($service->overview_title ?: 'Service Overview') !!}</h2>
                                <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                                    <span class="h-1 w-10 rounded-full bg-seba-green"></span>
                                    <span class="h-1 w-2.5 rounded-full bg-seba-blue"></span>
                                </span>
                                <div
                                    class="mt-5 max-w-[60ch] space-y-3.5 text-[13.5px] leading-[1.75] text-seba-ink sm:text-[15px]">
@foreach (preg_split('/\R{2,}/', trim((string) $service->overview_description)) as $para)
<p>{{ $para }}</p>
@endforeach
</div>
                            </div>
                        </div>
                    </section>


                    <!-- ================= KEY FEATURES ================= -->
                    <section aria-labelledby="features-title" class="bg-white">
                        <h2 id="features-title"
                            class="font-display text-2xl font-bold tracking-tight text-seba-navy sm:text-3xl">{!! two_tone($service->features_title ?: 'Key Features') !!}</h2>
                        <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                            <span class="h-1 w-10 rounded-full bg-seba-green"></span>
                            <span class="h-1 w-2.5 rounded-full bg-seba-blue"></span>
                        </span>

                        <ul class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-4">
@foreach ($service->features as $feature)
<li
                                class="group flex flex-col items-center rounded-2xl bg-white px-5 py-7 text-center shadow-[0_4px_20px_-6px_rgba(11,37,69,.15)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_30px_-10px_rgba(22,96,184,.35)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                                <span
                                    class="flex h-14 w-14 items-center justify-center rounded-xl text-white" style="background: {{ $feature->color }}">
                                    @if ($feature->icon_url)
<img src="{{ $feature->icon_url }}" alt="" class="h-7 w-7 object-contain">
@else
<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
@endif
                                </span>
                                <h3 class="mt-4 font-display text-[15px] font-semibold leading-snug text-seba-navy">{{ $feature->title }}</h3>
                                <p class="mt-2 text-[13px] leading-relaxed text-seba-ink">{{ $feature->text }}</p>
                            </li>
@endforeach
</ul>
                    </section>


                    <!-- ================= WHY CHOOSE + IMAGE ================= -->
                    <section aria-labelledby="why-title"
                        class="group/img relative isolate overflow-hidden rounded-2xl bg-white shadow-[0_4px_20px_-6px_rgba(11,37,69,.15)]">
                        <div class="grid md:grid-cols-[1fr_1fr]">

                            <!-- Left: content -->
                            <div class="relative z-10 flex flex-col justify-center p-6 sm:p-8 md:pr-0">
                                <h2 id="why-title"
                                    class="font-display text-xl font-bold leading-snug tracking-tight text-seba-navy sm:text-2xl">{!! two_tone($service->why_title ?: 'Why Choose Us?', 2, 'text-seba-blue') !!}</h2>
                                <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                                    <span class="h-1 w-10 rounded-full bg-seba-green"></span>
                                    <span class="h-1 w-2.5 rounded-full bg-seba-blue"></span>
                                </span>

                                <ul class="mt-6 space-y-4">
@foreach ($service->points as $point)
<li class="flex items-center gap-3">
                                        <span
                                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-seba-green text-white"><svg
                                                class="h-3.5 w-3.5" aria-hidden="true">
                                                <use href="#s-check" />
                                            </svg></span>
                                        <span class="text-[14px] font-medium text-seba-navy sm:text-[15px]">{{ $point->text }}</span>
                                    </li>
@endforeach
</ul>
                            </div>

                            <!-- Right: image only -->
                            <div class="relative min-h-[240px] md:min-h-full">
                                <img src="{{ $service->why_image_url ?: asset('site/assets/img/services/2.jpg') }}" alt="{{ $service->title }}" loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 ease-out group-hover/img:scale-105 motion-reduce:transition-none md:[-webkit-mask-image:linear-gradient(to_right,transparent,#000_28%)] md:[mask-image:linear-gradient(to_right,transparent,#000_28%)]" />
                            </div>
                        </div>
                    </section>


                    <!-- ================= CTA ================= -->
                    <div
                        class="rounded-2xl bg-gradient-to-r from-seba-blueDark to-seba-blue px-6 py-8 sm:px-10 sm:py-10">
                        <div
                            class="flex flex-col items-center gap-6 text-center sm:flex-row sm:justify-between sm:text-left">
                            <div class="flex flex-col items-center gap-4 sm:flex-row sm:gap-5">
                                <span
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                                    <svg class="h-7 w-7" aria-hidden="true">
                                        <use href="#s-headset" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-display text-xl font-bold leading-snug text-white sm:text-2xl">Need
                                        Medical Advice?</p>
                                    <p class="mt-1 text-[13.5px] text-white/85 sm:text-[15px]">Get connected with
                                        healthcare support today.</p>
                                </div>
                            </div>

                            <a href="{{ route('contact') }}"
                                class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-white px-7 py-3.5 text-sm font-semibold text-seba-navy shadow-sm transition duration-300 hover:bg-seba-mist focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 motion-reduce:transition-none">
                                Consult a Doctor
                                <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 motion-reduce:transition-none"
                                    aria-hidden="true">
                                    <use href="#s-arrow" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    @endsection
