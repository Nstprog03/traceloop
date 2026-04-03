<div class="d-flex align-items-center">
    <!-- <a href="{{ (isset($row->donor->id)) ? route('donor.show_queue',['donorid' => $row->donor->id, 'visitid' => $row->visitId]) :'#'}}"> -->
    <a href='#'>
        <div class="image  image-mini" style="    font-size: 33px;font-family: system-ui;">
         {{ $row->betch_id }}
        </div>
    </a>
    <div class="d-flex flex-column">
        <!-- <a href="{{ (isset($row->donor->id)) ? route('donor.show_queue',['donorid' => $row->donor->id, 'visitid' => $row->visitId]) :'#' }}" class="mb-1 text-decoration-none fs-6">
            {{$row->donor->first_name??null}}
        </a> -->
        <!-- <span class="fs-6">{{$row->donor->email??null}}</span> -->
    </div>
</div>
