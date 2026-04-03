<?php

namespace App\Http\Livewire;

use App\Models\Donorcollectionissuetasklog;
use App\Models\EquipmentIssueTaskMappingLogs;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class DonorCollectionIssueLoglistTable extends LivewireTableComponent
{
    //protected $model = Donorcollectionissuetasklog::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('Visit ID', 'visit_id'),
            Column::make('Donor Id', 'donor.donorID')->format(function($value, $column, $row) {
                return $value;
            }),
            Column::make('Collection Exception', 'issueCollectionException.issue_collection_exception_name'),
            Column::make('Manifest ID', 'manifest_id'),
            Column::make('Test Type', 'test_type'),
            Column::make('Status', 'status')->format(function($value){
                if($value == 1){
                    return 'Complete';
                }
                elseif($value == 2){
                    return 'Not Complete';
                }
                else{
                    return '--';
                }
            }),
            //Column::make('Equipment', 'equipment.name'),
            Column::make('Created At', 'created_at')
                ->sortable(),
        ];
    }

    public function builder(): Builder
    {
        // First query with eager loading for Donorcollectionissuetasklog model
        $donorCollectionIssueLogs = Donorcollectionissuetasklog::with([
            'issueCollectionException',
            'task',
            'donor'
        ])
        ->orderBy('donor_collection_issue_task_log.id', 'desc');  // Order by ID

        // Second query with eager loading for EquipmentIssueTaskMappingLogs model
        $equipmentIssueTaskMappingLogs = EquipmentIssueTaskMappingLogs::with([
            'task',
            'form',
            'equipment'  // Only eager load 'equipment' here
        ])
        ->orderBy('equipment_issue_task_mapping_log.created_at', 'desc');  // Order by creation date

        // Combine both queries (using union here)
        $combinedResultsQuery = $donorCollectionIssueLogs->union($equipmentIssueTaskMappingLogs);

        // Return the combined query builder for Livewire to handle
        return $combinedResultsQuery;
    }

    public function rowView(): string
    {
        return 'livewire-tables.rows.donor_collection_issue_loglist_table';
    }
}
