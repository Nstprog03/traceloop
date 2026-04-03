<?php

namespace App\Http\Livewire;

use App\Models\ScreeningVisitor;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class donorTimesShow extends LivewireTableComponent
{
    protected $model = ScreeningVisitor::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public $last_donor = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('donors.created_at', 'desc')
            ->setQueryStringStatus(false);

        if ($this->last_donor) {
            $this->setPaginationDisabled();
        }
    }

    public function mount(){
        $this->last_donor = isset($_GET['last_donor']) ? true : false;
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make(__('messages.screening.name'), 'donor.first_name')->view('screening.components.donor_name')->searchable()->sortable(),
            Column::make(__('messages.screening.name'), 'donor.donorId')->searchable()->sortable(),
            Column::make('Check-In', 'created_at')->format(function ($value, $row, $column) {
                return Carbon::parse($value)->format('m/d/Y H:i');
            })->searchable()->sortable(),
            Column::make('Screening (Start/Finish)', 'id')
                ->format(function ($value, $row, $column) {
                    // Start time from the screening table's `created_at`
                    $startTime = Carbon::parse($row->created_at)->format('m/d/Y H:i');

                    // Finish time from `donor_payment_stag.created_at`
                    $finishTime = (!empty($row->updated_at) && !empty($row->phlebotomy_start_time)) 
                        ? Carbon::parse($row->updated_at)->format('m/d/Y H:i')
                        : 'In Progress';

                    return "{$startTime} / {$finishTime}";
                })
                ->searchable()
                ->sortable(),
            Column::make('Physical (Start/Finish)', 'status')->format(function ($value, $row, $column) {
                // Start time from the screening table's `created_at`
                $startTime = Carbon::parse($row->physical_start_time)->format('m/d/Y H:i');

                // Finish time from `donor_payment_stag.created_at`
                $finishTime = !empty($row->phlebotomy_start_time) 
                    ? Carbon::parse($row->phlebotomy_start_time)->format('m/d/Y H:i')
                    : 'In Progress';

                return "{$startTime} / {$finishTime}";
            })->searchable()->sortable(),
            Column::make('Phlebotomy (Start/Finish)', 'visit_datetime')->format(function ($value, $row, $column) {
                // Start time from the screening table's `created_at`
                $startTime = Carbon::parse($row->phlebotomy_start_time)->format('m/d/Y H:i');

                // Finish time from `donor_payment_stag.created_at`
                $finishTime = (!empty($row->phlebotomy_finish_time) && !empty($row->physical_finish_time)) 
                    ? Carbon::parse($row->phlebotomy_finish_time)->format('m/d/Y H:i')
                    : 'In Progress';

                return "{$startTime} / {$finishTime}";
            })->searchable()->sortable(),
            Column::make('Payment', 'id')->format(function ($value, $row, $column) {
                if(!empty($row->donor_payment_stag_created_at)){
                    // Start time from the screening table's `created_at`
                    $createdat = Carbon::parse($row->donor_payment_stag_created_at)->format('m/d/Y H:i');

                    return "{$createdat}";
                }
                else{
                    return '-';
                }
            })->searchable()->sortable(),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        $query = ScreeningVisitor::query()
        ->leftJoin('donors', 'screening_visitors.donor_id', '=', 'donors.id')
        ->leftJoin('phlebotomy_screenings', 'screening_visitors.visitId', '=', 'phlebotomy_screenings.visitId')
        ->leftJoin('medical_screenings', 'screening_visitors.visitId', '=', 'medical_screenings.visitId')
        ->leftJoin('physical_screenings', 'screening_visitors.visitId', '=', 'physical_screenings.visitId')
        ->leftJoin('donor_payment_stag', 'screening_visitors.visitId', '=', 'donor_payment_stag.visitId')
        ->select(
            'screening_visitors.*',
            'donors.first_name as donor_name',
            'phlebotomy_screenings.created_at as phlebotomy_start_time',
            'phlebotomy_screenings.updated_at as phlebotomy_finish_time',
            'medical_screenings.created_at as medical_start_time',
            'medical_screenings.updated_at as medical_finish_time',
            'physical_screenings.created_at as physical_start_time',
            'physical_screenings.updated_at as physical_finish_time',
            'donor_payment_stag.created_at as donor_payment_stag_created_at'
        )
        ->whereNotNull('screening_visitors.visitId')
        ->where('screening_visitors.visitor_active_status', '!=', 1)
        ->where('donors.first_name', '!=', '')
        ->orderby('donors.created_at', 'desc');

        if ($this->last_donor) {
            // Fetch the single record directly when $last_donor is true
            return $query->limit(1);
        }

        return $query;
    }
}
