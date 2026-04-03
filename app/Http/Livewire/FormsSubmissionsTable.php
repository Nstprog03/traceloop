<?php

namespace App\Http\Livewire;

use App\Models\Forms;
use App\Models\FormSubmission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class FormsSubmissionsTable extends LivewireTableComponent
{
    protected $model = Forms::class;

    public bool $showButtonOnHeader = true;

    public string $buttonComponent = 'forms.components.add_button';

    protected $listeners = ['render' => '$refresh', 'resetPage'];

    public $formNameFilter;
    public $formIdFilter;
    public $createdAtFilter;

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);

        $this->setThAttributes(function (Column $column) {
            if ($column->isField('id')) {
                return [
                    'class' => 'text-center',
                ];
            }

            return [];
        });

        $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
            if ($columnIndex == '4') {
                return [
                    'class' => 'text-center',
                ];
            }

            return [];
        });
    }

    public function mount()
    {
        $this->formNameFilter = '';
        $this->formIdFilter = '';
        $this->createdAtFilter = '';
    }

    public function updated($name, $value): void
    {
        // This method will be called when any property is updated
        $this->resetPage(); // Reset pagination on filter change
    }

    public function render(): Builder
    {
        $submissions = FormSubmission::query()
            ->select('form_submissions.*', 'forms.form_name as form_name', 'forms.form_id as form_id') // Alias the form_name field
            ->join('forms', 'form_submissions.form_id', '=', 'forms.id')
            ->when($this->formNameFilter, function ($query) {
                $query->where('forms.form_name', 'like', '%' . $this->formNameFilter . '%');
            })
            ->when($this->formIdFilter, function ($query) {
                $query->where('forms.form_id', $this->formIdFilter);
            })
            ->when($this->createdAtFilter, function ($query) {
                $query->whereDate('form_submissions.created_at', '>=', $this->createdAtFilter);
            })->get();

        return view('forms.components.forms-submissions-table', [
            'submissions' => $submissions,
        ]);
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make(__('messages.form.name'), 'form_name'),
            Column::make(__('messages.form.id'), 'form_id'),
            Column::make(__('messages.form.submitted_date'), 'created_at'),
            Column::make(__('messages.common.action'), 'id')->view('forms.submissions.components.action'),
        ];
    }
}
