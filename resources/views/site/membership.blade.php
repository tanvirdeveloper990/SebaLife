@extends('site.layout')

@section('title', 'Membership Plans – '.$site->company_name)

@section('content')

@if (request('payment') === 'failed')
  <div class="mx-auto mt-4 max-w-3xl rounded-xl bg-red-50 px-4 py-3 text-center text-sm text-red-700">Your payment could not be completed. Please try again.</div>
@elseif (request('payment') === 'cancelled')
  <div class="mx-auto mt-4 max-w-3xl rounded-xl bg-amber-50 px-4 py-3 text-center text-sm text-amber-700">Payment was cancelled.</div>
@endif

        <!-- ================= ICON SPRITE (paste once, anywhere in <body>) ================= -->
        <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
            <defs>
                <symbol id="m-stethoscope" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M11 2v2" />
                        <path d="M5 2v2" />
                        <path d="M5 3H4a2 2 0 0 0-2 2v4a6 6 0 0 0 12 0V5a2 2 0 0 0-2-2h-1" />
                        <path d="M8 15a6 6 0 0 0 12 0v-3" />
                        <circle cx="20" cy="10" r="2" />
                    </g>
                </symbol>
                <symbol id="m-drop" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z" />
                    </g>
                </symbol>
                <symbol id="m-hospital" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 6v4" />
                        <path d="M14 14h-4" />
                        <path d="M14 18h-4" />
                        <path d="M14 8h-4" />
                        <path d="M18 12h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h2" />
                        <path d="M18 22V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v18" />
                    </g>
                </symbol>
                <symbol id="m-hand-heart" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z" />
                        <path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                        <path
                            d="m7 20 1.6 1.4c.3.4.8.6 1.4.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9" />
                        <path d="m2 15 6 6" />
                    </g>
                </symbol>
                <symbol id="m-badge" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                        <path d="m9 12 2 2 4-4" />
                    </g>
                </symbol>
                <symbol id="m-headset" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z" />
                        <path d="M21 16v2a4 4 0 0 1-4 4h-5" />
                    </g>
                </symbol>
                <symbol id="m-users" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </g>
                </symbol>
                <symbol id="m-user" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </g>
                </symbol>
                <symbol id="m-home" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <path d="M9 22V12h6v10" />
                    </g>
                </symbol>
                <symbol id="m-phone" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </g>
                </symbol>
                <symbol id="m-card" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <path d="M2 10h20" />
                    </g>
                </symbol>
                <symbol id="m-shield-heart" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                        <path d="M12 15.5s-3-1.9-3-4a1.7 1.7 0 0 1 3-.9 1.7 1.7 0 0 1 3 .9c0 2.1-3 4-3 4z" />
                    </g>
                </symbol>
                <symbol id="m-medal" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M7.21 15 2.66 7.14a2 2 0 0 1 .13-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.14a2 2 0 0 1 .14 2.2L16.79 15" />
                        <path d="M11 12 5.12 2.2" />
                        <path d="m13 12 5.88-9.8" />
                        <path d="M8 7h8" />
                        <circle cx="12" cy="17" r="5" />
                        <path d="M12 18v-2h-.5" />
                    </g>
                </symbol>
                <symbol id="m-arrow" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </g>
                </symbol>
                <symbol id="m-heart" viewBox="0 0 24 24">
                    <g fill="currentColor">
                        <path
                            d="M12 21s-7-4.5-9-9.2C1.6 8.4 3.6 5 7 5c2 0 3.4 1 5 3 1.6-2 3-3 5-3 3.4 0 5.4 3.4 4 6.8C19 16.5 12 21 12 21z" />
                    </g>
                </symbol>
            </defs>
        </svg>


        <!-- ================= MEMBERSHIP PLANS ================= -->
        <section class="relative overflow-hidden bg-white">

            <div class="relative mx-auto max-w-6xl space-y-6 sm:space-y-8 px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-16">

                <!-- ================= TOP BANNER ================= -->
                <header
                    class="relative isolate overflow-hidden rounded-3xl bg-white ring-1 ring-seba-line shadow-[0_24px_60px_-36px_rgba(11,37,69,.45)]">

                    <div class="grid lg:grid-cols-[1.1fr_0.9fr]">

                        <div class="relative z-10 p-6 sm:p-8 lg:p-10">
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-seba-green/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-seba-greenDark ring-1 ring-seba-green/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-seba-green"></span> {{ $site->membership_hero_badge }}
                            </span>

                            <h1
                                class="mt-4 font-display text-2xl font-bold leading-tight tracking-tight text-seba-navy sm:text-4xl">
                                {{ $site->membership_hero_title_prefix }} <span class="text-seba-green">{{ $site->membership_hero_title_highlight }}</span><br class="hidden sm:block" />
                                {{ $site->membership_hero_title_suffix }}
                            </h1>
                            <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                                <span class="h-1 w-12 rounded-full bg-seba-green"></span>
                                <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
                                <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
                            </span>

                            <p class="mt-4 max-w-xl text-[13.5px] leading-[1.75] text-seba-ink sm:text-[15px]">
                                {{ $site->membership_hero_description }}
                            </p>

                            <!-- quick benefit icons -->
                            <ul class="mt-6 grid max-w-md grid-cols-4 gap-3">
                                <li class="flex flex-col items-center gap-1.5 text-center">
                                    <span
                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-seba-blue text-white ring-4 ring-seba-blue/10 shadow-md"><svg
                                            class="h-5 w-5" aria-hidden="true">
                                            <use href="#m-stethoscope" />
                                        </svg></span>
                                    <span
                                        class="text-[10.5px] font-semibold leading-tight text-seba-navy sm:text-xs">{{ $site->membership_benefit1_label }}</span>
                                </li>
                                <li class="flex flex-col items-center gap-1.5 text-center">
                                    <span
                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-seba-red text-white ring-4 ring-seba-red/10 shadow-md"><svg
                                            class="h-5 w-5" aria-hidden="true">
                                            <use href="#m-drop" />
                                        </svg></span>
                                    <span
                                        class="text-[10.5px] font-semibold leading-tight text-seba-navy sm:text-xs">{{ $site->membership_benefit2_label }}</span>
                                </li>
                                <li class="flex flex-col items-center gap-1.5 text-center">
                                    <span
                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-seba-green text-white ring-4 ring-seba-green/10 shadow-md"><svg
                                            class="h-5 w-5" aria-hidden="true">
                                            <use href="#m-hospital" />
                                        </svg></span>
                                    <span
                                        class="text-[10.5px] font-semibold leading-tight text-seba-navy sm:text-xs">{{ $site->membership_benefit3_label }}</span>
                                </li>
                                <li class="flex flex-col items-center gap-1.5 text-center">
                                    <span
                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-[#6B3FB0] text-white ring-4 ring-[#6B3FB0]/10 shadow-md"><svg
                                            class="h-5 w-5" aria-hidden="true">
                                            <use href="#m-hand-heart" />
                                        </svg></span>
                                    <span
                                        class="text-[10.5px] font-semibold leading-tight text-seba-navy sm:text-xs">{{ $site->membership_benefit4_label }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- family image -->
                        <div class="group/img relative min-h-[240px] overflow-hidden lg:min-h-full">
                            <img src="{{ $site->membership_hero_image_url }}"
                                alt="Happy family enjoying Seba Life healthcare support" loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 ease-out group-hover/img:scale-105 motion-reduce:transition-none lg:[-webkit-mask-image:linear-gradient(to_right,transparent,#000_28%)] lg:[mask-image:linear-gradient(to_right,transparent,#000_28%)]" />
                            <div
                                class="absolute right-3 top-3 z-10 flex items-center gap-1.5 rounded-2xl bg-white/85 px-3 py-2 shadow-[0_10px_24px_-10px_rgba(11,37,69,.45)] backdrop-blur sm:right-5 sm:top-5">
                                <p class="font-script text-lg font-semibold leading-[1.05] text-seba-blue sm:text-xl">
                                    {{ $site->membership_hero_sticker_line1 }}<br />{{ $site->membership_hero_sticker_line2 }}</p>
                                <svg class="h-4 w-4 shrink-0 self-start text-seba-red" aria-hidden="true">
                                    <use href="#m-heart" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </header>


                <!-- ================= PACKAGES ================= -->
                <div class="grid gap-6 sm:gap-8 lg:grid-cols-2">

                    <!-- ---------- SILVER ---------- -->
                    @foreach ($packages as $package)
@include('site.partials.package')
@endforeach

                </div>

                <!-- ================= PAYMENT OPTIONS ================= -->
                <section aria-labelledby="pay-title"
                    class="rounded-3xl bg-white p-6 sm:p-10 ring-1 ring-seba-line shadow-[0_24px_60px_-40px_rgba(11,37,69,.4)]">
                    <div class="mx-auto max-w-2xl text-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-seba-green/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-seba-greenDark ring-1 ring-seba-green/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-seba-green"></span> {{ $site->payment_badge }}
                        </span>

                        <h2 id="pay-title"
                            class="mt-4 font-display text-2xl font-bold leading-tight tracking-tight text-seba-navy sm:text-3xl">
                            {!! two_tone($site->payment_title, 2, 'text-seba-green', true) !!}
                        </h2>
                        <span class="mt-3 mx-auto flex w-fit items-center gap-1.5" aria-hidden="true">
                            <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
                            <span class="h-1 w-12 rounded-full bg-seba-green"></span>
                            <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
                        </span>

                        <p class="mt-4 text-[13.5px] leading-relaxed text-seba-ink sm:text-[15px]">
                            {{ $site->payment_subtitle }}
                        </p>
                    </div>

                    <ul class="mx-auto mt-7 grid max-w-3xl grid-cols-2 gap-4 sm:grid-cols-4">
                        @forelse ($paymentMethods as $method)
                            <li
                                class="flex flex-col items-center gap-4 rounded-xl bg-white px-4 py-8 ring-1 ring-seba-line shadow-[0_8px_20px_-14px_rgba(11,37,69,.3)] transition duration-300 hover:-translate-y-0.5 motion-reduce:transition-none">
                                @if ($method->logo_url)
                                    <span class="flex h-20 w-full items-center justify-center">
                                        <img src="{{ $method->logo_url }}" alt="{{ $method->name }}"
                                            class="max-h-20 max-w-full object-contain" />
                                    </span>
                                @else
                                    <span class="flex h-20 w-full max-w-[110px] items-center justify-center rounded-lg text-[15px] font-bold tracking-tight text-white"
                                        style="background-color: {{ $method->color }}">{{ $method->name }}</span>
                                @endif
                                <span class="text-sm font-bold text-seba-navy">{{ $method->name }}</span>
                            </li>
                        @empty
                            <li class="col-span-2 sm:col-span-4 py-6 text-center text-sm text-seba-ink/60">Payment methods will be listed here soon.</li>
                        @endforelse
                    </ul>
                </section>


                <!-- ================= CTA ================= -->
                <div
                    class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-seba-blueDark via-seba-blue to-seba-green px-6 py-7 sm:px-10 sm:py-9 shadow-[0_24px_50px_-24px_rgba(15,74,148,.75)]">
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -left-10 -top-14 h-44 w-44 rounded-full bg-white/10"></div>
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -bottom-16 right-1/4 h-40 w-40 rounded-full bg-white/10 blur-xl">
                    </div>

                    <div
                        class="relative flex flex-col items-center gap-6 text-center sm:flex-row sm:justify-between sm:text-left">
                        <div class="flex flex-col items-center gap-4 sm:flex-row sm:gap-5">
                            <span
                                class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-white/15 text-white ring-2 ring-white/40 backdrop-blur">
                                <svg class="h-8 w-8" aria-hidden="true">
                                    <use href="#m-shield-heart" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-display text-xl font-bold leading-snug text-white sm:text-2xl">
                                    {!! two_tone($site->membership_cta_title, 2, 'text-[#B8F0A8]') !!}</p>
                                <p class="mt-1 max-w-xl text-[13.5px] text-white/85 sm:text-[15px]">{{ $site->membership_cta_subtitle }}</p>
                            </div>
                        </div>

                        <a href="{{ $site->membership_cta_button_link }}"
                            class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-7 py-3.5 text-sm font-semibold text-seba-navy shadow-[0_14px_28px_-12px_rgba(0,0,0,.45)] transition duration-300 hover:-translate-y-0.5 hover:bg-seba-mist focus:outline-none focus-visible:ring-4 focus-visible:ring-white/40 motion-reduce:transition-none">
                            {{ $site->membership_cta_button_text }}
                            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 motion-reduce:transition-none"
                                aria-hidden="true">
                                <use href="#m-arrow" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
        </section>

    @endsection
