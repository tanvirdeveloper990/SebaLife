@if ($package->theme === 'gold')
<article aria-labelledby="pkg-{{ $package->id }}-title"
            class="group flex flex-col rounded-3xl bg-gradient-to-br from-[#FFF7DC] via-white to-[#FFFAE9] p-5 sm:p-7 ring-1 ring-[#F1DFA0] shadow-[0_24px_60px_-38px_rgba(146,105,0,.5)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_30px_60px_-34px_rgba(224,168,0,.6)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">

            <div class="flex items-start justify-between gap-4">
              <div>
                <h2 id="pkg-{{ $package->id }}-title" class="font-display text-2xl font-bold tracking-tight text-[#B8860B] sm:text-3xl">{{ $package->name }}</h2>
                <p class="mt-1 font-display text-[13px] font-semibold text-seba-navy sm:text-sm">{{ $package->tagline }}</p>
              </div>
              <span
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#FFD75E] to-[#D99A00] text-white shadow-[0_10px_20px_-8px_rgba(217,154,0,.9)] ring-4 ring-white sm:h-14 sm:w-14">
                <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="currentColor" stroke="currentColor" stroke-width="1.2"
                  stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
              </span>
            </div>

            <p class="mt-3 text-[13px] leading-relaxed text-seba-ink sm:text-sm">{{ $package->description }}</p>

            <!-- features (check list) -->
            <ul class="mt-5 space-y-3.5">
@foreach ($package->features ?? [] as $feature)
<li class="flex items-center gap-3">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#F5A11B] text-white">
                  <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </span>
                <span class="text-sm font-semibold text-seba-navy sm:text-[15px]">{{ $feature }}</span>
              </li>
@endforeach
</ul>

            <!-- pricing -->
            <h3 class="mt-7 font-display text-sm font-bold text-[#B8860B]">{{ $package->name }} Pricing</h3>
            <div class="mt-2 overflow-x-auto rounded-xl ring-1 ring-[#F1DFA0]">
              <table class="w-full min-w-[300px] text-center text-xs sm:text-[13px]">
                <caption class="sr-only">{{ $package->name }} pricing by duration and membership type</caption>
                <thead class="bg-gradient-to-r from-[#E8B100] to-[#F2C230] text-seba-navy">
                  <tr>
                    <th scope="col" class="px-3 py-2.5 text-left font-semibold">Duration</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Single</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Joint</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Family</th>
                  </tr>
                </thead>
                <tbody class="text-seba-navy">
@foreach ($package->prices ?? [] as $row)
<tr class="odd:bg-white even:bg-[#FFF8E1]">
                    <th scope="row" class="px-3 py-2.5 text-left font-semibold">{{ $row['duration'] ?? '' }}</th>
                    <td class="px-3 py-2.5">{{ $row['single'] ?? '—' }}</td>
                    <td class="px-3 py-2.5">{{ $row['joint'] ?? '—' }}</td>
                    <td class="px-3 py-2.5">{{ $row['family'] ?? '—' }}</td>
                  </tr>
@endforeach
</tbody>
              </table>
            </div>

            <!-- membership types (with hover effect) -->
            <h3 class="mt-6 font-display text-sm font-bold text-[#B8860B]">Available Membership Types</h3>
            <ul class="mt-2 grid grid-cols-3 gap-2 sm:gap-3">

              <!-- Single -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#F1DFA0] transition duration-300 hover:-translate-y-1 hover:bg-[#F2B600] hover:ring-[#F2B600] hover:shadow-[0_14px_24px_-12px_rgba(224,168,0,.85)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F2B600]/15 text-[#B8860B] transition duration-300 group-hover/m:bg-white/40 group-hover/m:text-seba-navy">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                  </svg>
                </span>
                <span class="text-[11px] font-semibold leading-tight text-seba-navy sm:text-xs">Single
                  Membership</span>
              </li>

              <!-- Joint -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#F1DFA0] transition duration-300 hover:-translate-y-1 hover:bg-[#F2B600] hover:ring-[#F2B600] hover:shadow-[0_14px_24px_-12px_rgba(224,168,0,.85)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F2B600]/15 text-[#B8860B] transition duration-300 group-hover/m:bg-white/40 group-hover/m:text-seba-navy">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                  </svg>
                </span>
                <span class="text-[11px] font-semibold leading-tight text-seba-navy sm:text-xs">Joint
                  Membership</span>
              </li>

              <!-- Family -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#F1DFA0] transition duration-300 hover:-translate-y-1 hover:bg-[#F2B600] hover:ring-[#F2B600] hover:shadow-[0_14px_24px_-12px_rgba(224,168,0,.85)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F2B600]/15 text-[#B8860B] transition duration-300 group-hover/m:bg-white/40 group-hover/m:text-seba-navy">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                  </svg>
                </span>
                <span class="text-[11px] font-semibold leading-tight text-seba-navy sm:text-xs">Family
                  Membership</span>
              </li>
            </ul>

            <div class="mt-auto pt-7">
              @if ($portalArea === 'customer')
                <button type="button" onclick="openPkgModal({{ $package->id }})"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#F2B600] to-[#F7CB45] px-6 py-3.5 text-sm font-semibold text-seba-navy shadow-[0_14px_28px_-12px_rgba(224,168,0,.9)] transition duration-300 hover:-translate-y-0.5 hover:from-[#E0A800] hover:to-[#F2B600] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#F2B600]/40 motion-reduce:transition-none">
                  Choose {{ $package->name }}
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </button>
              @else
                <a href="{{ route('register') }}"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#F2B600] to-[#F7CB45] px-6 py-3.5 text-sm font-semibold text-seba-navy shadow-[0_14px_28px_-12px_rgba(224,168,0,.9)] transition duration-300 hover:-translate-y-0.5 hover:from-[#E0A800] hover:to-[#F2B600] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#F2B600]/40 motion-reduce:transition-none">
                  Choose {{ $package->name }}
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </a>
              @endif
            </div>
          </article>
@include('site.partials.package-modal')
@else
<article aria-labelledby="pkg-{{ $package->id }}-title"
            class="group flex flex-col rounded-3xl bg-gradient-to-br from-[#EEF3FA] via-white to-[#F5F8FC] p-5 sm:p-7 ring-1 ring-[#D3DEEC] shadow-[0_24px_60px_-38px_rgba(11,37,69,.45)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_30px_60px_-34px_rgba(22,96,184,.5)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">

            <div class="flex items-start justify-between gap-4">
              <div>
                <h2 id="pkg-{{ $package->id }}-title" class="font-display text-2xl font-bold tracking-tight text-seba-blue sm:text-3xl">{{ $package->name }}</h2>
                <p class="mt-1 font-display text-[13px] font-semibold text-seba-navy sm:text-sm">{{ $package->tagline }}</p>
              </div>
              <span
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#C9D3E0] to-[#8593A8] text-white shadow-[0_10px_20px_-8px_rgba(100,116,139,.8)] ring-4 ring-white sm:h-14 sm:w-14">
                <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="currentColor" stroke="currentColor" stroke-width="1.2"
                  stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
              </span>
            </div>

            <p class="mt-3 text-[13px] leading-relaxed text-seba-ink sm:text-sm">{{ $package->description }}</p>

            <!-- features (check list) -->
            <ul class="mt-5 space-y-3.5">
@foreach ($package->features ?? [] as $feature)
<li class="flex items-center gap-3">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-seba-blue text-white">
                  <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                  </svg>
                </span>
                <span class="text-sm font-semibold text-seba-navy sm:text-[15px]">{{ $feature }}</span>
              </li>
@endforeach
</ul>

            <!-- pricing -->
            <h3 class="mt-7 font-display text-sm font-bold text-seba-blue">{{ $package->name }} Pricing</h3>
            <div class="mt-2 overflow-x-auto rounded-xl ring-1 ring-[#D3DEEC]">
              <table class="w-full min-w-[300px] text-center text-xs sm:text-[13px]">
                <caption class="sr-only">{{ $package->name }} pricing by duration and membership type</caption>
                <thead class="bg-seba-blue text-white">
                  <tr>
                    <th scope="col" class="px-3 py-2.5 text-left font-semibold">Duration</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Single</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Joint</th>
                    <th scope="col" class="px-3 py-2.5 font-semibold">Family</th>
                  </tr>
                </thead>
                <tbody class="text-seba-navy">
@foreach ($package->prices ?? [] as $row)
<tr class="odd:bg-white even:bg-[#F3F7FC]">
                    <th scope="row" class="px-3 py-2.5 text-left font-semibold">{{ $row['duration'] ?? '' }}</th>
                    <td class="px-3 py-2.5">{{ $row['single'] ?? '—' }}</td>
                    <td class="px-3 py-2.5">{{ $row['joint'] ?? '—' }}</td>
                    <td class="px-3 py-2.5">{{ $row['family'] ?? '—' }}</td>
                  </tr>
@endforeach
</tbody>
              </table>
            </div>

            <!-- membership types (with hover effect) -->
            <h3 class="mt-6 font-display text-sm font-bold text-seba-blue">Available Membership Types</h3>
            <ul class="mt-2 grid grid-cols-3 gap-2 sm:gap-3">

              <!-- Single -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#D3DEEC] transition duration-300 hover:-translate-y-1 hover:bg-seba-blue hover:ring-seba-blue hover:shadow-[0_14px_24px_-12px_rgba(22,96,184,.7)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-seba-blue/10 text-seba-blue transition duration-300 group-hover/m:bg-white/20 group-hover/m:text-white">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                  </svg>
                </span>
                <span
                  class="text-[11px] font-semibold leading-tight text-seba-navy transition-colors duration-300 group-hover/m:text-white sm:text-xs">Single
                  Membership</span>
              </li>

              <!-- Joint -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#D3DEEC] transition duration-300 hover:-translate-y-1 hover:bg-seba-blue hover:ring-seba-blue hover:shadow-[0_14px_24px_-12px_rgba(22,96,184,.7)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-seba-blue/10 text-seba-blue transition duration-300 group-hover/m:bg-white/20 group-hover/m:text-white">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                  </svg>
                </span>
                <span
                  class="text-[11px] font-semibold leading-tight text-seba-navy transition-colors duration-300 group-hover/m:text-white sm:text-xs">Joint
                  Membership</span>
              </li>

              <!-- Family -->
              <li
                class="group/m flex cursor-pointer flex-col items-center gap-2 rounded-xl bg-white px-2 py-3.5 text-center ring-1 ring-[#D3DEEC] transition duration-300 hover:-translate-y-1 hover:bg-seba-blue hover:ring-seba-blue hover:shadow-[0_14px_24px_-12px_rgba(22,96,184,.7)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <span
                  class="flex h-9 w-9 items-center justify-center rounded-full bg-seba-blue/10 text-seba-blue transition duration-300 group-hover/m:bg-white/20 group-hover/m:text-white">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                  </svg>
                </span>
                <span
                  class="text-[11px] font-semibold leading-tight text-seba-navy transition-colors duration-300 group-hover/m:text-white sm:text-xs">Family
                  Membership</span>
              </li>
            </ul>

            <div class="mt-auto pt-7">
              @if ($portalArea === 'customer')
                <button type="button" onclick="openPkgModal({{ $package->id }})"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-seba-blue px-6 py-3.5 text-sm font-semibold text-white shadow-[0_14px_28px_-12px_rgba(22,96,184,.75)] transition duration-300 hover:-translate-y-0.5 hover:bg-seba-blueDark focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/30 motion-reduce:transition-none">
                  Choose {{ $package->name }}
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </button>
              @else
                <a href="{{ route('register') }}"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-seba-blue px-6 py-3.5 text-sm font-semibold text-white shadow-[0_14px_28px_-12px_rgba(22,96,184,.75)] transition duration-300 hover:-translate-y-0.5 hover:bg-seba-blueDark focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/30 motion-reduce:transition-none">
                  Choose {{ $package->name }}
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </a>
              @endif
            </div>
          </article>
@include('site.partials.package-modal')
@endif
