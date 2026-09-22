@extends('site.layout')

@section('title', 'Contact Us – '.$site->company_name)

@section('content')

        <!-- ================= ICON SPRITE (paste once, anywhere in <body>) ================= -->
        <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
            <defs>
                <symbol id="c-pin" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                        <circle cx="12" cy="10" r="3" />
                    </g>
                </symbol>
                <symbol id="c-phone" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </g>
                </symbol>
                <symbol id="c-mail" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </g>
                </symbol>
                <symbol id="c-clock" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 6v6l4 2" />
                    </g>
                </symbol>
                <symbol id="c-send" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m22 2-7 20-4-9-9-4Z" />
                        <path d="M22 2 11 13" />
                    </g>
                </symbol>
                <symbol id="c-reset" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </g>
                </symbol>
                <symbol id="c-chevron" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6" />
                    </g>
                </symbol>
            </defs>
        </svg>


        <!-- ================= CONTACT SECTION ================= -->
        <section class="relative overflow-hidden bg-white">
            <div class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">

                <!-- ================= HEADING ================= -->
                <div class="mx-auto mb-8 max-w-2xl text-center sm:mb-12">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-seba-green/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-seba-greenDark ring-1 ring-seba-green/20">
                        <span class="h-1.5 w-1.5 rounded-full bg-seba-green"></span> Get In Touch
                    </span>

                    <h2
                        class="mt-4 font-display text-3xl font-bold leading-tight tracking-tight text-seba-navy sm:text-4xl">
                        Contact <span class="text-seba-green">Us</span>
                    </h2>

                    <span class="mt-3 flex items-center justify-center gap-1.5" aria-hidden="true">
                        <span class="h-1 w-12 rounded-full bg-seba-green"></span>
                        <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
                        <span class="h-1 w-1.5 rounded-full bg-seba-blue/40"></span>
                    </span>

                    <p class="mt-4 text-[13.5px] leading-[1.75] text-seba-ink sm:text-[15px]">
                        Get in touch with us for tour packages, custom trip planning, and expert travel assistance.
                    </p>
                </div>

                <!-- ================= INFO + FORM ================= -->
                <div class="grid gap-6 sm:gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-stretch">

                    <!-- ---------- LEFT: INFO CARDS ---------- -->
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1 lg:grid-rows-4">

                        <!-- Office Address -->
                        <div
                            class="flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-seba-line shadow-[0_8px_20px_-14px_rgba(11,37,69,.3)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_16px_30px_-16px_rgba(22,96,184,.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-5">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-seba-blue text-white ring-4 ring-seba-blue/10 shadow-md">
                                <svg class="h-5 w-5" aria-hidden="true">
                                    <use href="#c-pin" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-sm font-bold text-seba-navy sm:text-[15px]">Office Address
                                </h3>
                                <p class="mt-1 text-[13px] leading-relaxed text-seba-ink sm:text-sm">{{ $site->address }}</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div
                            class="flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-seba-line shadow-[0_8px_20px_-14px_rgba(11,37,69,.3)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_16px_30px_-16px_rgba(58,154,44,.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-5">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-seba-green text-white ring-4 ring-seba-green/10 shadow-md">
                                <svg class="h-5 w-5" aria-hidden="true">
                                    <use href="#c-phone" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-sm font-bold text-seba-navy sm:text-[15px]">Phone Number
                                </h3>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $site->phone) }}"
 class="mt-1 block text-[13px] text-seba-ink transition-colors hover:text-seba-blue sm:text-sm">{{ $site->phone }}</a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div
                            class="flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-seba-line shadow-[0_8px_20px_-14px_rgba(11,37,69,.3)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_16px_30px_-16px_rgba(229,37,42,.35)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-5">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-seba-red text-white ring-4 ring-seba-red/10 shadow-md">
                                <svg class="h-5 w-5" aria-hidden="true">
                                    <use href="#c-mail" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-sm font-bold text-seba-navy sm:text-[15px]">Email Address
                                </h3>
                                <a href="mailto:{{ $site->email }}"
 class="mt-1 block break-all text-[13px] text-seba-ink transition-colors hover:text-seba-blue sm:text-sm">{{ $site->email }}</a>
                            </div>
                        </div>

                        <!-- Office Hours -->
                        @if ($site->office_days || $site->office_hours)
                        <div
                            class="flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-seba-line shadow-[0_8px_20px_-14px_rgba(11,37,69,.3)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_16px_30px_-16px_rgba(107,63,176,.4)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-5">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#6B3FB0] text-white ring-4 ring-[#6B3FB0]/10 shadow-md">
                                <svg class="h-5 w-5" aria-hidden="true">
                                    <use href="#c-clock" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-sm font-bold text-seba-navy sm:text-[15px]">Office Hours
                                </h3>
                                <p class="mt-1 text-[13px] leading-relaxed text-seba-ink sm:text-sm">
                                    {{ collect([$site->office_days, $site->office_hours])->filter()->implode(': ') }}
                                </p>
                            </div>
                        </div>
                        @endif

                    </div>

                    <!-- ---------- RIGHT: CONTACT FORM ---------- -->
                    <div
                        class="rounded-3xl bg-white p-5 ring-1 ring-seba-line shadow-[0_24px_60px_-36px_rgba(11,37,69,.45)] sm:p-8">

                        <h3 class="font-display text-xl font-bold tracking-tight text-seba-navy sm:text-2xl">
                            Send Us a <span class="text-seba-green">Message</span>
                        </h3>
                        <p class="mt-2 text-[13px] leading-relaxed text-seba-ink sm:text-sm">
                            Send us your questions or messages. We will get back to you shortly.
                        </p>

                        @if (session('sent'))
<div class="mt-6 rounded-xl bg-seba-mint px-4 py-3 text-sm font-semibold text-seba-greenDark">Thank you! Your message has been sent. We will contact you soon.</div>
@endif
@if ($errors->any())
<div class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
@endif
<form action="{{ route('contact.store') }}" method="POST" class="mt-6">
                            @csrf

                            <div class="grid gap-4 sm:gap-5 md:grid-cols-2">

                                <!-- Full Name -->
                                <div>
                                    <label for="contact-name"
                                        class="mb-1.5 block text-xs font-semibold text-seba-navy sm:text-[13px]">
                                        Full Name <span class="text-seba-red">*</span>
                                    </label>
                                    <input type="text" id="contact-name" name="name" required autocomplete="name"
                                        placeholder="Enter your full name"
                                        class="block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 transition duration-200 focus:outline-none focus:ring-2 focus:ring-seba-blue" />
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label for="contact-phone"
                                        class="mb-1.5 block text-xs font-semibold text-seba-navy sm:text-[13px]">
                                        Phone Number <span class="text-seba-red">*</span>
                                    </label>
                                    <input type="tel" id="contact-phone" name="phone" required autocomplete="tel"
                                        placeholder="+880 1XXX XXXXXX"
                                        class="block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 transition duration-200 focus:outline-none focus:ring-2 focus:ring-seba-blue" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="contact-email"
                                        class="mb-1.5 block text-xs font-semibold text-seba-navy sm:text-[13px]">
                                        Email Address <span class="text-seba-red">*</span>
                                    </label>
                                    <input type="email" id="contact-email" name="email" required autocomplete="email"
                                        placeholder="example@email.com"
                                        class="block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 transition duration-200 focus:outline-none focus:ring-2 focus:ring-seba-blue" />
                                </div>

                                <!-- Subject -->
                                <div>
                                    <label for="contact-subject"
                                        class="mb-1.5 block text-xs font-semibold text-seba-navy sm:text-[13px]">
                                        Subject <span class="text-seba-red">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="contact-subject" name="subject" required
                                            class="block w-full appearance-none rounded-xl border-0 bg-white py-3 pl-4 pr-10 text-sm text-seba-navy ring-1 ring-seba-line transition duration-200 focus:outline-none focus:ring-2 focus:ring-seba-blue">
<option value="">Select a Subject</option>
<option value="Membership Inquiry">Membership Inquiry</option>
<option value="24/7 Doctor Consultation">24/7 Doctor Consultation</option>
<option value="Blood Assistance">Blood Assistance</option>
<option value="Hospital Cashback">Hospital Cashback</option>
<option value="Health Point Benefits">Health Point Benefits</option>
<option value="Complaint / Feedback">Complaint / Feedback</option>
<option value="Other">Other</option>
</select>
                                        <span
                                            class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-seba-blue">
                                            <svg class="h-4 w-4" aria-hidden="true">
                                                <use href="#c-chevron" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="md:col-span-2">
                                    <label for="contact-message"
                                        class="mb-1.5 block text-xs font-semibold text-seba-navy sm:text-[13px]">
                                        Your Message <span class="text-seba-red">*</span>
                                    </label>
                                    <textarea id="contact-message" name="message" required rows="5"
                                        placeholder="Write your message here..."
                                        class="block w-full resize-y rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 transition duration-200 focus:outline-none focus:ring-2 focus:ring-seba-blue"></textarea>
                                </div>

                                <!-- Buttons -->
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center md:col-span-2">
                                    <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-seba-blue px-7 py-3.5 text-sm font-semibold text-white shadow-[0_14px_28px_-12px_rgba(22,96,184,.75)] transition duration-300 hover:-translate-y-0.5 hover:bg-seba-blueDark focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/30 motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:w-auto">
                                        <svg class="h-4 w-4" aria-hidden="true">
                                            <use href="#c-send" />
                                        </svg>
                                        Send Message
                                    </button>

                                    <button type="reset"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-7 py-3.5 text-sm font-semibold text-seba-navy ring-1 ring-seba-line transition duration-300 hover:bg-seba-mist focus:outline-none focus-visible:ring-4 focus-visible:ring-seba-blue/20 sm:w-auto">
                                        <svg class="h-4 w-4" aria-hidden="true">
                                            <use href="#c-reset" />
                                        </svg>
                                        Reset
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <!-- ================= MAP ================= -->
                @if ($site->map_embed_url)
                <div
                    class="mt-6 overflow-hidden rounded-3xl bg-white ring-1 ring-seba-line shadow-[0_24px_60px_-36px_rgba(11,37,69,.45)] sm:mt-8">
                    <iframe
                        src="{{ $site->map_embed_url }}"
                        title="Our office location on Google Maps"
                        class="block h-[300px] w-full border-0 sm:h-[380px] lg:h-[420px]" allowfullscreen loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                @endif

            </div>
        </section>



    @endsection
