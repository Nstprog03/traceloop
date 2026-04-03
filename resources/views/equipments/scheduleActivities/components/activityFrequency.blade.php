<div class="d-flex justify-content-left">
    <?php $activity_frequency=['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly', 'every_two_years' => 'Semi Annual', 'twice_a_year' => 'Bi Annual']?>
    @if($row->activity_frequency)
        {{ $activity_frequency[$row->activity_frequency]??'-' }}
    @elseif($row->frequency)
        {{ $activity_frequency[$row->frequency]??'-' }}
    @endif
</div>
