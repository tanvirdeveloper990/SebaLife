<section id="faq"
      class="relative overflow-hidden bg-gradient-to-b from-white via-seba-mist to-white py-14 sm:py-20 text-seba-ink font-sans">
      <!-- soft decorative glow -->
      <div class="pointer-events-none absolute -top-24 -left-24 h-72 w-72 rounded-full bg-seba-blue/10 blur-3xl"
        aria-hidden="true"></div>
      <div class="pointer-events-none absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-seba-green/10 blur-3xl"
        aria-hidden="true"></div>

      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-2xl text-center">
          <span
            class="inline-flex items-center gap-2 rounded-full border border-seba-green/20 bg-seba-mint px-4 py-1.5 text-xs font-semibold text-seba-greenDark">
            <span class="h-1.5 w-1.5 rounded-full bg-seba-green"></span>FAQ
          </span>
          <h2 class="mt-4 font-display font-bold tracking-tight text-seba-navy text-3xl sm:text-4xl lg:text-5xl">
            Questions people ask us</h2>
          <div class="mt-4 flex items-center justify-center gap-1.5" aria-hidden="true">
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
            <span class="h-1.5 w-12 rounded-full bg-seba-blue"></span>
            <span class="h-1.5 w-2 rounded-full bg-seba-green"></span>
          </div>
        </div>

        <div class="mx-auto mt-10 max-w-3xl space-y-3 sm:space-y-4">

          @foreach ($faqs as $faq)
<details
            class="faq-item group relative overflow-hidden rounded-2xl border border-seba-line bg-white shadow-sm transition-all duration-300 hover:border-seba-blue/30 hover:shadow-md open:border-seba-blue/30 open:shadow-lg">
            <span
              class="faq-bar absolute left-0 top-0 h-full w-1 bg-seba-green opacity-0 transition-opacity duration-300"
              aria-hidden="true"></span>
            <summary
              class="flex cursor-pointer items-center gap-3.5 px-4 py-4 sm:gap-4 sm:px-6 sm:py-5 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-seba-blue">
              <span
                class="faq-q grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-seba-mist text-seba-blue transition-colors duration-300 sm:h-10 sm:w-10">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.700" />
                  <circle cx="12" cy="17.500" r=".6" fill="currentColor" />
                </svg>
              </span>
              <span class="flex-1 font-display text-[15px] font-semibold leading-snug text-seba-navy sm:text-base">{{ $faq->question }}</span>
              <span
                class="faq-toggle grid h-8 w-8 shrink-0 place-items-center rounded-full bg-seba-mist text-seba-blue transition-colors duration-300">
                <svg class="faq-arrow h-4 w-4 transition-transform duration-300" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 9l6 6 6-6" />
                </svg>
              </span>
            </summary>
            <div class="faq-body px-4 pb-5 sm:px-6 sm:pb-6">
              <div class="ml-0 rounded-xl bg-seba-mist/70 px-4 py-3.5 sm:ml-[3.5rem] sm:px-5">
                <p class="text-sm leading-relaxed text-seba-ink sm:text-base">{{ $faq->answer }}</p>
              </div>
            </div>
          </details>
@endforeach

        </div>

      </div>
    </section>
