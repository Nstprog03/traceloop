<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateQuestionCategoryRequest;
use App\Http\Requests\UpdateQuestionCategoryRequest;
use App\Models\QuestionCategory;
use App\Repositories\QuestionCategoryRepository;
use Flash;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class QuestionCategoryController extends AppBaseController
{
    /** @var QuestionCategoryRepository */
    private $questionCategoryRepository;

    public function __construct(QuestionCategoryRepository $questionCategoryRepo)
    {
        $this->questionCategoryRepository = $questionCategoryRepo;
    }

    /**
     * Display a listing of the QuestionCategory.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('question-categories.index');
    }

    /**
     * Show the form for creating a new QuestionCategory.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $status = $this->questionCategoryRepository->getStatus();
        $next_sequence = $this->questionCategoryRepository->getNextSequence();
        
        return view('question-categories.create', compact('status', 'next_sequence'));
    }

    /**
     * Store a newly created QuestionCategory in storage.
     *
     * @param  CreateQuestionCategoryRequest  $request
     * @return Application|Redirector|RedirectResponse
     */
    public function store(CreateQuestionCategoryRequest $request)
    {
        $input = $request->all();
        $this->questionCategoryRepository->store($input);

        Flash::success(__('messages.flash.question_create'));

        return redirect(route('question-categories.index'));
    }

    /**
     * @param  QuestionCategory  $question_category
     * @return Application|Factory|View
     */
    public function show(QuestionCategory $question_category)
    {
        $question_category = QuestionCategory::findOrFail($question_category['id']);

        return view('question-categories.show', compact('question_category'));
    }

    /**
     * Show the form for editing the specified QuestionCategory.
     *
     * @param  QuestionCategory  $question_category
     * @return Application|Factory|View
     */
    public function edit(QuestionCategory $question_category)
    {
        $status = $this->questionCategoryRepository->getStatus();
        $next_sequence = $this->questionCategoryRepository->getNextSequence();

        return view('question-categories.edit', compact('question_category', 'status', 'next_sequence'));
    }

    /**
     * Update the specified QuestionCategory in storage.
     *
     * @param  UpdateQuestionCategoryRequest  $request
     * @param  QuestionCategory  $question_category
     * @return Application|RedirectResponse|Redirector
     */
    public function update(UpdateQuestionCategoryRequest $request, QuestionCategory $question_category)
    {
        $this->questionCategoryRepository->update($request->all(), $question_category->id);

        Flash::success(__('messages.flash.question_update'));

        return redirect(route('question-categories.index'));
    }

    /**
     * Remove the specified QuestionCategory from storage.
     *
     * @param  QuestionCategory  $question_category
     * @return JsonResponse
     */
    public function destroy(QuestionCategory $question_category)
    {
        $question_category->delete();

        return $this->sendSuccess(__('messages.flash.question_delete'));
    }
}
