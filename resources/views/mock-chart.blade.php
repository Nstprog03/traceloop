@extends('layouts.app')

@section('content')
<div class="container-fluid">
	<div style="padding-left:53px;">
		<h2 class="font-bold mb-4" style="font-size:35px;">ICU Dashboard</h2>
	</div>
</div>
@livewire('pump-admin-panel')
@endsection