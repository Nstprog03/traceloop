<div>
    @php
        use App\Models\Stages\{
            PlasmaThawingPreTreatment,
            ChromatographicFractionation,
            IonExchangePurification,
            ViralInactivation,
            Polishing,
            ConcentrationDiafiltration,
            Formulation,
            SterileFiltration,
            FillFinishPackaging
        };

        $batchId = $row->id;
    @endphp

    @if(PlasmaThawingPreTreatment::where('batch_id', $batchId)->exists())
        <a href="{{ route('plasma-thawing-&-pre-treatment',['id' => $batchId]) }}" title="Plasma Thawing And Pre Treatment" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/Thawing_blue.png') }}" alt="Thawing Icon" style="width: 40px;">
        </a>
    @endif

    @if(ChromatographicFractionation::where('batch_id', $batchId)->exists())
        <a href="{{ route('chromatographic-fractionation', ['id' => $batchId]) }}" title="Fractions" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/Fractionation.png') }}" alt="Fractionation Icon" style="width: 45px;">
        </a>
    @endif

    @if(IonExchangePurification::where('batch_id', $batchId)->exists())
        <a href="{{ route('ion-exchange-purification',  ['id' => $batchId]) }}" title="Ion Exchange Purification" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/ion.png') }}" alt="Ion Icon" style="width: 50px;">
        </a>
    @endif

    @if(ViralInactivation::where('batch_id', $batchId)->exists())
        <a href="{{ route('viral-inactivation', ['id' => $batchId]) }}" title="Viral Inactivation" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/viral.png') }}" alt="Viral Icon" style="width: 50px;">
        </a>
    @endif

    @if(Polishing::where('batch_id', $batchId)->exists())
        <a href="{{ route('polishing', ['id' => $batchId]) }}" title="Polishing" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/polishing.png') }}" alt="Polishing Icon" style="width: 45px;">
        </a>
    @endif

    @if(ConcentrationDiafiltration::where('batch_id', $batchId)->exists())
        <a href="{{ route('concentration-&-diafiltration',['id' => $batchId]) }}" title="Concentration & Diafiltration" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/diafiltration.png') }}" alt="Diafiltration Icon" style="width: 50px;">
        </a>
    @endif

    @if(Formulation::where('batch_id', $batchId)->exists())
        <a href="{{ route('formulation', ['id' => $batchId]) }}" title="Formulation" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/formulation.png') }}" alt="Formulation Icon" style="width: 50px;">
        </a>
    @endif

    @if(SterileFiltration::where('batch_id', $batchId)->exists())
        <a href="{{ route('sterile-filtration', ['id' => $batchId]) }}" title="Sterile Filtration" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/sterile.png') }}" alt="Sterile Icon" style="width: 50px;">
        </a>
    @endif

    @if(FillFinishPackaging::where('batch_id', $batchId)->exists())
        <a href="{{ route('fill-finish-&-packaging', ['id' => $batchId]) }}" title="Fill Finish & Packaging" class="btn px-1 text-info fs-3 ps-0 me-2">
            <img src="{{ asset('uploads/icons/fill.png') }}" alt="Fill Finish Icon" style="width: 45px;">
        </a>
    @endif
</div>
