<div class="d-flex justify-content-left">
  <?php $phlebotomy_fields=['needle_lot_number' => 'Needle', 'bleed_label' => 'Bleed label', 'AC_lot_number' => 'AC', 'saline_lot_number' => 'Saline', 'fenwal_kit_lot_number' => 'Fenwal kit', 'bottle_lot_number' => 'Bottle', 'refractrol_(a)_lot_number' => 'Refractrol (A)', 'refractrol_(n)_lot_number' => 'Refractrol (N)', 'refractrol_(h)_lot_number' => 'Refractrol (H)', 'hematacheck_(n)_lot_number' => 'Hematacheck (N)', 'hematacheck_(a)_lot_number' => 'Hematacheck (A)', 'hematacheck_(h)_lot_number' => 'Hematacheck (H)', 'test_1_lot_number' => 'Test 1']?>
  @php $data = $phlebotomy_fields[$row->fields] ?? '-' @endphp

  @if($row->current != 0)
    @if(($data == 'Refractrol (N)' && $row->current != 0) || ($data == 'Refractrol (A)' && $row->current != 0) || ($data == 'Refractrol (H)' && $row->current != 0) || ($data == 'Hematacheck (A)' && $row->current != 0)|| ($data == 'Hematacheck (H)' && $row->current != 0)|| ($data == 'Hematacheck (N)' && $row->current != 0)) 
      @if($row->sublot_open == 0 && $row->in_use == 1)
        @if(Auth::user()->type != 6)
          <a href="javascript:void(0)" onclick="sublot({{ $row->id }})">
            Open Sublot
          </a>
        @else
          Open Sublot
        @endif
      @elseif($row->sublot_open == 1)
        @if(Auth::user()->type != 6)
          <a href="javascript:void(0)" onclick="showCloseModal({{ $row->id }})" id="closeSublotLink">
            Close Sublot
          </a>
        @else
          Close Sublot
        @endif
      @else
        --
      @endif
    @endif
  @endif
</div>