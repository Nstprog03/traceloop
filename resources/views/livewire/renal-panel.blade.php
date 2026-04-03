<div class="p-3">
    <h5 class="mb-3">Renal Profile</h5>

    {{-- LAB VALUES --}}
    <table class="table table-sm table-striped">
        <thead class="thead-light">
            <tr><th>Analyte</th><th class="text-right">Value</th></tr>
        </thead>
        <tbody>
            <tr><td>Creatinine</td><td class="text-right">{{ $patient['labs']['creatinine'] ?? '—' }} mg/dL</td></tr>
            <tr><td>eGFR</td><td class="text-right">{{ $patient['labs']['egfr'] ?? '—' }} mL/min</td></tr>
            <tr><td>BUN</td><td class="text-right">{{ $patient['labs']['bun'] ?? '—' }} mg/dL</td></tr>
        </tbody>
    </table>

    {{-- DOSE ADJUSTMENTS --}}
    <h6 class="mt-4">Vancomycin Dosing</h6>
    <div class="alert alert-info small">
        Hold next dose if AUC-24 ≥ 650 mg·h/L or CrCl &lt; 30 mL/min.
    </div>

    {{-- Any other nephrology widgets go here --}}
</div>
