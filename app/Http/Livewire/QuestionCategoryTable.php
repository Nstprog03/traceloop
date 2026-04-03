<?php

namespace App\Http\Livewire;

use App\Models\QuestionCategory;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class QuestionCategoryTable extends LivewireTableComponent
{
    protected $model = QuestionCategory::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'question-categories.components.add_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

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

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make(__('messages.question_category.name'), 'name')->searchable()->sortable(),
            Column::make(__('messages.question_category.sequence'), 'sequence')->searchable()->sortable(),
            Column::make(__('messages.common.status'), 'status')->view('question-categories.components.status')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('question-categories.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return QuestionCategory::select('*');
    }
}
