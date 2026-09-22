<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $site->company_name.' – Your Health, Our Care')</title>
  <meta name="description"
    content="SEBA Life is a healthcare support platform offering 24/7 doctor consultation, blood assistance, hospital cashback and health point benefits for individuals and families across Bangladesh.">
  <meta name="theme-color" content="#1660B8">
  <link rel="icon" href="{{ $site->favicon_url }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap"
    rel="stylesheet">


  <!-- JS flag so scroll-reveal content is never hidden when JavaScript is off -->
  <script>document.documentElement.classList.add('js');</script>

  <!-- Tailwind Play CDN: fine for prototyping. For production, build Tailwind with the CLI and replace this tag with your compiled CSS. -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('site/assets') }}/css/main.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            seba: {
              blue: '#1660B8', blueDark: '#0F4A94', navy: '#0B2545',
              green: '#3A9A2C', greenDark: '#2C7A20',
              mist: '#F1F7FD', mint: '#EFF8EC', line: '#E1E9F3', ink: '#3A4A61', red: '#E5252A'
            }
          },
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            display: ['Poppins', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            script: ['Caveat', 'cursive']
          }
        }
      }
    };
  </script>

  @verbatim
<style type="text/tailwindcss">
    @layer components {
      .container-x { @apply mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8; }
      .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2; }
      .btn-primary { @apply btn bg-seba-blue text-white shadow-md shadow-seba-blue/25 hover:-translate-y-0.5 hover:bg-seba-blueDark hover:shadow-lg hover:shadow-seba-blue/30; }
      .btn-ghost { @apply btn border border-seba-line bg-white text-seba-navy hover:-translate-y-0.5 hover:border-seba-blue/40 hover:text-seba-blue; }
      .nav-link { @apply inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-seba-navy transition-colors hover:bg-seba-mist hover:text-seba-blue; }
      .dd-link { @apply flex items-start gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-seba-mist; }
      .m-link { @apply block rounded-xl px-3 py-3 text-[15px] font-medium text-seba-navy transition-colors hover:bg-seba-mist; }
      .eyebrow { @apply inline-flex items-center gap-2 text-sm font-semibold text-seba-greenDark; }
      .h-section { @apply font-display text-3xl font-semibold leading-tight text-seba-navy sm:text-4xl; }
      .foot-link { @apply text-sm text-white/70 transition-colors hover:text-white; }
    }
  </style>
@endverbatim


</head>

<body class="bg-white font-sans text-seba-ink antialiased">

  <!-- ============ SVG SPRITE (icons + illustrations, defined once) ============ -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">

    <!-- UI icons (24x24, use with class="ico") -->
    <symbol id="i-chev" viewBox="0 0 24 24">
      <path d="m6 9 6 6 6-6" />
    </symbol>
    <symbol id="i-menu" viewBox="0 0 24 24">
      <path d="M4 6h16M4 12h16M4 18h16" />
    </symbol>
    <symbol id="i-x" viewBox="0 0 24 24">
      <path d="M18 6 6 18M6 6l12 12" />
    </symbol>
    <symbol id="i-left" viewBox="0 0 24 24">
      <path d="m15 18-6-6 6-6" />
    </symbol>
    <symbol id="i-right" viewBox="0 0 24 24">
      <path d="m9 18 6-6-6-6" />
    </symbol>
    <symbol id="i-phone" viewBox="0 0 24 24">
      <path
        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
    </symbol>
    <symbol id="i-mail" viewBox="0 0 24 24">
      <rect width="20" height="16" x="2" y="4" rx="2" />
      <path d="m22 7-10 7L2 7" />
    </symbol>
    <symbol id="i-pin" viewBox="0 0 24 24">
      <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" />
      <circle cx="12" cy="10" r="3" />
    </symbol>
    <symbol id="i-stethoscope" viewBox="0 0 24 24">
      <path d="M6 3H5a2 2 0 0 0-2 2v4a5 5 0 0 0 10 0V5a2 2 0 0 0-2-2h-1" />
      <path d="M8 14v1a5 5 0 0 0 10 0v-2" />
      <circle cx="18" cy="11" r="2" />
    </symbol>
    <symbol id="i-drop" viewBox="0 0 24 24">
      <path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5S12.5 5 12 2.5C11.5 5 10 7.4 8 9.5S5 13 5 15a7 7 0 0 0 7 7z" />
    </symbol>
    <symbol id="i-hospital" viewBox="0 0 24 24">
      <path d="M3 21V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v15" />
      <path d="M2 21h20M12 8v6M9 11h6" />
      <path d="M10 21v-3h4v3" />
    </symbol>
    <symbol id="i-heart" viewBox="0 0 24 24">
      <path
        d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z" />
    </symbol>
    <symbol id="i-users" viewBox="0 0 24 24">
      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
      <circle cx="9" cy="7" r="4" />
      <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
    </symbol>
    <symbol id="i-target" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="10" />
      <circle cx="12" cy="12" r="6" />
      <circle cx="12" cy="12" r="2" />
    </symbol>
    <symbol id="i-user-plus" viewBox="0 0 24 24">
      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
      <circle cx="9" cy="7" r="4" />
      <path d="M19 8v6M22 11h-6" />
    </symbol>
    <symbol id="i-login" viewBox="0 0 24 24">
      <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
    </symbol>
    <symbol id="i-briefcase" viewBox="0 0 24 24">
      <rect width="20" height="14" x="2" y="7" rx="2" />
      <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
    </symbol>
    <symbol id="i-check" viewBox="0 0 24 24">
      <path d="M20 6 9 17l-5-5" />
    </symbol>
    <symbol id="i-shield" viewBox="0 0 24 24">
      <path
        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.5 3.8 17 5 19 5a1 1 0 0 1 1 1z" />
      <path d="m9 12 2 2 4-4" />
    </symbol>
    <symbol id="i-facebook" viewBox="0 0 24 24">
      <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
    </symbol>
    <symbol id="i-linkedin" viewBox="0 0 24 24">
      <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z" />
      <rect width="4" height="12" x="2" y="9" />
      <circle cx="4" cy="4" r="2" />
    </symbol>
    <symbol id="i-youtube" viewBox="0 0 24 24">
      <path
        d="M2.5 17a24 24 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24 24 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
      <path d="m10 15 5-3-5-3z" />
    </symbol>
    <symbol id="i-instagram" viewBox="0 0 24 24">
      <rect width="20" height="20" x="2" y="2" rx="5" />
      <path d="M16 11.4A4 4 0 1 1 12.6 8 4 4 0 0 1 16 11.4zM17.5 6.5h.01" />
    </symbol>
    <symbol id="i-whatsapp" viewBox="0 0 24 24">
      <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9z" />
      <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
    </symbol>

    <!-- Illustration: family (replace with a real photo later, see About section comment) -->
    <symbol id="art-family" viewBox="0 0 400 320">
      <ellipse cx="200" cy="318" rx="190" ry="26" fill="#1660B8" opacity=".08" />
      <!-- father -->
      <path d="M52 320v-52a62 46 0 0 1 62-46h34a62 46 0 0 1 62 46v52z" fill="#1660B8" />
      <path d="M128 222l22 26 22-26z" fill="#fff" />
      <circle cx="150" cy="132" r="44" fill="#2B2B3A" />
      <circle cx="150" cy="144" r="38" fill="#E9B48F" />
      <circle cx="137" cy="146" r="3.2" fill="#2B2B3A" />
      <circle cx="163" cy="146" r="3.2" fill="#2B2B3A" />
      <path d="M138 162q12 10 24 0" stroke="#2B2B3A" stroke-width="3" stroke-linecap="round" fill="none" />
      <!-- mother -->
      <path d="M212 320v-50a58 44 0 0 1 58-44h40a58 44 0 0 1 58 44v50z" fill="#3A9A2C" />
      <rect x="240" y="112" width="92" height="120" rx="46" fill="#2B2B3A" />
      <circle cx="286" cy="150" r="36" fill="#EDBE9C" />
      <path d="M250 138q36-40 72 0-8-22-36-22t-36 22z" fill="#2B2B3A" />
      <circle cx="274" cy="152" r="3" fill="#2B2B3A" />
      <circle cx="298" cy="152" r="3" fill="#2B2B3A" />
      <path d="M275 166q11 9 22 0" stroke="#B5484F" stroke-width="3" stroke-linecap="round" fill="none" />
      <!-- child -->
      <path d="M150 320v-30a50 38 0 0 1 100 0v30z" fill="#DCEAFB" />
      <circle cx="200" cy="222" r="30" fill="#2B2B3A" />
      <circle cx="200" cy="231" r="26" fill="#F0C3A2" />
      <circle cx="191" cy="233" r="2.6" fill="#2B2B3A" />
      <circle cx="209" cy="233" r="2.6" fill="#2B2B3A" />
      <path d="M191 244q9 8 18 0" stroke="#B5484F" stroke-width="2.6" stroke-linecap="round" fill="none" />
    </symbol>

    <!-- Illustration: 24/7 doctor on phone -->
    <symbol id="art-doctor" viewBox="0 0 400 320">
      <ellipse cx="200" cy="304" rx="150" ry="14" fill="#1660B8" opacity=".08" />
      <rect x="120" y="20" width="160" height="280" rx="28" fill="#0B2545" />
      <rect x="130" y="34" width="140" height="252" rx="20" fill="#fff" />
      <rect x="130" y="34" width="140" height="92" rx="20" fill="#DCEAFB" />
      <circle cx="200" cy="84" r="30" fill="#fff" />
      <circle cx="200" cy="76" r="12" fill="#E9B48F" />
      <path d="M178 104a22 18 0 0 1 44 0z" fill="#1660B8" />
      <path d="M197 92h6v6h6v6h-6v0h-6v0h-6v-6h6z" fill="#fff" opacity="0" />
      <rect x="146" y="142" width="86" height="22" rx="11" fill="#EFF8EC" />
      <rect x="168" y="172" width="86" height="22" rx="11" fill="#1660B8" />
      <rect x="146" y="202" width="70" height="22" rx="11" fill="#EFF8EC" />
      <rect x="146" y="240" width="108" height="30" rx="15" fill="#3A9A2C" />
      <path d="M186 255l8 7 16-14" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"
        fill="none" />
      <circle cx="304" cy="76" r="38" fill="#3A9A2C" />
      <text x="304" y="84" text-anchor="middle" font-family="Poppins, Inter, sans-serif" font-weight="700"
        font-size="22" fill="#fff">24/7</text>
    </symbol>

    <!-- Illustration: hospital cashback + blood -->
    <symbol id="art-cash" viewBox="0 0 400 320">
      <ellipse cx="200" cy="306" rx="170" ry="14" fill="#1660B8" opacity=".08" />
      <rect x="60" y="80" width="170" height="220" rx="16" fill="#fff" stroke="#C5D3E6" stroke-width="3" />
      <rect x="60" y="80" width="170" height="44" rx="16" fill="#1660B8" />
      <path d="M137 92h16v10h10v14h-10v0h-16v0h-10v-14h10z" fill="#fff" opacity="0" />
      <rect x="138" y="94" width="14" height="24" rx="2" fill="#fff" />
      <rect x="133" y="99" width="24" height="14" rx="2" fill="#fff" />
      <rect x="82" y="146" width="36" height="30" rx="6" fill="#DCEAFB" />
      <rect x="132" y="146" width="36" height="30" rx="6" fill="#DCEAFB" />
      <rect x="182" y="146" width="30" height="30" rx="6" fill="#DCEAFB" />
      <rect x="82" y="192" width="36" height="30" rx="6" fill="#DCEAFB" />
      <rect x="132" y="192" width="36" height="30" rx="6" fill="#DCEAFB" />
      <rect x="182" y="192" width="30" height="30" rx="6" fill="#DCEAFB" />
      <rect x="132" y="244" width="40" height="56" rx="6" fill="#1660B8" opacity=".85" />
      <rect x="196" y="150" width="150" height="92" rx="14" fill="#3A9A2C" transform="rotate(-6 271 196)" />
      <rect x="212" y="170" width="46" height="10" rx="5" fill="#fff" opacity=".8" transform="rotate(-6 271 196)" />
      <rect x="212" y="192" width="92" height="8" rx="4" fill="#fff" opacity=".5" transform="rotate(-6 271 196)" />
      <circle cx="322" cy="150" r="30" fill="#fff" stroke="#3A9A2C" stroke-width="4" />
      <path d="M309 151l9 9 16-18" stroke="#3A9A2C" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"
        fill="none" />
      <path d="M300 250c0-14 12-20 12-34 0 14 12 20 12 34a12 12 0 0 1-24 0z" fill="#E5484D"
        transform="translate(-6 8)" />
    </symbol>

  </svg>

  <a href="#main"
    class="sr-only z-[100] rounded-lg bg-seba-navy px-4 py-2 text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip
    to content</a>

  <!-- ===================== TOP BAR (desktop) ===================== -->
  <div class="hidden bg-seba-navy text-[13px] text-white/80 lg:block">
    <div class="container-x flex h-10 items-center justify-between">
      <ul class="flex items-center gap-6">
        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $site->phone) }}" class="inline-flex items-center gap-2 transition-colors hover:text-white"><svg
              class="ico h-4 w-4 text-seba-green" aria-hidden="true">
              <use href="#i-phone" />
            </svg>{{ $site->phone }}</a></li>
        <li><a href="mailto:{{ $site->email }}"
            class="inline-flex items-center gap-2 transition-colors hover:text-white"><svg
              class="ico h-4 w-4 text-seba-green" aria-hidden="true">
              <use href="#i-mail" />
            </svg>{{ $site->email }}</a></li>
      </ul>
      <div class="flex items-center gap-5">
        <p class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-seba-green"
            aria-hidden="true"></span>24/7 healthcare support</p>
        @if ($site->facebook || $site->linkedin || $site->youtube || $site->instagram)
<ul class="flex items-center gap-1">
          @if ($site->facebook)
<li><a href="{{ $site->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"
              class="grid h-7 w-7 place-items-center rounded-full transition-colors hover:bg-white/10 hover:text-white"><svg
                class="ico h-4 w-4" aria-hidden="true">
                <use href="#i-facebook" />
              </svg></a></li>
@endif
          @if ($site->linkedin)
<li><a href="{{ $site->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"
              class="grid h-7 w-7 place-items-center rounded-full transition-colors hover:bg-white/10 hover:text-white"><svg
                class="ico h-4 w-4" aria-hidden="true">
                <use href="#i-linkedin" />
              </svg></a></li>
@endif
          @if ($site->youtube)
<li><a href="{{ $site->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"
              class="grid h-7 w-7 place-items-center rounded-full transition-colors hover:bg-white/10 hover:text-white"><svg
                class="ico h-4 w-4" aria-hidden="true">
                <use href="#i-youtube" />
              </svg></a></li>
@endif
          @if ($site->instagram)
<li><a href="{{ $site->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"
              class="grid h-7 w-7 place-items-center rounded-full transition-colors hover:bg-white/10 hover:text-white"><svg
                class="ico h-4 w-4" aria-hidden="true">
                <use href="#i-instagram" />
              </svg></a></li>
@endif
        </ul>
@endif
      </div>
    </div>
  </div>

  <!-- ===================== HEADER ===================== -->
  <header id="header"
    class="sticky top-0 z-50 border-b border-transparent bg-white/95 backdrop-blur transition-shadow duration-300">
    <div class="container-x">

      <!-- Mobile / tablet header: menu left, logo centre, login right -->
      <div class="grid h-16 grid-cols-[3rem_1fr_3rem] items-center lg:hidden">
        <button id="menu-open" type="button"
          class="-ml-2 grid h-11 w-11 place-items-center rounded-xl text-seba-navy transition hover:bg-seba-mist"
          aria-label="Open menu" aria-controls="drawer" aria-expanded="false">
          <svg class="ico h-6 w-6" aria-hidden="true">
            <use href="#i-menu" />
          </svg>
        </button>
        <a href="{{ route('home') }}" class="justify-self-center" aria-label="SEBA Life home">
          <span class="logo-crop" style="--h:58px"><img src="{{ $site->header_logo_url }}" alt="SEBA Life" width="1131"
              height="724"
              onerror="this.parentElement.hidden=true;this.parentElement.nextElementSibling.hidden=false"></span>
          <span hidden class="font-display text-xl font-semibold text-seba-blue">SEBA <span
              class="text-seba-green">Life</span></span>
        </a>

        <!-- Mobile login / account dropdown -->
        <div class="relative -mr-2 justify-self-end">
          @if ($portalUser)
            <button id="m-login-btn" type="button"
              class="grid h-11 w-11 place-items-center rounded-xl transition hover:bg-seba-mist"
              aria-label="Account options" aria-haspopup="true" aria-expanded="false" aria-controls="m-login-menu">
              <span class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-br from-seba-blue to-seba-green text-xs font-bold text-white">{{ mb_strtoupper(mb_substr($portalUser->name, 0, 1)) }}</span>
            </button>
          @else
            <button id="m-login-btn" type="button"
              class="grid h-11 w-11 place-items-center rounded-xl text-seba-blue transition hover:bg-seba-mist"
              aria-label="Login options" aria-haspopup="true" aria-expanded="false" aria-controls="m-login-menu">
              <svg class="ico h-6 w-6" aria-hidden="true">
                <use href="#i-login" />
              </svg>
            </button>
          @endif

          <div id="m-login-menu" hidden
            class="absolute right-2 top-full z-10 mt-2 w-64 rounded-2xl border border-seba-line bg-white p-2 shadow-xl shadow-seba-navy/10">
            <ul>
              @if ($portalUser)
                <li><a href="{{ $portalLink }}" class="dd-link">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                        class="ico h-5 w-5" aria-hidden="true">
                        <use href="#i-users" />
                      </svg></span>
                    <span><span class="block text-sm font-semibold text-seba-navy">{{ $portalArea === 'employee' ? 'Employee Panel' : 'My Account' }}</span><span
                        class="block text-xs text-seba-ink/70">{{ $portalUser->name }}</span></span>
                  </a></li>
                <li><button type="button" class="dd-link w-full text-left" onclick="sebaLogout('{{ $portalArea }}')">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-red-50 text-red-600"><svg
                        class="ico h-5 w-5" aria-hidden="true">
                        <use href="#i-login" />
                      </svg></span>
                    <span class="block text-sm font-semibold text-seba-navy">Logout</span>
                  </button></li>
              @else
                <li><a href="/customer/login" class="dd-link">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                        class="ico h-5 w-5" aria-hidden="true">
                        <use href="#i-login" />
                      </svg></span>
                    <span><span class="block text-sm font-semibold text-seba-navy">Member Login</span><span
                        class="block text-xs text-seba-ink/70">Access your membership</span></span>
                  </a></li>
                <li><a href="{{ route('employee.register') }}" class="dd-link">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                        class="ico h-5 w-5" aria-hidden="true">
                        <use href="#i-briefcase" />
                      </svg></span>
                    <span><span class="block text-sm font-semibold text-seba-navy">Employee Registration</span><span
                        class="block text-xs text-seba-ink/70">Register as staff</span></span>
                  </a></li>
              @endif
            </ul>
          </div>
        </div>
      </div>

      <!-- Desktop header: logo | centred menu | actions -->
      <div class="hidden h-20 grid-cols-[1fr_auto_1fr] items-center gap-4 lg:grid">
        <a href="{{ route('home') }}" class="justify-self-start" aria-label="SEBA Life home">
          <span class="logo-crop" style="--h:72px"><img src="{{ $site->header_logo_url }}" alt="SEBA Life" width="1131"
              height="724"
              onerror="this.parentElement.hidden=true;this.parentElement.nextElementSibling.hidden=false"></span>
          <span hidden class="font-display text-2xl font-semibold text-seba-blue">SEBA <span
              class="text-seba-green">Life</span></span>
        </a>

        <nav aria-label="Primary">
          <ul class="flex items-center gap-0.5 xl:gap-1">
            <li><a href="{{ route('home') }}" class="nav-link" data-spy="home">Home</a></li>

            <li class="dd relative">
              <button type="button" class="dd-btn nav-link" data-spy="who-we-are mission" aria-haspopup="true"
                aria-expanded="false" aria-controls="dd-about">
                About Us <svg class="ico dd-chev h-4 w-4" aria-hidden="true">
                  <use href="#i-chev" />
                </svg>
              </button>
              <div id="dd-about" class="dd-panel absolute left-1/2 top-full -ml-36 w-72 pt-3">
                <ul class="rounded-2xl border border-seba-line bg-white p-2 shadow-xl shadow-seba-navy/10">
                  <li><a href="{{ route('about') }}" class="dd-link">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-users" />
                        </svg></span>
                      <span><span class="block text-sm font-semibold text-seba-navy">Who We Are</span><span
                          class="block text-xs text-seba-ink/70">Our story and purpose</span></span>
                    </a></li>
                  <li><a href="{{ route('mission') }}" class="dd-link">
                      <span
                        class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mint text-seba-greenDark"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-target" />
                        </svg></span>
                      <span><span class="block text-sm font-semibold text-seba-navy">Our Mission &amp;
                          Vision</span><span class="block text-xs text-seba-ink/70">Where we are headed</span></span>
                    </a></li>
                </ul>
              </div>
            </li>

            <li class="dd relative">
              <button type="button" class="dd-btn nav-link" data-spy="services" aria-haspopup="true"
                aria-expanded="false" aria-controls="dd-services">
                Services <svg class="ico dd-chev h-4 w-4" aria-hidden="true">
                  <use href="#i-chev" />
                </svg>
              </button>
              <div id="dd-services" class="dd-panel absolute left-1/2 top-full -ml-40 w-80 pt-3">
                <ul class="rounded-2xl border border-seba-line bg-white p-2 shadow-xl shadow-seba-navy/10">
                  @foreach ($navServices as $navService)
                  <li>
                    <a href="{{ route('service', $navService->slug) }}" class="dd-link">
                      <span class="block text-sm font-semibold text-seba-navy">{{ $navService->title }}</span>
                    </a>
                  </li>
                  @endforeach
                </ul>
              </div>
            </li>

            <li><a href="{{ route('membership') }}" class="nav-link" data-spy="membership">Membership Plans</a></li>
            <li><a href="{{ route('faq') }}" class="nav-link" data-spy="faq">FAQ</a></li>
            <li><a href="{{ route('contact') }}" class="nav-link" data-spy="contact">Contact Us</a></li>
          </ul>
        </nav>

        <div class="flex items-center gap-2 justify-self-end">
          @if ($portalUser)
            <div class="dd relative">
              <button type="button" class="dd-btn flex items-center gap-2.5 rounded-full py-1.5 pl-1.5 pr-3 transition hover:bg-seba-mist" aria-haspopup="true"
                aria-expanded="false" aria-controls="dd-account">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-seba-blue to-seba-green text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($portalUser->name, 0, 1)) }}</span>
                <span class="text-sm font-semibold text-seba-navy">{{ $portalUser->name }}</span>
                <svg class="ico dd-chev h-4 w-4 text-seba-ink/60" aria-hidden="true">
                  <use href="#i-chev" />
                </svg>
              </button>
              <div id="dd-account" class="dd-panel absolute right-0 top-full w-64 pt-3">
                <ul class="rounded-2xl border border-seba-line bg-white p-2 shadow-xl shadow-seba-navy/10">
                  <li><a href="{{ $portalLink }}" class="dd-link">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-users" />
                        </svg></span>
                      <span><span class="block text-sm font-semibold text-seba-navy">{{ $portalArea === 'employee' ? 'Employee Panel' : 'My Account' }}</span><span
                          class="block text-xs text-seba-ink/70">{{ $portalArea === 'employee' ? $portalUser->employee_code : $portalUser->card_number }}</span></span>
                    </a></li>
                  <li><button type="button" class="dd-link w-full text-left" onclick="sebaLogout('{{ $portalArea }}')">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-red-50 text-red-600"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-login" />
                        </svg></span>
                      <span class="block text-sm font-semibold text-seba-navy">Logout</span>
                    </button></li>
                </ul>
              </div>
            </div>
          @else
            <div class="dd relative">
              <button type="button" class="dd-btn btn-ghost !rounded-full !px-4 !py-2.5" aria-haspopup="true"
                aria-expanded="false" aria-controls="dd-login">
                <svg class="ico h-4 w-4 text-seba-blue" aria-hidden="true">
                  <use href="#i-login" />
                </svg>Login <svg class="ico dd-chev h-4 w-4" aria-hidden="true">
                  <use href="#i-chev" />
                </svg>
              </button>
              <div id="dd-login" class="dd-panel absolute right-0 top-full w-72 pt-3">
                <ul class="rounded-2xl border border-seba-line bg-white p-2 shadow-xl shadow-seba-navy/10">
                  <li><a href="/customer/login" class="dd-link">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-login" />
                        </svg></span>
                      <span><span class="block text-sm font-semibold text-seba-navy">Member Login</span><span
                          class="block text-xs text-seba-ink/70">Access your membership</span></span>
                    </a></li>
                  <li><a href="{{ route('employee.register') }}" class="dd-link">
                      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-mist text-seba-blue"><svg
                          class="ico h-5 w-5" aria-hidden="true">
                          <use href="#i-briefcase" />
                        </svg></span>
                      <span><span class="block text-sm font-semibold text-seba-navy">Employee Registration</span><span
                          class="block text-xs text-seba-ink/70">Register as staff</span></span>
                    </a></li>
                </ul>
              </div>
            </div>
            <a href="{{ route("register") }}" class="btn-primary hidden !rounded-full !py-2.5 xl:inline-flex">Become a Member</a>
          @endif
        </div>
      </div>
    </div>
  </header>

  <!-- ===================== MOBILE DRAWER ===================== -->
  <div class="lg:hidden">
    <div id="overlay" class="fixed inset-0 z-[60] bg-seba-navy/50 backdrop-blur-[2px]" aria-hidden="true"></div>

    <aside id="drawer" class="fixed inset-y-0 left-0 z-[70] flex w-[86%] max-w-sm flex-col bg-white shadow-2xl"
      aria-label="Mobile navigation" aria-hidden="true">
      <div class="flex h-16 shrink-0 items-center justify-between border-b border-seba-line px-4">
        <a href="{{ route('home') }}" aria-label="SEBA Life home" data-close-drawer>
          <span class="logo-crop" style="--h:56px"><img src="{{ $site->header_logo_url }}" alt="SEBA Life" width="1131"
              height="724"
              onerror="this.parentElement.hidden=true;this.parentElement.nextElementSibling.hidden=false"></span>
          <span hidden class="font-display text-xl font-semibold text-seba-blue">SEBA <span
              class="text-seba-green">Life</span></span>
        </a>
        <button id="menu-close" type="button"
          class="grid h-11 w-11 place-items-center rounded-xl text-seba-navy transition hover:bg-seba-mist"
          aria-label="Close menu">
          <svg class="ico h-6 w-6" aria-hidden="true">
            <use href="#i-x" />
          </svg>
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4" aria-label="Mobile">
        <ul class="space-y-1">
          <li><a href="{{ route('home') }}" class="m-link" data-close-drawer>Home</a></li>

          <li class="acc">
            <button type="button" class="acc-btn m-link flex w-full items-center justify-between" aria-expanded="false"
              aria-controls="m-about">
              About Us <svg class="ico acc-chev h-5 w-5 text-seba-ink/60" aria-hidden="true">
                <use href="#i-chev" />
              </svg>
            </button>
            <div id="m-about" class="acc-panel">
              <div>
                <ul class="ml-4 mt-1 space-y-0.5 border-l-2 border-seba-line pl-3">
                  <li><a href="{{ route('about') }}" class="m-link !py-2.5 !text-sm !font-normal" data-close-drawer>Who We
                      Are</a></li>
                  <li><a href="{{ route('mission') }}" class="m-link !py-2.5 !text-sm !font-normal" data-close-drawer>Our
                      Mission
                      &amp; Vision</a></li>
                </ul>
              </div>
            </div>
          </li>

          <li class="acc">
            <button type="button" class="acc-btn m-link flex w-full items-center justify-between" aria-expanded="false"
              aria-controls="m-services">
              Services <svg class="ico acc-chev h-5 w-5 text-seba-ink/60" aria-hidden="true">
                <use href="#i-chev" />
              </svg>
            </button>
            <div id="m-services" class="acc-panel">
              <div>
                <ul class="ml-4 mt-1 space-y-0.5 border-l-2 border-seba-line pl-3">
                  @foreach ($navServices as $navService)
                  <li><a href="{{ route('service', $navService->slug) }}" class="m-link !py-2.5 !text-sm !font-normal" data-close-drawer>{{ $navService->title }}</a></li>
                  @endforeach
                </ul>
              </div>
            </div>
          </li>

          <li><a href="{{ route('membership') }}" class="m-link" data-close-drawer>Membership Plans</a></li>
          <li><a href="{{ route('faq') }}" class="m-link" data-close-drawer>FAQ</a></li>
          <li><a href="{{ route('contact') }}" class="m-link" data-close-drawer>Contact Us</a></li>
        </ul>
      </nav>

      <div class="shrink-0 border-t border-seba-line bg-seba-mist px-4 py-4">

        <!-- Login buttons / account -->
        @if ($portalUser)
          <div class="mb-4 flex items-center gap-3 rounded-xl bg-white px-4 py-3 shadow-sm ring-1 ring-seba-line">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-seba-blue to-seba-green text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($portalUser->name, 0, 1)) }}</span>
            <div class="min-w-0 flex-1">
              <a href="{{ $portalLink }}" data-close-drawer class="block truncate text-sm font-semibold text-seba-navy">{{ $portalUser->name }}</a>
              <span class="block text-xs text-seba-ink/70">{{ $portalArea === 'employee' ? 'Employee Panel' : 'My Account' }}</span>
            </div>
            <button type="button" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50" onclick="sebaLogout('{{ $portalArea }}')">Logout</button>
          </div>
        @else
          <div class="mb-4 space-y-2.5">
            <a href="/customer/login" data-close-drawer
              class="flex items-center justify-center gap-2.5 rounded-xl bg-seba-blue px-5 py-3 text-sm font-semibold text-white shadow-sm transition duration-300 hover:bg-seba-blueDark focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/30">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
              </svg>
              Member Login
            </a>

            <a href="/employee/login" data-close-drawer
              class="flex items-center justify-center gap-2.5 rounded-xl border-2 border-seba-blue bg-white px-5 py-2.5 text-sm font-semibold text-seba-blue shadow-sm transition duration-300 hover:bg-seba-blue hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/30">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
              </svg>
              Employee Login
            </a>
          </div>
        @endif

        <a href="tel:{{ preg_replace('/[^\d+]/', '', $site->phone) }}" class="flex items-center gap-3 text-sm font-medium text-seba-navy">
          <span class="grid h-9 w-9 place-items-center rounded-lg bg-white text-seba-blue shadow-sm"><svg
              class="ico h-5 w-5" aria-hidden="true">
              <use href="#i-phone" />
            </svg></span>
          {{ $site->phone }}
        </a>
      </div>
    </aside>
  </div>

  <main id="main">
@yield('content')
  </main>

  <!-- ===================== FOOTER ===================== -->
  <footer class="bg-seba-navy pb-24 pt-10 text-white sm:pb-6">
    <div class="container-x">
      <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-10">

        <!-- Column 1: Brand -->
        <div>
          <a href="{{ route('home') }}"
            class="inline-block rounded-xl bg-white px-4 py-2 shadow-lg shadow-black/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-black/30 motion-reduce:transition-none motion-reduce:hover:translate-y-0"
            aria-label="SEBA Life home">
            <span class="logo-crop [--h:64px] sm:[--h:72px]" style="--h:72px"><img src="{{ $site->footer_logo_url }}"
                alt="SEBA Life" width="1131" height="724" loading="lazy"
                onerror="this.parentElement.hidden=true;this.parentElement.nextElementSibling.hidden=false"></span>
            <span hidden class="font-display text-2xl font-semibold text-seba-blue">SEBA <span
                class="text-seba-green">Life</span></span>
          </a>
          <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/70">{{ $site->footer_description }}</p>

          @if ($site->facebook || $site->linkedin || $site->youtube || $site->instagram)
<ul class="mt-4 flex items-center gap-2.5">
            @if ($site->facebook)
<li>
              <a href="{{ $site->facebook }}" target="_blank" rel="noopener" aria-label="SEBA Life on Facebook"
                class="grid h-9 w-9 place-items-center rounded-full border border-white/20 text-white/80 transition duration-300 hover:-translate-y-1 hover:scale-110 hover:border-seba-green hover:bg-seba-green hover:text-white hover:shadow-lg hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:hover:transform-none">
                <svg class="ico h-4 w-4" aria-hidden="true">
                  <use href="#i-facebook" />
                </svg>
              </a>
            </li>
@endif
            @if ($site->youtube)
<li>
              <a href="{{ $site->youtube }}" target="_blank" rel="noopener" aria-label="SEBA Life on YouTube"
                class="grid h-9 w-9 place-items-center rounded-full border border-white/20 text-white/80 transition duration-300 hover:-translate-y-1 hover:scale-110 hover:border-seba-green hover:bg-seba-green hover:text-white hover:shadow-lg hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:hover:transform-none">
                <svg class="ico h-4 w-4" aria-hidden="true">
                  <use href="#i-youtube" />
                </svg>
              </a>
            </li>
@endif
            @if ($site->instagram)
<li>
              <a href="{{ $site->instagram }}" target="_blank" rel="noopener" aria-label="SEBA Life on Instagram"
                class="grid h-9 w-9 place-items-center rounded-full border border-white/20 text-white/80 transition duration-300 hover:-translate-y-1 hover:scale-110 hover:border-seba-green hover:bg-seba-green hover:text-white hover:shadow-lg hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:hover:transform-none">
                <svg class="ico h-4 w-4" aria-hidden="true">
                  <use href="#i-instagram" />
                </svg>
              </a>
            </li>
@endif
            @if ($site->linkedin)
<li>
              <a href="{{ $site->linkedin }}" target="_blank" rel="noopener" aria-label="SEBA Life on LinkedIn"
                class="grid h-9 w-9 place-items-center rounded-full border border-white/20 text-white/80 transition duration-300 hover:-translate-y-1 hover:scale-110 hover:border-seba-green hover:bg-seba-green hover:text-white hover:shadow-lg hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:hover:transform-none">
                <svg class="ico h-4 w-4" aria-hidden="true">
                  <use href="#i-linkedin" />
                </svg>
              </a>
            </li>
@endif
          </ul>
@endif
        </div>

        <!-- Column 2: Contact Us -->
        <div class="group/col">
          <h2 class="flex items-center gap-3 font-display text-lg font-semibold">
            <span
              class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 text-seba-green transition duration-300 group-hover/col:bg-seba-green group-hover/col:text-white motion-reduce:transition-none">
              <svg class="ico h-5 w-5" aria-hidden="true">
                <use href="#i-phone" />
              </svg>
            </span>
            Contact Us
          </h2>
          <span class="mt-2 block h-0.5 w-10 rounded-full bg-seba-green" aria-hidden="true"></span>

          <ul class="mt-4 space-y-3 text-sm text-white/80">
            <li>
              <a href="tel:{{ preg_replace('/[^\d+]/', '', $site->phone) }}" class="group flex items-center gap-3 transition-colors hover:text-white">
                <span
                  class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-green/20 text-seba-green transition duration-300 group-hover:scale-110 group-hover:bg-seba-green group-hover:text-white group-hover:shadow-lg group-hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:group-hover:transform-none">
                  <svg class="ico h-4 w-4" aria-hidden="true">
                    <use href="#i-phone" />
                  </svg>
                </span>
                <span>{{ $site->phone }}</span>
              </a>
            </li>
            <li>
              <a href="mailto:{{ $site->email }}"
                class="group flex items-center gap-3 transition-colors hover:text-white">
                <span
                  class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-green/20 text-seba-green transition duration-300 group-hover:scale-110 group-hover:bg-seba-green group-hover:text-white group-hover:shadow-lg group-hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:group-hover:transform-none">
                  <svg class="ico h-4 w-4" aria-hidden="true">
                    <use href="#i-mail" />
                  </svg>
                </span>
                <span class="break-all">{{ $site->email }}</span>
              </a>
            </li>
            <li>
              <div class="group flex cursor-default items-center gap-3 transition-colors hover:text-white">
                <span
                  class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-seba-green/20 text-seba-green transition duration-300 group-hover:scale-110 group-hover:bg-seba-green group-hover:text-white group-hover:shadow-lg group-hover:shadow-seba-green/30 motion-reduce:transition-none motion-reduce:group-hover:transform-none">
                  <svg class="ico h-4 w-4" aria-hidden="true">
                    <use href="#i-pin" />
                  </svg>
                </span>
                <span class="leading-snug">{{ $site->address }}</span>
              </div>
            </li>
          </ul>
        </div>

        <!-- Column 3: Quick Navigation -->
        <nav aria-label="Quick navigation" class="group/col">
          <h2 class="flex items-center gap-3 font-display text-lg font-semibold">
            <span
              class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 text-seba-green transition duration-300 group-hover/col:bg-seba-green group-hover/col:text-white motion-reduce:transition-none">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" />
              </svg>
            </span>
            Quick Navigation
          </h2>
          <span class="mt-2 block h-0.5 w-10 rounded-full bg-seba-green" aria-hidden="true"></span>

          <ul class="mt-4 space-y-2 text-sm text-white/80">
            <li>
              <a href="{{ route('home') }}"
                class="group inline-flex items-center gap-2 transition duration-300 hover:translate-x-1 hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                <svg class="h-3.5 w-3.5 text-white/50 transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="m9 6 6 6-6 6" />
                </svg>
                Home
              </a>
            </li>
            <li>
              <a href="{{ route('membership') }}"
                class="group inline-flex items-center gap-2 transition duration-300 hover:translate-x-1 hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                <svg class="h-3.5 w-3.5 text-white/50 transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="m9 6 6 6-6 6" />
                </svg>
                Membership Plans
              </a>
            </li>
            <li>
              <a href="{{ route('services') }}"
                class="group inline-flex items-center gap-2 transition duration-300 hover:translate-x-1 hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                <svg class="h-3.5 w-3.5 text-white/50 transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="m9 6 6 6-6 6" />
                </svg>
                Our Services
              </a>
            </li>
            <li>
              <a href="{{ route('faq') }}"
                class="group inline-flex items-center gap-2 transition duration-300 hover:translate-x-1 hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                <svg class="h-3.5 w-3.5 text-white/50 transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="m9 6 6 6-6 6" />
                </svg>
                FAQ
              </a>
            </li>
            <li>
              <a href="{{ route('contact') }}"
                class="group inline-flex items-center gap-2 transition duration-300 hover:translate-x-1 hover:text-white motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                <svg class="h-3.5 w-3.5 text-white/50 transition-colors duration-300 group-hover:text-seba-green"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="m9 6 6 6-6 6" />
                </svg>
                Contact Us
              </a>
            </li>
          </ul>
        </nav>

        <!-- Column 4: Find Us -->
        @if ($site->map_embed_url)
        <div class="group/col">
          <h2 class="flex items-center gap-3 font-display text-lg font-semibold">
            <span
              class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 text-seba-green transition duration-300 group-hover/col:bg-seba-green group-hover/col:text-white motion-reduce:transition-none">
              <svg class="ico h-5 w-5" aria-hidden="true">
                <use href="#i-pin" />
              </svg>
            </span>
            Find Us
          </h2>
          <span class="mt-2 block h-0.5 w-10 rounded-full bg-seba-green" aria-hidden="true"></span>

          <div
            class="mt-4 overflow-hidden rounded-xl bg-white/10 ring-1 ring-white/10 transition duration-300 hover:shadow-lg hover:shadow-black/30 hover:ring-seba-green/60 motion-reduce:transition-none">
            <iframe title="SEBA Life location map" src="{{ $site->map_embed_url }}"
              class="block h-24 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen></iframe>
          </div>

          <a href="{{ $site->address ? 'https://www.google.com/maps?q='.urlencode($site->address) : $site->map_embed_url }}" target="_blank" rel="noopener"
            class="group mt-3 inline-flex items-center gap-2 text-sm font-medium text-seba-green transition-colors duration-300 hover:text-white">
            <svg
              class="h-4 w-4 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 motion-reduce:transition-none"
              viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
              <path d="m15 3 6 0 0 6" />
              <path d="M10 14 21 3" />
            </svg>
            View on Google Maps
          </a>
        </div>
        @endif
      </div>

      <!-- Bottom bar -->
      <div class="mt-8 border-t border-white/10 pt-4">
        <div class="text-center text-sm text-white/60">
          <p>{{ $site->copyright ?: '© '.date('Y').' '.$site->company_name.'. All rights reserved.' }}</p>
        </div>
      </div>
    </div>
  </footer>
  @if ($site->whatsapp)
<a href="https://wa.me/{{ preg_replace('/\D/', '', $site->whatsapp) }}?text=Hello%20{{ rawurlencode($site->company_name) }}" target="_blank" rel="noopener noreferrer"
  class="wa2-root group fixed bottom-4 right-4 z-40 flex items-center sm:bottom-6 sm:right-6"
  aria-label="Chat with SEBA Life on WhatsApp">

  <!-- label pill (desktop / tablet only) -->
  <span
    class="wa2-label pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-full bg-white px-4 py-2 text-sm font-semibold text-seba-navy opacity-0 shadow-lg shadow-black/10 ring-1 ring-black/5 transition duration-300 translate-x-2 group-hover:translate-x-0 group-hover:opacity-100 group-focus-visible:translate-x-0 group-focus-visible:opacity-100 sm:block">
    Chat with us
    <span class="ml-1 text-xs font-medium text-seba-ink/60">· Replies fast</span>
    <!-- little arrow -->
    <span class="absolute right-[-5px] top-1/2 h-2.5 w-2.5 -translate-y-1/2 rotate-45 bg-white ring-1 ring-black/5"
      style="clip-path: polygon(100% 0, 100% 100%, 0 0);" aria-hidden="true"></span>
  </span>

  <!-- button -->
  <span class="relative block h-14 w-14 sm:h-16 sm:w-16">
    <!-- pulse rings -->
    <span class="wa2-ring absolute inset-0 rounded-full bg-[#25D366]" aria-hidden="true"></span>
    <span class="wa2-ring wa2-ring2 absolute inset-0 rounded-full bg-[#25D366]" aria-hidden="true"></span>

    <!-- main circle (white border removed) -->
    <span
      class="relative grid h-full w-full place-items-center rounded-full bg-gradient-to-br from-[#4ADE80] via-[#25D366] to-[#128C7E] text-white shadow-[0_12px_28px_-8px_rgba(18,140,126,.8)] transition duration-300 ease-out group-hover:-translate-y-1 group-hover:scale-110 group-hover:shadow-[0_18px_34px_-8px_rgba(18,140,126,.9)] group-active:scale-95 group-focus-visible:ring-4 group-focus-visible:ring-[#25D366]/50">
      <svg class="wa2-icon h-7 w-7 transition-transform duration-300 group-hover:rotate-[12deg] sm:h-8 sm:w-8"
        viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path
          d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
      </svg>
    </span>

    <!-- online dot -->
    <span
      class="wa2-dot absolute right-0 top-0 h-3.5 w-3.5 rounded-full bg-[#34D399] ring-2 ring-white sm:h-4 sm:w-4"
      aria-hidden="true"></span>
  </span>
</a>
@endif
  <script src="{{ asset('site/assets') }}/js/main.js"></script>
  <script>
    // Logs the signed-in customer/employee out of their portal session, then returns to the homepage.
    function sebaLogout(area) {
      var token = document.querySelector('meta[name="csrf-token"]').content;
      fetch('/' + area + '/api/logout', {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
      }).finally(function () { window.location.href = '/'; });
    }
  </script>

  @stack('scripts')

</body>

</html>