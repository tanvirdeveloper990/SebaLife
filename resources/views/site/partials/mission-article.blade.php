@if ($index % 2 === 0)
<article aria-labelledby="mv-{{ $item->id }}-title"
          class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-seba-mist via-white to-seba-mist p-5 sm:p-8 lg:p-12 ring-1 ring-seba-line shadow-[0_24px_60px_-34px_rgba(11,37,69,.35)]">
          <div aria-hidden="true"
            class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-seba-blue/10 blur-3xl">
          </div>
          <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-seba-green/10 blur-3xl">
          </div>

          <div class="relative grid items-center gap-10 lg:gap-14 lg:grid-cols-[0.85fr_1.4fr]">

            <!-- text + image -->
            <div>
              <h2 id="mv-{{ $item->id }}-title" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-seba-navy">{{ $item->title }}</h2>
              <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                <span class="h-1 w-10 rounded-full bg-seba-green"></span>
                <span class="h-1 w-2.5 rounded-full bg-seba-blue"></span>
              </span>
              <p class="mt-4 max-w-[46ch] text-[13.5px] sm:text-[15px] leading-[1.75] text-seba-ink">{{ $item->description }}</p>

              <div class="group/img relative mx-auto lg:mx-0 mt-7 w-full max-w-xs sm:max-w-sm">
                <div aria-hidden="true"
                  class="absolute inset-0 translate-x-2.5 translate-y-2.5 rounded-2xl border-2 border-seba-green/30 transition-transform duration-500 group-hover/img:translate-x-1.5 group-hover/img:translate-y-1.5 motion-reduce:transition-none">
                </div>
                <img src="{{ $item->image_url ?: asset('site/assets/img/about/2.jpg') }}" alt="{{ $item->title }}" loading="lazy"
                  class="relative w-full rounded-2xl bg-white object-contain p-1.5 ring-1 ring-seba-line shadow-[0_18px_40px_-20px_rgba(11,37,69,.45)]" />
              </div>
            </div>

            <!-- icon cards -->
            <div>
              <p
                class="mb-5 flex items-center gap-3 text-xs sm:text-[13px] font-semibold uppercase tracking-wider text-seba-blue">
{{ $item->focus_title }}
<span class="h-px flex-1 bg-gradient-to-r from-seba-blue/30 to-transparent" aria-hidden="true"></span>
              </p>

              <ul class="grid gap-x-5 gap-y-4 sm:grid-cols-2">
@foreach ($item->items as $it)
<li class="group flex items-center">
                  <span
                    class="relative z-10 flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-full text-white ring-4 ring-white shadow-md transition duration-300 group-hover:scale-110 motion-reduce:transition-none" style="background: {{ $it->color }}">
                    @if ($it->icon_url)
<img src="{{ $it->icon_url }}" alt="" class="h-6 w-6 object-contain">
@else
<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
@endif
                  </span>
                  <div
                    class="-ml-6 flex min-h-[4.75rem] flex-1 flex-col justify-center rounded-xl bg-white py-3 pl-9 pr-4 ring-1 ring-seba-line shadow-[0_8px_22px_-14px_rgba(11,37,69,.3)] transition duration-300 group-hover:-translate-y-0.5 group-hover:ring-seba-blue/40 group-hover:shadow-[0_14px_28px_-14px_rgba(22,96,184,.45)] motion-reduce:transition-none">
                    <h3 class="font-display text-[13px] sm:text-sm font-semibold leading-snug text-seba-navy">{{ $it->title }}</h3>
                    <p class="mt-0.5 text-xs leading-relaxed text-seba-ink">{{ $it->text }}</p>
                  </div>
                </li>
@endforeach
</ul>
            </div>
          </div>
        </article>
@else
<article aria-labelledby="mv-{{ $item->id }}-title"
          class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-seba-mint via-white to-seba-mint p-5 sm:p-8 lg:p-12 ring-1 ring-seba-line shadow-[0_24px_60px_-34px_rgba(11,37,69,.35)]">
          <div aria-hidden="true"
            class="pointer-events-none absolute -left-20 -top-20 h-64 w-64 rounded-full bg-seba-green/10 blur-3xl">
          </div>
          <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-seba-blue/10 blur-3xl">
          </div>

          <!-- columns are swapped on lg: text block gets order-2 (right), icon list gets order-1 (left).
           On mobile the DOM order is kept: heading first, then icons. -->
          <div class="relative grid items-center gap-10 lg:gap-14 lg:grid-cols-[1.4fr_0.85fr]">

            <!-- text + image (RIGHT on desktop) -->
            <div class="lg:order-2">
              <h2 id="mv-{{ $item->id }}-title" class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-seba-navy">{{ $item->title }}</h2>
              <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
                <span class="h-1 w-10 rounded-full bg-seba-blue"></span>
                <span class="h-1 w-2.5 rounded-full bg-seba-green"></span>
              </span>
              <p class="mt-4 max-w-[46ch] text-[13.5px] sm:text-[15px] leading-[1.75] text-seba-ink">{{ $item->description }}</p>

              <div class="group/img relative mx-auto lg:mx-0 mt-7 w-full max-w-xs sm:max-w-sm">
                <div aria-hidden="true"
                  class="absolute inset-0 translate-x-2.5 translate-y-2.5 rounded-2xl border-2 border-seba-blue/30 transition-transform duration-500 group-hover/img:translate-x-1.5 group-hover/img:translate-y-1.5 motion-reduce:transition-none">
                </div>
                <img src="{{ $item->image_url ?: asset('site/assets/img/about/3.jpg') }}" alt="{{ $item->title }}" loading="lazy"
                  class="relative w-full rounded-2xl bg-white object-contain p-1.5 ring-1 ring-seba-line shadow-[0_18px_40px_-20px_rgba(11,37,69,.45)]" />
              </div>
            </div>

            <!-- icon cards (LEFT on desktop) -->
            <div class="lg:order-1">
              <p
                class="mb-5 flex items-center gap-3 text-xs sm:text-[13px] font-semibold uppercase tracking-wider text-seba-green">
{{ $item->focus_title }}
<span class="h-px flex-1 bg-gradient-to-r from-seba-green/30 to-transparent" aria-hidden="true"></span>
              </p>

              <ul class="grid gap-x-5 gap-y-4 sm:grid-cols-2">
@foreach ($item->items as $it)
<li class="group flex items-center">
                  <span
                    class="relative z-10 flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-full text-white ring-4 ring-white shadow-md transition duration-300 group-hover:scale-110 motion-reduce:transition-none" style="background: {{ $it->color }}">
                    @if ($it->icon_url)
<img src="{{ $it->icon_url }}" alt="" class="h-6 w-6 object-contain">
@else
<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
@endif
                  </span>
                  <div
                    class="-ml-6 flex min-h-[4.75rem] flex-1 flex-col justify-center rounded-xl bg-white py-3 pl-9 pr-4 ring-1 ring-seba-line shadow-[0_8px_22px_-14px_rgba(11,37,69,.3)] transition duration-300 group-hover:-translate-y-0.5 group-hover:ring-seba-blue/40 group-hover:shadow-[0_14px_28px_-14px_rgba(22,96,184,.45)] motion-reduce:transition-none">
                    <h3 class="font-display text-[13px] sm:text-sm font-semibold leading-snug text-seba-navy">{{ $it->title }}</h3>
                    <p class="mt-0.5 text-xs leading-relaxed text-seba-ink">{{ $it->text }}</p>
                  </div>
                </li>
@endforeach
</ul>
            </div>
          </div>
        </article>
@endif
