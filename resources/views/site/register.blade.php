@extends('site.layout')

@section('title', 'Become a Member – '.$site->company_name)

@section('content')
<section class="bg-gradient-to-b from-white via-seba-mist/60 to-seba-mist py-12 sm:py-16">
  <div class="mx-auto max-w-4xl px-4">
    <div class="rounded-3xl bg-white p-6 shadow-[0_24px_60px_-38px_rgba(11,37,69,.45)] ring-1 ring-seba-line sm:p-9">
      <h1 class="font-display text-2xl font-bold text-seba-navy sm:text-3xl">Become a <span class="text-seba-green">Member</span></h1>
      <span class="mt-3 flex items-center gap-1.5" aria-hidden="true">
        <span class="h-1 w-12 rounded-full bg-seba-green"></span>
        <span class="h-1 w-3 rounded-full bg-seba-blue"></span>
      </span>
      <p class="mt-4 text-sm text-seba-ink">Create your account and get your {{ $site->company_name }} ID card instantly.</p>

      @if ($errors->any())
        <div class="mt-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
      @endif

      <form action="{{ url('/register') }}" method="POST" class="mt-6 space-y-5" id="register-form">
        @csrf
        @php($field = 'block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-seba-blue')
        @php($label = 'mb-1.5 block text-sm font-semibold text-seba-navy')
        @php($radioWrap = 'flex items-center gap-2 text-sm font-medium text-seba-navy')

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="r-first" class="{{ $label }}">First name <span class="text-red-500">*</span></label>
            <input id="r-first" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name" placeholder="First name" class="{{ $field }}">
          </div>
          <div>
            <label for="r-last" class="{{ $label }}">Last name</label>
            <input id="r-last" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" placeholder="Last name" class="{{ $field }}">
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="{{ $label }}">Age or Date of Birth <span class="text-red-500">*</span></p>
            <div class="flex items-center gap-5">
              <label class="{{ $radioWrap }}"><input type="radio" name="id_choice" value="age" checked class="text-seba-blue focus:ring-seba-blue"> Age</label>
              <label class="{{ $radioWrap }}"><input type="radio" name="id_choice" value="dob" class="text-seba-blue focus:ring-seba-blue"> Date of Birth</label>
            </div>
          </div>
          <div>
            <label id="age-label" for="r-age-input" class="{{ $label }}">Customer's age <span class="text-red-500">*</span></label>
            <input id="r-age-input" name="age" type="number" min="0" max="120" value="{{ old('age') }}" required placeholder="e.g. 32" class="{{ $field }}">
            <input id="r-dob-input" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" class="{{ $field }} hidden">
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="{{ $label }}">Identification Number Type</p>
            <div class="flex flex-wrap items-center gap-5">
              <label class="{{ $radioWrap }}"><input type="radio" name="id_type" value="nid" class="text-seba-blue focus:ring-seba-blue"> NID</label>
              <label class="{{ $radioWrap }}"><input type="radio" name="id_type" value="passport" class="text-seba-blue focus:ring-seba-blue"> Passport</label>
              <label class="{{ $radioWrap }}"><input type="radio" name="id_type" value="driving_license" class="text-seba-blue focus:ring-seba-blue"> Driving License</label>
            </div>
          </div>
          <div>
            <label for="r-idnum" class="{{ $label }}">Identification number</label>
            <input id="r-idnum" name="id_number" value="{{ old('id_number') }}" placeholder="Number" class="{{ $field }}">
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <p class="{{ $label }}">Gender <span class="text-red-500">*</span></p>
            <div class="flex items-center gap-5">
              <label class="{{ $radioWrap }}"><input type="radio" name="gender" value="male" required checked class="text-seba-blue focus:ring-seba-blue"> Male</label>
              <label class="{{ $radioWrap }}"><input type="radio" name="gender" value="female" class="text-seba-blue focus:ring-seba-blue"> Female</label>
            </div>
          </div>
          <div>
            <label for="r-email" class="{{ $label }}">Customer Email <span class="text-red-500">*</span></label>
            <input id="r-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="example@email.com" class="{{ $field }}">
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="r-district" class="{{ $label }}">District <span class="text-red-500">*</span></label>
            <select id="r-district" name="district" required class="{{ $field }}">
              <option value="">Select District</option>
              @foreach ($districts as $d)
                <option value="{{ $d->district }}" @selected(old('district') === $d->district)>{{ $d->district }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="r-thana" class="{{ $label }}">Thana/Upazila <span class="text-red-500">*</span></label>
            <select id="r-thana" name="thana" required class="{{ $field }}">
              <option value="">Select Thana</option>
            </select>
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="r-phone" class="{{ $label }}">Phone <span class="text-red-500">*</span></label>
            <input id="r-phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="01XXXXXXXXX" class="{{ $field }}">
          </div>
          <div>
            <label for="r-ref" class="{{ $label }}">Reference ID <span class="font-normal text-seba-ink/60">(optional)</span></label>
            <input id="r-ref" name="reference" value="{{ old('reference') }}" placeholder="e.g. EMP0007" class="{{ $field }}">
          </div>
        </div>

        <div>
          <label for="r-address" class="{{ $label }}">Customer Address</label>
          <input id="r-address" name="customer_address" value="{{ old('customer_address') }}" placeholder="House, road, area" class="{{ $field }}">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="r-pass" class="{{ $label }}">Password <span class="text-red-500">*</span></label>
            <input id="r-pass" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" class="{{ $field }}">
          </div>
          <div>
            <label for="r-pass2" class="{{ $label }}">Confirm Password <span class="text-red-500">*</span></label>
            <input id="r-pass2" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password" class="{{ $field }}">
          </div>
        </div>

        <!-- ================= NOMINEES ================= -->
        <div class="rounded-2xl bg-seba-mist/60 p-4 sm:p-5">
          <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-seba-navy">Nominees <span class="font-normal text-seba-ink/60">(optional)</span></p>
            <button type="button" id="add-nominee" class="inline-flex items-center gap-1.5 rounded-full bg-seba-blue px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-seba-blueDark">+ Add Nominee</button>
          </div>
          <div id="nominee-list" class="mt-3 space-y-3"></div>
        </div>

        <button type="submit" class="btn-primary w-full !py-3.5">Create Account</button>
        <p class="text-center text-sm text-seba-ink">Already a member? <a href="/customer/login" class="font-semibold text-seba-blue hover:underline">Login</a></p>
      </form>
    </div>
  </div>
</section>

<template id="nominee-row-tpl">
  <div class="nominee-row grid gap-3 rounded-xl bg-white p-3 ring-1 ring-seba-line sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
    <div>
      <label class="mb-1 block text-xs font-semibold text-seba-navy">Nominee Name</label>
      <input name="nominees[__i__][name]" placeholder="Full name" class="block w-full rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-seba-blue">
    </div>
    <div>
      <label class="mb-1 block text-xs font-semibold text-seba-navy">Relation</label>
      <input name="nominees[__i__][relation]" placeholder="e.g. Spouse" class="block w-full rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-seba-blue">
    </div>
    <div>
      <label class="mb-1 block text-xs font-semibold text-seba-navy">Phone</label>
      <input name="nominees[__i__][phone]" placeholder="01XXXXXXXXX" class="block w-full rounded-lg border-0 bg-white px-3 py-2.5 text-sm text-seba-navy ring-1 ring-seba-line placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-seba-blue">
    </div>
    <button type="button" class="remove-nominee grid h-9 w-9 shrink-0 place-items-center rounded-lg text-seba-ink/60 hover:bg-red-50 hover:text-red-600" aria-label="Remove nominee">✕</button>
  </div>
</template>

@push('scripts')
<script>
  (function () {
    // Age vs Date of Birth toggle
    var ageInput = document.getElementById('r-age-input');
    var dobInput = document.getElementById('r-dob-input');
    var ageLabel = document.getElementById('age-label');
    document.querySelectorAll('input[name="id_choice"]').forEach(function (r) {
      r.addEventListener('change', function () {
        var isAge = this.value === 'age';
        ageInput.classList.toggle('hidden', !isAge);
        dobInput.classList.toggle('hidden', isAge);
        ageInput.required = isAge;
        dobInput.required = !isAge;
        ageLabel.setAttribute('for', isAge ? 'r-age-input' : 'r-dob-input');
        ageLabel.childNodes[0].nodeValue = isAge ? "Customer's age " : 'Date of Birth ';
      });
    });

    // District -> Thana/Upazila
    var districtSel = document.getElementById('r-district');
    var thanaSel = document.getElementById('r-thana');
    var oldThana = '{{ old('thana') }}';
    fetch('/data/bd-locations.json').then(function (r) { return r.json(); }).then(function (list) {
      var byDistrict = {};
      list.forEach(function (d) { byDistrict[d.district] = d.upazilas; });
      function fillThana() {
        var upazilas = byDistrict[districtSel.value] || [];
        thanaSel.innerHTML = '<option value="">Select Thana</option>' + upazilas.map(function (u) {
          return '<option value="' + u + '"' + (u === oldThana ? ' selected' : '') + '>' + u + '</option>';
        }).join('');
      }
      districtSel.addEventListener('change', fillThana);
      if (districtSel.value) fillThana();
    });

    // Nominees: add / remove rows
    var list = document.getElementById('nominee-list');
    var tpl = document.getElementById('nominee-row-tpl');
    var n = 0;
    function addNominee() {
      var html = tpl.innerHTML.replace(/__i__/g, n++);
      var wrap = document.createElement('div');
      wrap.innerHTML = html.trim();
      list.appendChild(wrap.firstChild);
    }
    document.getElementById('add-nominee').addEventListener('click', addNominee);
    list.addEventListener('click', function (e) {
      if (e.target.classList.contains('remove-nominee')) e.target.closest('.nominee-row').remove();
    });
    addNominee();
  })();
</script>
@endpush
@endsection
