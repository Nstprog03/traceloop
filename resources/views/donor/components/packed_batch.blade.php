<?php $isOpenBatch = 1; ?>
<table class="table border mt-5">
    <thead>
    <tr>
        <th>Batch</th>
        <th>Bottles</th>
        <!-- <th>Type</th> -->
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @if($fetchPackedCases->isEmpty())
        <tr>
            <td class="text-center" colspan="2">No packed cases found</td>
        </tr>
    @else
        @foreach($fetchPackedCases as $packedcase)
            <?php
            $style = '';
            if($packedcase->type == 'Qualified'){
                $style = 'style=background-color:#ADD8E6;color:#000;opacity: 0.5;';
            }
            // elseif($packedcase->is_packed == 0){
            //     if(is_null($packedcase->is_packed)){
            //         $style = '';
            //     }
            //     else{
            //         $style = 'style=background-color:#FFC0CB;color:#000;opacity: 0.5;';
            //     }
            // }
            else{
                $style = '';
            }
            ?>
            <tr>
                <td {{$style}}>{{ $packedcase->betch_id }}</td>
                <td {{$style}}>{{ $packedcase->bottles}}</td>
                <!-- <td {{$style}}>{{$packedcase->type}}</td> -->
                 <!-- <button type="button" class="btn btn-link open_qr_modal" onclick="openModalQr('#qrcodemodal{{$packedcase->id}}')"></button> -->
                <td {{$style}}> <?php if($packedcase->type != 'Qualified'){ ?> <?php if($packedcase->bottles){ ?> <button type="button" class="btn btn-primary w-50 add_to_thaw_btn" onclick="startThaw('{{$packedcase->betch_id}}')" data-batch_id="{{ $packedcase->betch_id }}" >Start Thawing</button> <?php }$isOpenBatch = 0;  } ?> </td>
            </tr>
        @endforeach
    @endif
    </tbody>
</table>
@if($isOpenBatch)
    <button type="button" class="btn btn-primary w-50 add_to_batch_btn" onclick="newBatch()">Add New Batch</button>
@endif
@if($fetchPackedCases->isEmpty())
@else
    @foreach($fetchPackedCases as $packedcase)
        <div class="modal fade" id="qrcodemodal{{$packedcase->id}}" tabindex="-1" aria-labelledby="openCaseModal{{$packedcase->id}}Label" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Barcode</h5>
                    </div>
                    <div class="modal-body text-center">
                        <?php
                        echo DNS1D::getBarcodeSVG(random_int(1000000000, 9999999999), 'C128',1.43,100);
                        ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif