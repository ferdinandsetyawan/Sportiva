<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $feedbacks = Feedback::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.feedbacks.index', compact('feedbacks'));
    }

    public function create(): View
    {
        return view('customer.feedbacks.create');
    }

    public function store(StoreFeedbackRequest $request): RedirectResponse
    {
        Feedback::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'status'  => 'pending',
        ]);

        return redirect()
            ->route('customer.feedbacks.index')
            ->with('success', __('feedback.created_success'));
    }

    public function edit(Request $request, Feedback $feedback): View
    {
        abort_if($feedback->user_id !== $request->user()->id, 403);

        return view('customer.feedbacks.edit', compact('feedback'));
    }

    public function update(StoreFeedbackRequest $request, Feedback $feedback): RedirectResponse
    {
        abort_if($feedback->user_id !== $request->user()->id, 403);

        $feedback->update([
            ...$request->validated(),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.feedbacks.index')
            ->with('success', __('feedback.updated_success'));
    }

    public function destroy(Request $request, Feedback $feedback): RedirectResponse
    {
        abort_if($feedback->user_id !== $request->user()->id, 403);

        $feedback->delete();

        return redirect()
            ->route('customer.feedbacks.index')
            ->with('success', __('feedback.deleted_success'));
    }
}