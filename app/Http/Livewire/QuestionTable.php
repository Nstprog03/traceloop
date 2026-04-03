<?php

namespace App\Http\Livewire;

use App\Models\Question;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class QuestionTable extends LivewireTableComponent
{
    protected $model = Question::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'questions.components.add_button';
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
            Column::make(__('messages.question.question'), 'question')->searchable()->sortable(),
            Column::make(__('messages.question.type'), 'type')->searchable()->sortable(),
            Column::make(__('messages.question_category.sequence'), 'sequence')->searchable()->sortable(),
            Column::make(__('messages.question.category_id'), 'category.name')->searchable()->sortable(),
            Column::make(__('messages.question.note'), 'note')->searchable()->sortable(),
            Column::make(__('messages.common.status'), 'status')->view('questions.components.status')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('questions.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return Question::select('questions.*');
    }
}
