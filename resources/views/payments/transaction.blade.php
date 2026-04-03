<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>CyberSource Card Payment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { --gap: 12px; --pad: 14px; --radius: 10px; }
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background:#0f172a; color:#e2e8f0; margin:0; }
    .wrap { max-width: 840px; margin: 40px auto; padding: 0 16px; }
    .card { background:#0b1224; border:1px solid #1f2a44; border-radius: var(--radius); box-shadow: 0 8px 30px rgba(0,0,0,.35); }
    .hdr { padding: 18px var(--pad); border-bottom:1px solid #1f2a44; font-weight:600; display:flex; align-items:center; gap:8px; }
    .bd  { padding: var(--pad); }
    .grid { display:grid; grid-template-columns: repeat(12,1fr); gap: var(--gap); }
    .col-6{ grid-column: span 6; } .col-4{ grid-column: span 4; } .col-3{ grid-column: span 3; } .col-12{ grid-column: span 12; }
    label { font-size:13px; color:#93c5fd; display:block; margin-bottom:6px; }
    input, select { width:100%; padding:12px; border-radius:8px; border:1px solid #24345c; background:#0a1a33; color:#e2e8f0; outline:none; }
    input:focus, select:focus { border-color:#3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.25); }
    .row { margin-bottom: var(--gap); }
    .btn { background:#2563eb; color:#fff; border:none; padding:12px 16px; border-radius:8px; font-weight:600; cursor:pointer; }
    .btn[disabled]{ opacity:.6; cursor:not-allowed; }
    .muted { color:#94a3b8; font-size:12px; }
    .hl   { color:#a7f3d0; }
    pre { background:#0a1328; color:#d1d5db; border:1px solid #1f2a44; padding:12px; border-radius:8px; overflow:auto; max-height:420px; }
    .note { background:#12203a; border-left:4px solid #f59e0b; padding:12px; border-radius:6px; color:#fde68a; margin-bottom:16px; }
    .alert { background:#112a2a; border-left:4px solid #34d399; padding:10px 12px; border-radius:6px; color:#a7f3d0; margin-bottom:12px; }
    .err { background:#301515; border-left:4px solid #ef4444; padding:10px 12px; border-radius:6px; color:#fecaca; margin-bottom:12px; }
  </style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="hdr">💳 CyberSource Card Payment (Sale)</div>
    <div class="bd">
      <div class="note">
        ⚠️ For production, use tokenization (CyberSource Flex Microform) to keep PAN off your servers. This form is for sandbox/testing.
      </div>

      @if ($errors->any())
        <div class="err">
          <strong>Validation failed:</strong>
          <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (session('cybs_result'))
        @php $r = session('cybs_result'); @endphp
        <div class="{{ ($r['ok'] ?? false) ? 'alert' : 'err' }}">
          <strong>Status:</strong> HTTP {{ $r['http'] ?? 0 }}
          @if(!empty($r['requestId'])) • <strong>Request ID:</strong> {{ $r['requestId'] }} @endif
          @if(!empty($r['response']['status'])) • <strong>Gateway:</strong> {{ $r['response']['status'] }} @endif
          @if(!empty($r['response']['processorInformation']['approvalCode'])) • <strong>Auth:</strong> {{ $r['response']['processorInformation']['approvalCode'] }} @endif
        </div>
        <details style="margin-bottom:12px;">
          <summary>Raw response JSON</summary>
          <pre>@json($r, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)</pre>
        </details>
      @endif

      <form method="POST" action="{{ route('payments.store') }}" autocomplete="off" onsubmit="document.getElementById('payBtn').disabled=true;">
        @csrf
        <div class="grid">
          <div class="col-6 row">
            <label>Amount</label>
            <input name="amount" type="number" step="0.01" min="0.50" value="{{ old('amount','10.00') }}" required>
          </div>
          <div class="col-6 row">
            <label>Currency</label>
            <select name="currency">
              @foreach (['USD','INR','EUR'] as $c)
                <option value="{{ $c }}" {{ old('currency','USD')===$c?'selected':'' }}>{{ $c }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12 row"><label>Card Number</label>
            <input name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="4111 1111 1111 1111" required>
            <div class="muted">Sandbox Visa test: <span class="hl">4111&nbsp;1111&nbsp;1111&nbsp;1111</span></div>
          </div>

          <div class="col-4 row"><label>Expiry Month (MM)</label>
            <input name="exp_month" inputmode="numeric" maxlength="2" value="{{ old('exp_month','12') }}" required>
          </div>
          <div class="col-4 row"><label>Expiry Year (YYYY)</label>
            <input name="exp_year" inputmode="numeric" maxlength="4" value="{{ old('exp_year','2031') }}" required>
          </div>
          <div class="col-4 row"><label>CVV</label>
            <input name="cvv" inputmode="numeric" maxlength="4" placeholder="123">
          </div>

          <div class="col-6 row"><label>First Name</label>
            <input name="first_name" value="{{ old('first_name','Test') }}" required>
          </div>
          <div class="col-6 row"><label>Last Name</label>
            <input name="last_name" value="{{ old('last_name','Buyer') }}" required>
          </div>

          <div class="col-12 row"><label>Address 1</label>
            <input name="address1" value="{{ old('address1','1 Market St') }}" required>
          </div>

          <div class="col-4 row"><label>City</label>
            <input name="locality" value="{{ old('locality','San Francisco') }}" required>
          </div>
          <div class="col-4 row"><label>State / Region</label>
            <input name="administrativeArea" value="{{ old('administrativeArea','CA') }}" required>
          </div>
          <div class="col-4 row"><label>Postal Code</label>
            <input name="postalCode" value="{{ old('postalCode','94105') }}" required>
          </div>

          <div class="col-6 row"><label>Country (ISO-2)</label>
            <input name="country" value="{{ old('country','US') }}" required>
          </div>
          <div class="col-6 row"><label>Email</label>
            <input name="email" type="email" value="{{ old('email','test@example.com') }}" required>
          </div>

          <div class="col-12 row">
            <button class="btn" id="payBtn" type="submit">Pay now</button>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>
</body>
</html>
