<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ getStationTypeName($row->station_type) }}">
        <?php $station_type=['kiosk_questionairre' => ' Kiosk Questionairre', 'medical_screening' => 'Medical Screening', 'physical_screening' => 'Physical Screening', 'phlebotomy_screening' => 'Phlebotomy Screening', 'processing' => 'Processing']?>
        {{ $station_type[$row->station_type]??'-' }}
    </span>
</div>
