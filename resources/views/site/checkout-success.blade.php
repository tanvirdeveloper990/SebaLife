@extends('site.layout')

@section('title', 'পেমেন্ট সফল হয়েছে – '.$site->company_name)

@section('content')
<section class="bg-gradient-to-b from-white via-seba-mist/60 to-seba-mist py-16 sm:py-24">
  <div class="mx-auto max-w-lg px-4 text-center">
    <div class="rounded-3xl bg-white p-8 shadow-[0_24px_60px_-38px_rgba(11,37,69,.45)] ring-1 ring-seba-line sm:p-10">
      <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-seba-mint">
        <svg class="h-10 w-10 text-seba-green" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
        </svg>
      </span>

      <h1 class="mt-6 font-display text-2xl font-bold text-seba-navy sm:text-3xl">পেমেন্ট সফল হয়েছে!</h1>

      @if ($order)
        <p class="mt-3 text-sm leading-relaxed text-seba-ink">
          অভিনন্দন! আপনি সফলভাবে <strong class="text-seba-navy">{{ $order->package?->name }}</strong>
          ({{ ucfirst($order->membership_type) }} — {{ $order->duration_label }}) প্যাকেজটি কিনেছেন।
          আপনার হেলথ পয়েন্ট প্রতি মাসে নিয়মিত আপনার অ্যাকাউন্টে যোগ হতে থাকবে।
        </p>
      @else
        <p class="mt-3 text-sm leading-relaxed text-seba-ink">আপনার পেমেন্ট সফলভাবে সম্পন্ন হয়েছে।</p>
      @endif

      <div class="mt-8 grid gap-3 sm:grid-cols-2">
        <a href="/customer" class="btn-primary w-full !py-3.5">আমার ড্যাশবোর্ড</a>
        <a href="{{ route('home') }}" class="btn-ghost w-full !py-3.5">হোমপেজে যান</a>
      </div>
    </div>
  </div>
</section>
@endsection
