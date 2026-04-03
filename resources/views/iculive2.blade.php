@extends('layouts.app')

@section('content')


<style>
 .panel{
    max-width: 760px;
    margin: 0 auto;
    border-radius: var(--panel-radius);
    overflow: hidden;                 /* keeps rounded corners */
    background: #ffffff;
    box-shadow: 0 6px 24px rgba(0,0,0,.06);
  }

  /* header with NAME */
  .panel__header{
    height: var(--header-h);
    display:flex;
    align-items:center;
    padding: 20px 0;
    color:#fff;
    background:#8f6cc6;              /* change as you like */
    font-size: 21px;
    font-weight: 700;
    letter-spacing:.2px;
	justify-content:center;
  }

  /* body area with left bar, grid, right bar */
  .panel__body{
    display:grid;
    grid-template-columns: var(--bar-w) 1fr var(--bar-w);
    align-items:stretch;
  }

  /* side bars (set colors individually) */
  .bar-left{ background:#66c2b4; }    /* change */
  .bar-right{ background:#f4a088; }   /* change */

  .grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr); /* 3x2 like the screenshot */
    gap: var(--gap);
  }
  .sq{
    aspect-ratio: 1 / 1;
    background:#e7e0f3;               /* default; override per box */
    /* optional subtle border: */
    /* border:1px solid #dedbe6; */
  }

  /* Example: style squares individually (replace/delete) */
  #sq1{ background:#cdb9ea; }
  #sq2{ background:#bfa7e5; }
  #sq3{ background:#b49de0; }
  #sq4{ background:#b89fe3; }
  #sq5{ background:#a98fdb; }
  #sq6{ background:#b79fe3; }
  
  .grid .sq {
  background: rgb(var(--r), var(--g), var(--b));
  border: var(--bd);
}
.bar-left, .bar-right { background: rgb(var(--r), var(--g), var(--b)); }
</style>
<div class="container-fluid">
	<h2 class="text-xl font-bold mb-4">ICU Dashboard</h2>
    <!-- ICU Dashboard viewer -->
    <div>
		@livewire('heat-maps')
        <div class="flex gap-2 mt-4">
            <button id="btn-1"  class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 1 minutes">1m</button>
            <button id="btn-5"  class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 5 minutes">5m</button>
            <button id="btn-15"  class="px-4 py-1 bg-blue-500 text-white rounded" title="Last 15 minutes">15m</button>
            <button id="btn-30" class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 30 minutes">30m</button>
        </div>
        @livewire('icu-dashboard-live2')
    </div>

    <!-- Admin editor -->
    <div>
        <!-- <h2 class="text-xl font-bold mb-4">Dosing Settings Editor</h2> -->
        {{-- Future editor content goes here --}}
    </div>
</div>
@endsection
