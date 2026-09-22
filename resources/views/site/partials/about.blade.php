<!-- ================= WHO WE ARE ================= -->
    <section class="relative overflow-hidden bg-gradient-to-b from-white via-seba-mist/60 to-seba-mist">

      <!-- Soft background decoration (no layout impact) -->
      <div aria-hidden="true"
        class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-seba-blue/10 blur-3xl"></div>
      <div aria-hidden="true"
        class="pointer-events-none absolute -right-20 bottom-24 h-72 w-72 rounded-full bg-seba-green/10 blur-3xl"></div>
      <div aria-hidden="true" class="pointer-events-none absolute right-6 top-6 hidden h-24 w-24 opacity-60 sm:block"
        style="background-image: radial-gradient(#1660B8 1.2px, transparent 1.2px); background-size: 12px 12px; opacity:.18">
      </div>

      <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 pt-5 pb-12 lg:pb-16">

        <!-- Breadcrumb -->
        @if ($breadcrumb ?? false)
<nav aria-label="Breadcrumb" class="text-[11px] sm:text-xs text-seba-ink/80">
          <ol class="flex items-center gap-1.5">
            <li><a href="/" class="hover:text-seba-blue transition-colors">Home</a></li>
            <li aria-hidden="true">
              <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                <path d="M7 4l6 6-6 6-1.4-1.4L10.2 10 5.6 5.4z" />
              </svg>
            </li>
            <li aria-current="page" class="font-medium text-seba-navy">About Us</li>
          </ol>
        </nav>
@endif

        <!-- Main grid -->
        <div class="mt-6 lg:mt-10 grid items-center gap-12 lg:gap-14 lg:grid-cols-[1.05fr_1fr]">

          <!-- Text -->
          <div>
            <h2 class="font-display font-bold leading-tight tracking-tight text-4xl sm:text-5xl text-seba-navy">
              {{ $about->title1 }} <span class="text-seba-green">{{ $about->title2 }}</span>
            </h2>
            <!-- accent bar -->
            <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
              <span class="h-1 w-12 rounded-full bg-seba-green"></span>
              <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
              <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
            </span>

            @php($paras = preg_split('/\R{2,}/', trim((string) $about->description)))
<p
              class="mt-6 border-l-4 border-seba-green pl-4 font-semibold text-seba-navy text-[15px] sm:text-[17px] leading-relaxed">{{ $paras[0] ?? '' }}</p>
<div class="mt-5 space-y-3.5 text-[13.5px] sm:text-[15px] leading-[1.75] text-seba-ink max-w-[62ch]">
@foreach (array_slice($paras, 1) as $para)
<p @class(['font-medium text-seba-navy' => $loop->last && count($paras) > 2])>{{ $para }}</p>
@endforeach
</div>
          </div>

          <!-- Image -->
          <div class="group/img relative mx-auto w-full max-w-md lg:max-w-none pb-5">

            <!-- offset frame behind photo -->
            <div aria-hidden="true"
              class="absolute inset-0 translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 rounded-[28px] border-2 border-seba-green/40 transition-transform duration-500 ease-out group-hover/img:translate-x-2 group-hover/img:translate-y-2 motion-reduce:transition-none">
            </div>

            <!-- Photo -->
            <div
              class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-seba-blue/20 to-seba-mist shadow-[0_24px_60px_-24px_rgba(11,37,69,.45)] aspect-[4/3.6]">
              <img src="{{ $about->image_urls['about_image'] ?: asset('site/assets/img/about/1.jpg') }}" alt="Happy family — father, mother and son — smiling together"
                class="h-full w-full object-cover object-center transition-transform duration-700 ease-out group-hover/img:scale-105 motion-reduce:transition-none"
                loading="lazy" />
              <!-- subtle bottom shade so the badge always reads well -->
              <div aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-seba-navy/25 to-transparent">
              </div>
            </div>

            <!-- Badge -->
            <div
              class="absolute -bottom-1 right-3 sm:right-6 z-10 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-[0_16px_36px_-12px_rgba(11,37,69,.4)] ring-1 ring-seba-line transition duration-300 group-hover/img:-translate-y-1 motion-reduce:transition-none">
              <span
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-seba-mint text-seba-green">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path
                    d="M12 21s-7-4.5-9-9.2C1.6 8.4 3.6 5 7 5c2 0 3.4 1 5 3 1.6-2 3-3 5-3 3.4 0 5.4 3.4 4 6.8C19 16.5 12 21 12 21z" />
                </svg>
              </span>
              <div>
                <p class="font-display text-sm sm:text-[15px] font-bold leading-tight text-seba-blue">{{ $about->badge_title }}</p>
                <p class="font-display text-base sm:text-lg font-bold leading-tight text-seba-green">{{ $about->badge_subtitle }}</p>
                <span class="mt-1.5 block h-[3px] w-full rounded-full bg-seba-green"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Services -->
        <div class="mt-16 lg:mt-20 text-center">

          <ul class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">

            <!-- Doctor -->
            <li
              class="group relative flex flex-col items-center overflow-hidden rounded-2xl bg-white px-3 py-6 sm:py-8 text-center ring-1 ring-seba-line shadow-[0_8px_24px_-14px_rgba(11,37,69,.25)] transition duration-300 ease-out hover:-translate-y-1.5 hover:bg-seba-blue hover:ring-seba-blue hover:shadow-[0_22px_40px_-16px_rgba(22,96,184,.6)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
              <span aria-hidden="true"
                class="absolute inset-x-0 top-0 h-1 origin-left scale-x-100 bg-seba-blue transition-opacity duration-300 group-hover:opacity-0"></span>
              <span
                class="flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-seba-blue ring-4 ring-seba-blue/15 transition duration-300 group-hover:scale-110 group-hover:bg-white group-hover:ring-white/30 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                @if ($about->image_urls['card1_image'])
<img src="{{ $about->image_urls['card1_image'] }}" alt="" class="h-8 w-8 object-contain">
@else
<svg class="h-8 w-8 text-white transition-colors duration-300 group-hover:text-seba-blue"
                  viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <circle cx="16" cy="10" r="4.5" fill="currentColor" fill-opacity=".2" />
                  <path d="M7 27c0-5 4-8.5 9-8.5s9 3.5 9 8.5" />
                  <path d="M13 19l3 4 3-4" />
                  <path d="M16 13.5v0" />
                </svg>
@endif
              </span>
              <span
                class="mt-4 font-display text-lg sm:text-xl font-bold text-seba-blue transition-colors duration-300 group-hover:text-white">{{ $about->card1_count }}</span>
              <span
                class="mt-0.5 text-xs sm:text-[13px] font-medium text-seba-navy leading-snug transition-colors duration-300 group-hover:text-white/90">{{ $about->card1_text }}</span>
            </li>

            <!-- Blood -->
            <li
              class="group relative flex flex-col items-center overflow-hidden rounded-2xl bg-white px-3 py-6 sm:py-8 text-center ring-1 ring-seba-line shadow-[0_8px_24px_-14px_rgba(11,37,69,.25)] transition duration-300 ease-out hover:-translate-y-1.5 hover:bg-seba-red hover:ring-seba-red hover:shadow-[0_22px_40px_-16px_rgba(229,37,42,.6)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
              <span aria-hidden="true"
                class="absolute inset-x-0 top-0 h-1 bg-seba-red transition-opacity duration-300 group-hover:opacity-0"></span>
              <span
                class="flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-seba-red ring-4 ring-seba-red/15 transition duration-300 group-hover:scale-110 group-hover:bg-white group-hover:ring-white/30 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                @if ($about->image_urls['card2_image'])
<img src="{{ $about->image_urls['card2_image'] }}" alt="" class="h-8 w-8 object-contain">
@else
<svg class="h-8 w-8 text-white transition-colors duration-300 group-hover:text-seba-red"
                  viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 4c5 6.5 8 10.2 8 14a8 8 0 0 1-16 0c0-3.8 3-7.5 8-14z" fill="currentColor"
                    fill-opacity=".2" />
                  <path d="M16 15v6M13 18h6" />
                </svg>
@endif
              </span>
              <span
                class="mt-4 font-display text-lg sm:text-xl font-bold text-seba-red transition-colors duration-300 group-hover:text-white">{{ $about->card2_count }}</span>
              <span
                class="mt-0.5 text-xs sm:text-[13px] font-medium text-seba-navy leading-snug transition-colors duration-300 group-hover:text-white/90">{{ $about->card2_text }}</span>
            </li>

            <!-- Hospital -->
            <li
              class="group relative flex flex-col items-center overflow-hidden rounded-2xl bg-white px-3 py-6 sm:py-8 text-center ring-1 ring-seba-line shadow-[0_8px_24px_-14px_rgba(11,37,69,.25)] transition duration-300 ease-out hover:-translate-y-1.5 hover:bg-seba-green hover:ring-seba-green hover:shadow-[0_22px_40px_-16px_rgba(58,154,44,.6)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
              <span aria-hidden="true"
                class="absolute inset-x-0 top-0 h-1 bg-seba-green transition-opacity duration-300 group-hover:opacity-0"></span>
              <span
                class="flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-seba-green ring-4 ring-seba-green/15 transition duration-300 group-hover:scale-110 group-hover:bg-white group-hover:ring-white/30 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                @if ($about->image_urls['card3_image'])
<img src="{{ $about->image_urls['card3_image'] }}" alt="" class="h-8 w-8 object-contain">
@else
<svg class="h-8 w-8 text-white transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="M6 27V9l10-4 10 4v18z" fill="currentColor" fill-opacity=".2" />
                  <path d="M4 27h24" />
                  <path d="M16 11v7M12.5 14.5h7" />
                  <path d="M13 27v-5h6v5" />
                </svg>
@endif
              </span>
              <span
                class="mt-4 font-display text-lg sm:text-xl font-bold text-seba-green transition-colors duration-300 group-hover:text-white">{{ $about->card3_count }}</span>
              <span
                class="mt-0.5 text-xs sm:text-[13px] font-medium text-seba-navy leading-snug transition-colors duration-300 group-hover:text-white/90">{{ $about->card3_text }}</span>
            </li>

            <!-- Health Point -->
            <li
              class="group relative flex flex-col items-center overflow-hidden rounded-2xl bg-white px-3 py-6 sm:py-8 text-center ring-1 ring-seba-line shadow-[0_8px_24px_-14px_rgba(11,37,69,.25)] transition duration-300 ease-out hover:-translate-y-1.5 hover:bg-[#6B3FB0] hover:ring-[#6B3FB0] hover:shadow-[0_22px_40px_-16px_rgba(107,63,176,.6)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
              <span aria-hidden="true"
                class="absolute inset-x-0 top-0 h-1 bg-[#6B3FB0] transition-opacity duration-300 group-hover:opacity-0"></span>
              <span
                class="flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-[#6B3FB0] ring-4 ring-[#6B3FB0]/15 transition duration-300 group-hover:scale-110 group-hover:bg-white group-hover:ring-white/30 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
                <!-- Hand holding heart -->
                @if ($about->image_urls['card4_image'])
<img src="{{ $about->image_urls['card4_image'] }}" alt="" class="h-8 w-8 object-contain">
@else
<svg class="h-8 w-8 text-white transition-colors duration-300 group-hover:text-[#6B3FB0]"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path
                    d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"
                    fill="currentColor" fill-opacity=".25" />
                  <path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                  <path d="m7 20 1.6 1.4c.3.4.8.6 1.4.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9" />
                  <path d="m2 15 6 6" />
                </svg>
@endif
              </span>
              <span
                class="mt-4 font-display text-lg sm:text-xl font-bold text-[#6B3FB0] transition-colors duration-300 group-hover:text-white">{{ $about->card4_count }}</span>
              <span
                class="mt-0.5 text-xs sm:text-[13px] font-medium text-seba-navy leading-snug transition-colors duration-300 group-hover:text-white/90">{{ $about->card4_text }}</span>
            </li>

          </ul>
        </div>
      </div>
    </section>
    <!-- ================= /WHO WE ARE ================= -->

  