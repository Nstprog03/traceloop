<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Question;
use App\Repositories\QuestionRepository;
use Flash;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class QuestionController extends AppBaseController
{
    /** @var QuestionRepository */
    private $questionRepository;

    public function __construct(QuestionRepository $questionRepo)
    {
        $this->questionRepository = $questionRepo;
    }

    /**
     * Display a listing of the Question.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('questions.index');
    }

    /**
     * Show the form for creating a new Question.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $status = $this->questionRepository->getStatus();
        $categories = $this->questionRepository->getCategories();
        $forms = $this->questionRepository->getForms();
        $types = $this->questionRepository->getTypes();
        $next_sequence = $this->questionRepository->getNextSequence();
        

        return view('questions.create', compact('status', 'categories', 'types', 'next_sequence', 'forms'));
    }

    /**
     * Store a newly created Question in storage.
     *
     * @param  CreateQuestionRequest  $request
     * @return Application|Redirector|RedirectResponse
     */
    public function store(CreateQuestionRequest $request)
    {
        $input = $request->all();
        $this->questionRepository->store($input);

        Flash::success(__('messages.flash.question_create'));

        return redirect(route('questions.index'));
    }

    /**
     * @param  Question  $question
     * @return Application|Factory|View
     */
    public function show(Question $question)
    {
        $question = Question::findOrFail($question['id']);

        return view('questions.show', compact('question'));
    }

    /**
     * Show the form for editing the specified Question.
     *
     * @param  Question  $question
     * @return Application|Factory|View
     */
    public function edit(Question $question)
    {
        $status = $this->questionRepository->getStatus();
        $categories = $this->questionRepository->getCategories();
        $forms = $this->questionRepository->getForms();
        $types = $this->questionRepository->getTypes();
        $next_sequence = $this->questionRepository->getNextSequence();

        return view('questions.edit', compact('question', 'status', 'categories', 'types', 'next_sequence', 'forms'));
    }

    /**
     * Update the specified Question in storage.
     *
     * @param  UpdateQuestionRequest  $request
     * @param  Question  $question
     * @return Application|RedirectResponse|Redirector
     */
    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $this->questionRepository->update($request->all(), $question->id);

        Flash::success(__('messages.flash.question_update'));

        return redirect(route('questions.index'));
    }

    /**
     * Remove the specified Question from storage.
     *
     * @param  Question  $question
     * @return JsonResponse
     */
    public function destroy(Question $question)
    {
        $question->delete();

        return $this->sendSuccess(__('messages.flash.question_delete'));
    }
}
