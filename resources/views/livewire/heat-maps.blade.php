
	@php
	use Illuminate\Support\Str;

	// Normalizer: lower-case, squish spaces, normalize " / " and "/" to single "/"
	$norm = fn ($s) => Str::of($s)->lower()->squish()
		->replace(' / ', '/')->replace(' /', '/')->replace('/ ', '/')
		->toString();

	// Build normalized copies (keys only) so lookups are consistent
	$domainSensorsN = collect($domainSensors ?? [])->mapWithKeys(
		fn ($v, $k) => [$norm($k) => collect($v)]
	);
	$domainColorsN = collect($domainColors ?? [])->mapWithKeys(
		fn ($v, $k) => [$norm($k) => $v]
	);
	@endphp

<div class="row justify-content-between">
  @foreach ($domainColorsN as $labelKey => [$rBase, $gBase, $bBase])
    @php
      // Nicer label from original map if available via normalizer
      $displayLabel = collect($domainColors)->keys()->first(fn ($k) => $norm($k) === $labelKey) ?? $labelKey;

      if ($displayLabel === 'Cardiovascular') {
          $rBase = 95;
          $gBase = 177;
          $bBase = 255;
      }

      // Get sensors (cap to 6)
      $sensors = $domainSensorsN->get($labelKey, collect())->take(6);
      $count   = $sensors->count();

      // Header color from average intensity
      $avgI = $count ? max(min($sensors->avg('intensity'), 1), 0) : 0;
      $fH   = 0.3 + ($avgI * 0.7);
      $rH = $rBase;
	  $gH = $gBase;
	  $bH = $bBase;
      $lum  = 0.2126*$rH + 0.7152*$gH + 0.0722*$bH;
      $headerText = $lum > 160 ? '#111' : '#fff';
    @endphp

    <div class="col-md-2 col-sm-4 col-6 mb-3">
      <section class="panel" aria-label="{{ $displayLabel }}">
        <div class="panel__header" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});color:{{ $headerText }};">
          {{ $displayLabel }}
        </div>

        <div class="panel__body">
          <div class="bar-left" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>

          <div class="grid-wrap">
            <div class="grid">
              @foreach ($sensors as $sensor)
                @php
                  $f = 0.6 + ($sensor->intensity * 0.4);
                  $r = intval($rBase * $f);
                  $g = intval($gBase * $f);
                  $b = intval($bBase * $f);
                  $strongBorder = "2px solid rgba($r,$g,$b,0.55)";
                  $lightBorder  = "1px solid rgba($r,$g,$b,0.25)";
                @endphp
                <div
                  class="sq"
                  title="{{ $sensor->name }}: {{ round($sensor->value, 2) }} (i={{ round($sensor->intensity, 2) }})"
                  style="background:rgb({{ $r }},{{ $g }},{{ $b }});border: {{ $sensor->intensity >= $threshold ? $strongBorder : $lightBorder }};"
                ></div>
              @endforeach

              {{-- Pad to exactly 6 boxes, tinted by domain color and visibly “No data” --}}
              @for ($i = $count; $i < 6; $i++)
                <div
                  class="sq sq--empty"
                  title="No data"
                  style="
                    background: rgba({{ $rBase }}, {{ $gBase }}, {{ $bBase }}, 0.12);
                    border: 1px dashed rgba({{ $rBase }}, {{ $gBase }}, {{ $bBase }}, 0.35);
                  "
                >
                  <span class="sq__nodata" title="No data"></span>
                </div>
              @endfor
            </div>
          </div>

          <div class="bar-right" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>
        </div>
      </section>
    </div>
  @endforeach
</div>