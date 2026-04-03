{{-- chip row ------------------------------------------------------------ --}}
<div class="d-flex flex-row flex-nowrap pb-2">
 @foreach($conditions as $code=>$ω)
   @php
     $cls = $ω<0.5 ? 'badge badge-danger mr-2'
          : ($ω>1.0 ? 'badge badge-primary mr-2'
          : 'badge badge-secondary mr-2');
   @endphp
   <button class="{{ $cls }}" wire:click="open('{{ $code }}')">
     {{ $code }} • ω={{ number_format($ω,2) }}
   </button>
 @endforeach
</div>

{{-- slide-over drawer (Bootstrap modal style) -------------------------- --}}
@if($drawer)
 <div class="modal fade show d-block" style="background:rgba(0,0,0,.5);" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-slideout">
   <div class="modal-content">
    <div class="modal-header py-2">
      <h6 class="modal-title mb-0">{{ $drawer['code'] }}</h6>
      <button type="button" class="close" wire:click="close">&times;</button>
    </div>
    <div class="modal-body small">
      ω multiplier: <strong>{{ $drawer['omega'] }}</strong>
      <hr class="my-2">
      <button class="btn btn-secondary btn-sm" wire:click="snooze('{{ $drawer['code'] }}')">
        Ignore 2 h
      </button>
    </div>
   </div>
  </div>
 </div>
@endif
