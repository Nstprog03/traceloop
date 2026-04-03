@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Add diagnosis --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('diagnoses.store', $patientId) }}" class="row g-2 align-items-end">
                @csrf

                <div class="col-md-6">
                    <label for="icd10_code" class="form-label">ICD-10 Code</label>
                    <select name="icd10_code" id="icd10_code" class="form-select" required>
                        <option value="" disabled selected>Choose code…</option>
                        @foreach ($allCodes as $c)
                            <option value="{{ $c->code }}">
                                {{ $c->code }} — {{ $c->short_description_valid_icd_10_fy2025 }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="risk_score" class="form-label">ω</label>
                    <input type="number" step="0.01" name="risk_score" id="risk_score" class="form-control" required>
                </div>

                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Pill list with Edit/Remove --}}
    <div class="mb-3 px-3 py-2">
        @forelse ($diagnoses as $dx)
            @php
                $safe = preg_replace('/[^A-Za-z0-9_-]/', '_', $dx->code);
            @endphp
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="dx-pill"
                      id="dx-pill-{{ $safe }}"
                      style="width: 100%; display:flex; justify-content:space-between; align-items:center; padding:.4rem .6rem; border-radius: .5rem;">
                    <span class="code-badge" style="font-size: 1.2rem; margin-left: 10px;">
                        {{ $dx->code }}
                    </span>
                    <span class="omega-badge" style="font-size: 1.2rem; margin-right: 10px;">
                        ω: {{ rtrim(rtrim(number_format((float)$dx->risk_score, 2, '.', ''), '0'), '.') }}
                    </span>
                </span>

                <button class="btn btn-sm btn-outline-secondary" onclick="openEditModal(this, '{{ $safe }}')" data-code="{{ $dx->code }}" data-risk="{{ $dx->risk_score }}">Edit</button>

                <form method="POST" action="{{ route('diagnoses.destroy', [$patientId, $dx->code]) }}" onsubmit="return confirm('Remove this diagnosis?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
            </div>

            {{-- Edit Modal (id uses safe code) --}}
            <div class="modal fade" id="editDx{{ $safe }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('diagnoses.update', [$patientId, $dx->code]) }}" class="modal-content">
                        @csrf
                        @method('PATCH')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Diagnosis ({{ $dx->code }})</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">ICD-10 Code</label>
                                <select name="icd10_code" class="form-select" required>
                                    @foreach ($allCodes as $c)
                                        <option value="{{ $c->code }}" @selected($c->code === $dx->code)>
                                            {{ $c->code }} — {{ $c->short_description_valid_icd_10_fy2025 }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ω</label>
                                <input type="number" step="0.01" name="risk_score" class="form-control" value="{{ $dx->risk_score }}" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn btn-primary" type="submit">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-muted">No diagnoses yet.</div>
        @endforelse
    </div>
</div>
@endsection
@push('js-scripts')
<script>
function openEditModal(btn, id) {
  const el = document.getElementById(`editDx${id}`);
  if (!el) return;

  // Pull current values from the button
  const code = btn?.dataset?.code || '';
  const risk = btn?.dataset?.risk || '';

  // Set fields in the modal
  const select = el.querySelector('select[name="icd10_code"]');
  const input  = el.querySelector('input[name="risk_score"]');

  if (select) {
    select.value = code;                       // select the current code
    // If your browser needs a change event for any listeners:
    select.dispatchEvent(new Event('change', { bubbles: true }));
  }
  if (input) {
    input.value = risk;                        // set the current risk score (unformatted)
    input.dispatchEvent(new Event('input', { bubbles: true }));
  }

  // Open the modal
  const modal = (bootstrap.Modal?.getOrCreateInstance?.(el)) ||
                (bootstrap.Modal?.getInstance?.(el) || new bootstrap.Modal(el));
  modal.show();
}

// optional helpers
function closeEditModal(id) {
  const el = document.getElementById(`editDx${id}`);
  if (!el) return;
  const modal = (bootstrap.Modal.getOrCreateInstance?.(el)) ||
                (bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el));
  modal.hide();
}
document.addEventListener('DOMContentLoaded', function () {
  const tokenMeta = document.querySelector('meta[name="csrf-token"]');
  const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

  document.querySelectorAll('.edit-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const id  = form.dataset.id;
      const url = form.getAttribute('action');
      const fd  = new FormData(form);
      fd.append('_method', 'PATCH');

      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
          body: fd
        });
        if (!res.ok) throw new Error('Save failed');

        // Update UI
        const code  = form.querySelector('[name="icd10_code"]').value;
        const omega = form.querySelector('[name="risk_score"]').value;
        const pill  = document.getElementById(`dx-pill-${id}`);
        if (pill) {
          const codeBadge  = pill.querySelector('.code-badge');
          const omegaBadge = pill.querySelector('.omega-badge');
          const opt = form.querySelector(`[name="icd10_code"] option[value="${code}"]`);
          const labelText = opt ? opt.textContent.split('—').slice(1).join('—').trim() : '';
          if (codeBadge)  codeBadge.textContent  = `${code} . ${labelText}`;
          if (omegaBadge) omegaBadge.textContent = `ω: ${parseFloat(omega).toString()}`;
        }

        // Close modal safely
        const modalEl = form.closest('.modal');
        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
          // Works in BS 5.2+; otherwise fallback to constructor
          const modal = (bootstrap.Modal.getOrCreateInstance?.(modalEl)) ||
                        (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl));
          modal.hide();
        } else if (modalEl) {
          // Hard fallback if bootstrap isn't global
          modalEl.classList.remove('show');
          modalEl.style.display = 'none';
          document.body.classList.remove('modal-open');
          document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        }
      } catch (err) {
        console.error(err);
        alert('Could not save changes.');
      }
    });
  });
});
</script>
@endpush
