@if(!empty($value))
<img src="https://superherobio.com/uploads/{{ $value }}" width="50" height="50">
@else
<p><img src="{{url('assets/image/dash/1.png')}}" width="50" height="50"></p>
@endif