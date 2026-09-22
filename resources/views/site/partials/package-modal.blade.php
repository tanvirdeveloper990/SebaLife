@if ($portalArea === 'customer')
<div id="pkg-modal-{{ $package->id }}" class="pkg-overlay" hidden>
  <div class="pkg-sheet" role="dialog" aria-modal="true" aria-labelledby="pkg-modal-{{ $package->id }}-title">
    <button type="button" class="pkg-close" aria-label="Close" onclick="closePkgModal({{ $package->id }})">✕</button>
    <h3 id="pkg-modal-{{ $package->id }}-title" class="font-display text-xl font-bold text-seba-navy">{{ $package->name }}</h3>
    <p class="mt-1 text-sm text-seba-ink/70">Choose your membership type and duration to continue to payment.</p>

    <p class="pkg-field-label">Membership Type</p>
    <div class="pkg-radio-row">
      <label class="pkg-radio"><input type="radio" name="pkg-type-{{ $package->id }}" value="single" checked> Single</label>
      <label class="pkg-radio"><input type="radio" name="pkg-type-{{ $package->id }}" value="joint"> Joint</label>
      <label class="pkg-radio"><input type="radio" name="pkg-type-{{ $package->id }}" value="family"> Family</label>
    </div>

    <p class="pkg-field-label">Duration</p>
    <div class="pkg-radio-row pkg-radio-col">
      @foreach ($package->prices ?? [] as $i => $row)
      <label class="pkg-radio"><input type="radio" name="pkg-duration-{{ $package->id }}" value="{{ $i }}" @if($i === 0) checked @endif> {{ $row['duration'] ?? '' }}</label>
      @endforeach
    </div>

    <div class="pkg-amount">Amount to pay: <strong data-role="amount">—</strong></div>

    <button type="button" class="btn-primary w-full !py-3.5 pkg-pay-btn" onclick="submitPkgCheckout({{ $package->id }})">Proceed to Payment</button>
    <p class="pkg-error" data-role="error" hidden></p>
  </div>
</div>
<script type="application/json" id="pkg-prices-{{ $package->id }}">{!! json_encode($package->prices ?? []) !!}</script>
@endif

@once
<style>
  .pkg-overlay { position: fixed; inset: 0; z-index: 100; background: rgba(11,37,69,.55); display: flex; align-items: center; justify-content: center; padding: 16px; }
  .pkg-overlay[hidden] { display: none; }
  .pkg-sheet { position: relative; background: #fff; border-radius: 20px; padding: 28px 24px; width: 100%; max-width: 420px; max-height: 90vh; overflow-y: auto; }
  .pkg-close { position: absolute; right: 16px; top: 16px; width: 32px; height: 32px; border-radius: 999px; border: 0; background: #F1F7FD; color: #0B2545; font-size: 14px; cursor: pointer; }
  .pkg-field-label { margin: 18px 0 8px; font-size: 13px; font-weight: 700; color: #0B2545; }
  .pkg-radio-row { display: flex; flex-wrap: wrap; gap: 10px 18px; }
  .pkg-radio-col { flex-direction: column; gap: 8px; }
  .pkg-radio { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: #0B2545; cursor: pointer; }
  .pkg-amount { margin-top: 18px; padding: 12px 14px; background: #F1F7FD; border-radius: 12px; font-size: 14px; color: #0B2545; }
  .pkg-amount strong { font-size: 17px; color: #1660B8; }
  .pkg-pay-btn { margin-top: 16px; }
  .pkg-error { margin-top: 10px; color: #DC2626; font-size: 13px; }
</style>
<script>
  function pkgPrices(id) { return JSON.parse(document.getElementById('pkg-prices-' + id).textContent); }
  function pkgSelected(id) {
    var type = document.querySelector('input[name="pkg-type-' + id + '"]:checked').value;
    var idx = parseInt(document.querySelector('input[name="pkg-duration-' + id + '"]:checked').value, 10);
    return { type: type, idx: idx, row: pkgPrices(id)[idx] };
  }
  function updatePkgAmount(id) {
    var sel = pkgSelected(id);
    var amt = String(sel.row[sel.type] || '0').replace(/[^\d.]/g, '') || '0';
    document.querySelector('#pkg-modal-' + id + ' [data-role=amount]').textContent = '৳ ' + amt;
  }
  function openPkgModal(id) {
    document.getElementById('pkg-modal-' + id).hidden = false;
    document.body.classList.add('overflow-hidden');
    updatePkgAmount(id);
  }
  function closePkgModal(id) {
    document.getElementById('pkg-modal-' + id).hidden = true;
    document.body.classList.remove('overflow-hidden');
  }
  document.addEventListener('change', function (e) {
    if (e.target.name && (e.target.name.indexOf('pkg-type-') === 0 || e.target.name.indexOf('pkg-duration-') === 0)) {
      updatePkgAmount(e.target.name.split('-').pop());
    }
  });
  function submitPkgCheckout(id) {
    var sel = pkgSelected(id);
    var errorEl = document.querySelector('#pkg-modal-' + id + ' [data-role=error]');
    var btn = document.querySelector('#pkg-modal-' + id + ' .pkg-pay-btn');
    errorEl.hidden = true;
    btn.disabled = true;
    btn.textContent = 'Redirecting…';
    var token = document.querySelector('meta[name="csrf-token"]').content;
    fetch('/checkout/' + id, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
      body: JSON.stringify({ membership_type: sel.type, duration_index: sel.idx }),
    })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
      .then(function (res) {
        if (res.ok && res.j.redirect_url) { window.location.href = res.j.redirect_url; return; }
        errorEl.textContent = res.j.message || 'Could not start payment. Please try again.';
        errorEl.hidden = false;
        btn.disabled = false;
        btn.textContent = 'Proceed to Payment';
      })
      .catch(function () {
        errorEl.textContent = 'Network error. Please try again.';
        errorEl.hidden = false;
        btn.disabled = false;
        btn.textContent = 'Proceed to Payment';
      });
  }
</script>
@endonce
