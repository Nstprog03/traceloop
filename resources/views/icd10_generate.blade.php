@extends('layouts.app')

@section('content')
<div class="container py-4" id="icd-app">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h4 mb-0">ICD-10 Demo: Live Conflict Checking</h1>
    <button class="btn btn-outline-secondary btn-sm" id="resetBtn">Reset</button>
  </div>

  {{-- Patient attributes --}}
  <div class="row g-3 mb-3">
    <div class="col-12 col-md-3">
      <label class="form-label">Age</label>
      <input type="number" min="0" class="form-control" id="ageInput" placeholder="e.g., 42">
    </div>
    <div class="col-12 col-md-3">
      <label class="form-label">Sex</label>
      <select class="form-select" id="sexSelect">
        <option value="">— Select —</option>
        <option value="F">Female</option>
        <option value="M">Male</option>
      </select>
    </div>
  </div>

  {{-- ICD entry with DB-backed autocomplete --}}
  <div class="mb-2 position-relative">
    <label class="form-label">ICD-10 Codes (type to search…)</label>
    <input class="form-control" id="codesInput" placeholder="E.g., E11.9, O24.419, Z79.4">
    <div class="form-text">Search pulls from <code>icd10_codes</code> table (code + description).</div>

    {{-- Suggestion dropdown --}}
    <div id="suggestBox" class="list-group position-absolute w-100 shadow"
         style="z-index: 1000; max-height: 260px; overflow:auto; display:none;"></div>
  </div>

  {{-- Selected chips (from real DB) --}}
  <div class="mb-4" id="chipsRow">
    <span class="text-muted small" id="noCodesHint">No codes yet.</span>
  </div>

  <div class="row g-3">
    <div class="col-12 col-lg-6">
      <div class="card">
        <div class="card-header fw-semibold">Conflicts</div>
        <div class="card-body">
          <p class="text-muted small mb-0" id="noConflicts">None detected.</p>
          <ul class="mb-0" id="conflictsList" style="display:none;"></ul>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-6">
      <div class="card">
        <div class="card-header fw-semibold">Warnings & Requirements</div>
        <div class="card-body">
          <div id="warningsWrap" style="display:none;">
            <div class="fw-semibold small mb-2">Warnings</div>
            <ul class="mb-3" id="warningsList"></ul>
          </div>

          <div id="reqWrap" style="display:none;">
            <div class="fw-semibold small mb-2">Missing Requirements</div>
            <ul class="mb-0" id="requirementsList"></ul>
          </div>

          <p class="text-muted small mb-0" id="noWarnReq">None.</p>
        </div>
      </div>
    </div>
  </div>

  {{-- Rule legend (mock/demo) --}}
  <div class="mt-3">
    <button class="btn btn-link p-0" data-bs-toggle="collapse" data-bs-target="#rulesCollapse" aria-expanded="false">
      Show demo rules used
    </button>
    <div class="collapse mt-2" id="rulesCollapse">
      <pre class="bg-light border p-3 small" id="rulesJson" style="white-space:pre-wrap;"></pre>
    </div>
  </div>
</div>

{{-- CSRF for fetch (if you protect the search route) --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
(() => {
  // --- Demo Rules (replace with your real logic or DB-backed rule sets)
  const RULES = {
    mutualExclusions: [
      { pair: ['O24.4', 'E11'], message: 'Use pregnancy-related diabetes (O24.4*) instead of E11* during pregnancy.' },
      { pair: ['Z33.1', 'Z33.2'], message: 'Two pregnancy states recorded; pick one.' },
    ],
    requires: [
      { code: 'Z79.4', anyOf: ['E10', 'E11'], message: 'Insulin use typically accompanies diabetes dx.', suggest: ['E11.9'] },
      { code: 'C50', anyOf: ['Z17'], message: 'Breast cancer may require hormone receptor status (Z17.*).', suggest: ['Z17.0','Z17.1'] },
    ],
    age: [
      { code: 'P07', max: 1, unit: 'month', message: 'Perinatal code typically for neonates.' },
      { code: 'M81', min: 50, unit: 'year', message: 'Senile osteoporosis rarely < 50y (demo rule).' },
    ],
    sex: [
      { code: 'C50', only: 'F', message: 'Breast cancer code expected in females (rare in males; demo rule warns).' },
      { code: 'N62', only: 'M', message: 'Gynecomastia generally in males.' },
    ]
  };

  // --- DOM
  const codesInput = document.getElementById('codesInput');
  const suggestBox = document.getElementById('suggestBox');
  const chipsRow = document.getElementById('chipsRow');
  const noCodesHint = document.getElementById('noCodesHint');
  const ageInput = document.getElementById('ageInput');
  const sexSelect = document.getElementById('sexSelect');
  const resetBtn = document.getElementById('resetBtn');

  const conflictsList = document.getElementById('conflictsList');
  const noConflicts = document.getElementById('noConflicts');
  const warningsWrap = document.getElementById('warningsWrap');
  const warningsList = document.getElementById('warningsList');
  const reqWrap = document.getElementById('reqWrap');
  const requirementsList = document.getElementById('requirementsList');
  const noWarnReq = document.getElementById('noWarnReq');
  const rulesJson = document.getElementById('rulesJson');

  // --- State
  let selected = []; // array of {code, description}
  const getCodesOnly = () => selected.map(x => x.code);

  // --- Utils
  const debounce = (fn, ms=250) => { let t; return (...a)=>{ clearTimeout(t); t=setTimeout(()=>fn(...a),ms); }; };
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  const showSuggest = (items) => {
    if (!items.length) { suggestBox.style.display = 'none'; suggestBox.innerHTML=''; return; }
    suggestBox.innerHTML = '';
    items.forEach(it => {
      const a = document.createElement('button');
      a.type = 'button';
      a.className = 'list-group-item list-group-item-action';
      a.innerHTML = `<strong class="me-2">${it.code}</strong><span class="text-muted small">${it.long_description_valid_icd_10_fy2025 || ''}</span>`;
      a.addEventListener('click', () => {
        addSelection(it);
        suggestBox.style.display = 'none';
      });
      suggestBox.appendChild(a);
    });
    suggestBox.style.display = 'block';
  };

  const addSelection = (item) => {
    if (!selected.find(s => s.code === item.code)) {
      selected.push({ code: item.code.toUpperCase(), description: item.long_description_valid_icd_10_fy2025 || '' });
      renderChips();
      evaluate();
    }
    codesInput.value = ''; // clear input after pick
  };

  const removeSelection = (code) => {
    selected = selected.filter(s => s.code !== code);
    renderChips();
    evaluate();
  };

  const renderChips = () => {
    chipsRow.innerHTML = '';
    if (!selected.length) {
      noCodesHint.style.display = '';
      chipsRow.appendChild(noCodesHint);
      return;
    }
    noCodesHint.style.display = 'none';
    selected.forEach(s => {
      const chip = document.createElement('span');
      chip.className = 'badge text-bg-secondary me-2 mb-2';
      chip.innerHTML = `<span class="me-2">${s.code}</span><button type="button" class="btn-close btn-close-white btn-sm align-middle" aria-label="Remove"></button>`;
      chip.querySelector('button').addEventListener('click', () => removeSelection(s.code));
      chipsRow.appendChild(chip);
    });
  };

  const matchesFamily = (code, family) => code?.toUpperCase().startsWith(family?.toUpperCase());
  const hasAnyFamily = (codesArr, families) => families.some(f => codesArr.some(c => matchesFamily(c, f)));

  // --- Logic evaluation (unchanged, now using real codes from DB)
  const evaluate = () => {
    const codes = getCodesOnly();
    const conflicts = [];
    const warnings = [];
    const requirements = [];

    // Mutual exclusions
    for (const rule of RULES.mutualExclusions) {
      const [a, b] = rule.pair;
      const hasA = hasAnyFamily(codes, [a]);
      const hasB = hasAnyFamily(codes, [b]);
      if (hasA && hasB) {
        const found = codes.filter(c => matchesFamily(c, a) || matchesFamily(c, b));
        conflicts.push({ message: rule.message, codes: found });
      }
    }

    // Requirements
    for (const req of RULES.requires) {
      const hasTrigger = hasAnyFamily(codes, [req.code]);
      const hasSupport = hasAnyFamily(codes, req.anyOf);
      if (hasTrigger && !hasSupport) {
        requirements.push({
          message: `${req.code} requires one of: ${req.anyOf.join(', ')}`,
          suggest: req.suggest || []
        });
      }
    }

    // Age rules
    const ageStr = ageInput.value;
    const age = Number(ageStr);
    const hasAge = ageStr !== '' && Number.isFinite(age);
    if (hasAge) {
      for (const ar of RULES.age) {
        const present = hasAnyFamily(codes, [ar.code]);
        if (!present) continue;
        const toYears = (n, unit) => unit === 'month' ? n / 12 : n;
        if (ar.min != null && age < toYears(ar.min, ar.unit)) {
          warnings.push(`${ar.code}: ${ar.message} (age ${age}y < min ${ar.min}${ar.unit.startsWith('year')?'y':'mo'})`);
        }
        if (ar.max != null && age > toYears(ar.max, ar.unit)) {
          warnings.push(`${ar.code}: ${ar.message} (age ${age}y > max ${ar.max}${ar.unit.startsWith('year')?'y':'mo'})`);
        }
      }
    }

    // Sex rules
    const sex = sexSelect.value;
    if (sex) {
      for (const sr of RULES.sex) {
        const present = hasAnyFamily(codes, [sr.code]);
        if (!present) continue;
        if (sr.only && sex !== sr.only) {
          warnings.push(`${sr.code}: ${sr.message} (patient sex = ${sex})`);
        }
      }
    }

    // Render conflicts
    conflictsList.innerHTML = '';
    if (!conflicts.length) {
      conflictsList.style.display = 'none';
      noConflicts.style.display = '';
    } else {
      noConflicts.style.display = 'none';
      conflictsList.style.display = '';
      conflicts.forEach(c => {
        const li = document.createElement('li');
        li.className = 'small';
        li.innerHTML = `<code>${(c.codes||[]).join(' + ')}</code>: ${c.message}`;
        conflictsList.appendChild(li);
      });
    }

    // Render warnings / requirements
    const showWarn = warnings.length > 0;
    const showReq = requirements.length > 0;
    warningsWrap.style.display = showWarn ? '' : 'none';
    reqWrap.style.display = showReq ? '' : 'none';
    noWarnReq.style.display = (showWarn || showReq) ? 'none' : '';

    warningsList.innerHTML = '';
    warnings.forEach(w => {
      const li = document.createElement('li');
      li.className = 'small';
      li.textContent = w;
      warningsList.appendChild(li);
    });

    requirementsList.innerHTML = '';
    requirements.forEach(r => {
      const li = document.createElement('li');
      li.className = 'small';
      li.innerHTML = `${r.message}`;
      if (r.suggest?.length) {
        const div = document.createElement('div');
        div.className = 'mt-1';
        r.suggest.forEach(s => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'btn btn-link btn-sm p-0 me-2';
          btn.textContent = s;
          btn.addEventListener('click', () => {
            addSelection({ code: s, description: '' });
          });
          div.appendChild(btn);
        });
        li.appendChild(div);
      }
      requirementsList.appendChild(li);
    });
  };

  // --- Search (DB)
  const search = debounce(async () => {
    const q = codesInput.value.trim();
    if (!q) { showSuggest([]); return; }
    try {
      const url = `{{ route('icd.search') }}?q=${encodeURIComponent(q)}`;
      const res = await fetch(url, {
        headers: {
          'Accept': 'application/json',
          @if (config('app.env') !== 'local') 'X-CSRF-TOKEN': csrf, @endif
        }
      });
      if (!res.ok) throw new Error('Search failed');
      const data = await res.json();
      // Remove suggestions for already-selected codes
      const filtered = data.filter(d => !selected.find(s => s.code === (d.code||'').toUpperCase()));
      showSuggest(filtered);
    } catch (e) {
      console.error(e);
      showSuggest([]);
    }
  }, 200);

  // --- Events
  codesInput.addEventListener('input', search);
  // hide suggestions on blur (small delay so click still works)
  codesInput.addEventListener('blur', () => setTimeout(()=>{ suggestBox.style.display='none'; }, 150));
  document.addEventListener('click', (e) => {
    if (!document.getElementById('icd-app').contains(e.target)) suggestBox.style.display='none';
  });

  ageInput.addEventListener('input', debounce(() => evaluate()));
  sexSelect.addEventListener('change', () => evaluate());

  resetBtn.addEventListener('click', () => {
    selected = [];
    codesInput.value = '';
    ageInput.value = '';
    sexSelect.value = '';
    renderChips();
    evaluate();
  });

  // Seed demo
  rulesJson.textContent = JSON.stringify(RULES, null, 2);
  renderChips();
  evaluate();
})();
</script>
@endsection
