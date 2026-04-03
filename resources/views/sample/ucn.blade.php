<div class="d-flex align-items-center">
  <?php $arr=['1'=>'VMT','2'=>'NAT','3'=>'ATYA','4'=>'SPE','5'=>'BACKUP','6'=>'BLANK','7'=>'BLANK','8'=>'BLANK']?>

  @if(!empty($row->ucn)) 
    @if($arr[$row->type] != 'BACKUP')
      {{ $row->ucn }}{{ isset($arr[$row->type]) ? $arr[$row->type][0] : '-' }}
    @else
      {{ $row->ucn }}
    @endif
  @endif
</div>
