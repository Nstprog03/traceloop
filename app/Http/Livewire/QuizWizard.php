<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Donor;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\Submition;
use App\Models\ScreeningVisitor;
use App\Models\QueueStatus;

class QuizWizard extends Component
{  
    public $donorId;
    public $donor;

    public $data;
    public $question_count;
    public $answers = [];
    public $slug;
    public $index;
    public $question;
    public $isQuizStart;
    public $isCompleted;
    public $status;
    public $screening_visitor;
 
    protected $rules = [
        'answers.*.question_id' => 'required',
        'answers.*.input' => 'required|string',
    ];
 
    protected $listeners = ['donorIdPost', 'updateAnswer'];
 
    public function donorIdPost($id)
    {
        $this->donor = Donor::with(['screening_visitor' => function($q){
            return $q->where('slug', $this->slug)->whereDate('visit_datetime', date('Y-m-d'));
        }])->find($id);

        $this->donorId = $id;
    }

    public function updateAnswer($index, $value)
    {
        if(isset($this->answers[$index]['input'])) {
            $this->answers[$index]['input'] = '-';
            $this->answers[$index]['form_content'] = $value;   
        }
        
        $this->validate();
        return true;
    }

    public function mount()
    {   
        $query = Question::with(['category', 'fields','fields.form'])->whereHas('category', function($q) {
            return $q->where('slug', $this->slug);
        })->where('status', 'active')->orderBy('sequence');
        
        $this->question_count = $query->count();
        
        $this->data = $query->get();

    }

    public function loadNext() {
        $this->index = $this->screening_visitor ? $this->screening_visitor->current_index + 1 : 0;
        $this->status = 2; // Inprogress
        if($this->index >= $this->question_count) {
            $this->endQuiz();
        } else {        
            $this->question = $this->data ? $this->data->get($this->index) : null;
            if( $this->question  ) {
    
                $this->answers = $this->question ? $this->question->fields()->select(['id','question_id',\DB::raw('"" as input')])->get()->toArray() : [];
            }
        }
    }

    public function startQuiz() {
        // donor_id
        $this->createScreeningVisitorIfNotExists();
        $this->isQuizStart = true;
        $this->loadNext();
    }

    public function createScreeningVisitorIfNotExists() {
        // donor_id
        if($this->donor) {

            $this->screening_visitor = ScreeningVisitor::where('slug', $this->slug)
            ->where('donor_id', $this->donorId)
            ->whereDate('visit_datetime', date('Y-m-d'))
            ->first(); 
            
            if(!$this->screening_visitor) {
                $visitId = generateVisitId();
                $this->screening_visitor = ScreeningVisitor::create([
                    'donor_id'          =>  $this->donorId,
                    'visitId'           =>  $visitId,
                    'visit_datetime'    =>  date('Y-m-d h:i:s'),
                    'status'            =>  1,
                    'current_index'     =>  -1,
                    'slug'              =>  $this->slug,
                ]);
                if($queueStatus = getQueueStatus($visitId)) {
                    $queueStatus->stage = $this->slug;
                    $queueStatus->status = queuePendingStage($this->slug);
                    $queueStatus->save();
                }
            }
        }
    }

    public function endQuiz() {
        $this->status = 3; // Complete
        $this->isQuizStart = false;
        $this->isCompleted = true;
        $this->question = null;
        $this->data = [];
        if($this->screening_visitor) {
            $this->screening_visitor->update([
                'status' => $this->status, 
                'current_index' => $this->index,
            ]);
            $visitId = $this->screening_visitor->visitId;
            if($queueStatus = getQueueStatus($visitId)) {
                $queueStatus->stage = $this->slug;
                $queueStatus->status = queueCompleteStage( $this->slug ); //Complete
                $queueStatus->save();
            }
        }
    }

    public function save()
    {
        $this->validate();

        $this->submit();

        $this->loadNext();    
        
    }

    public function submit() {        
        foreach($this->answers as $answer) {
            if($this->question && $this->screening_visitor) {
                $submition = Submition::updateOrCreate([
                    'question_id'           =>  $this->question->id,
                    'field_id'              =>  $answer['id'],
                    'screening_visitor_id'  =>  $this->screening_visitor->id,
                ], [
                    'input'         =>  isset($answer['input']) ? $answer['input'] : null,
                    'form_content'  =>  isset($answer['form_content']) ? $answer['form_content'] : null,
                ]);    
            }
        }
        if($this->screening_visitor) {
            $this->screening_visitor->update([
                'status' => $this->status, 
                'current_index' => $this->index,
            ]);
            if($queueStatus = getQueueStatus($this->screening_visitor->visitId)) {
                $queueStatus->stage = $this->slug;
                $queueStatus->status = queueInprogressStage( $this->slug ); //Complete
                $queueStatus->save();
            }
        }
    }

    public function render()
    {
        return view('fronts.survey.components.quiz-wizard');
    }
}
