<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::with("user")->latest();

        if($request->filled("status") && in_array($request->status, ['pending', 'approved', 'rejected'], true))
            {
                $query->where("status", $reuqest->status);
            }

        if($reuqest->filled("q"))
            {
                $term = $request->string('q')->trim();
                $query->where(function ($q) use ($term)
                {
                $q->where('subject', 'like', "%{$term}%")
                  ->orWhere('message', 'like', "%{$term}%");
                });
            }

        $feedback = $query->paginate(10)->withQueryString();

        $summary = [
            "total"    => Feedback::count(),
            "pending"  => Feedback::where("status", "pending")->count(),
            "approved" => Feedback::where("status", "approved")->count(),
            "avg"      => round((float) Feedback::avg("rating"), 1),
        ];

        return view("admin.feedback.index", compact('feedback', "summary"));
    }

    public function update(ModerateFeedbackRequest $request, Feedback $feedback): RedirectResponse
    {
        $feedback->update($request->validated());
        return back()->with("success", __("feedback.moderated_success"));
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with("success", __("feedback.deleted_success"));
    }
}