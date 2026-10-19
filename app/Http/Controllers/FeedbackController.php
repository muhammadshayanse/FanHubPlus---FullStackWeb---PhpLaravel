<?php

namespace App\Http\Controllers;

use App\Rules\StrictEmailAddress;
use App\Models\Feedback;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function redirectLegacy(): RedirectResponse
    {
        return redirect()->route('contact.create', [], 301);
    }

    public function mine(Request $request): View
    {
        if (! auth()->check()) {
            return view('feedback.mine', ['messages' => null]);
        }

        $messages = Feedback::where('user_id', auth()->id())
            ->when($request->integer('feedback'), fn ($query, $id) => $query->whereKey($id))
            ->latest()->paginate(15)->withQueryString();

        return view('feedback.mine', compact('messages'));
    }

    public function create(Request $request): View
    {
        // Never render cached/private tracking results for a signed-out visitor.
        $trackingReference = auth()->check() ? session('feedback_tracking_reference') : null;
        $feedback = $trackingReference
            ? Feedback::where('reference_code', strtoupper($trackingReference))->get()
            : collect();
        $searched = filled($trackingReference);

        return view('feedback.create', compact('feedback', 'searched', 'trackingReference'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'    => [Rule::requiredIf(! auth()->check()), 'nullable', 'string', 'max:100'],
            'email'   => [Rule::requiredIf(! auth()->check()), 'nullable', new StrictEmailAddress, 'max:255'],
            'topic'   => ['required', 'string', Rule::in(['general_question', 'account_access', 'technical_issue', 'privacy', 'partnership', 'other'])],
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'context_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $data['channel'] = 'contact';
        $data['type'] = 'general';

        $data['user_id'] = auth()->id();

        // Fill name/email from auth user if logged in
        if (auth()->check()) {
            $data['name']  = $data['name']  ?? auth()->user()->name;
            $data['email'] = $data['email'] ?? auth()->user()->email;
        }

        $feedback = Feedback::create($data);

        $type = 'contact message';
        SiteNotifications::notifyAdmins(
            'New '.$type,
            ($feedback->name ?: 'A visitor').' sent "'.$feedback->subject.'" (ref '.$feedback->reference_code.').',
            route('admin.feedback.show', $feedback),
            'feedback',
            auth()->id(),
            [
                'actor_id' => $feedback->user_id,
                'actor_name' => $feedback->name ?: 'Visitor',
                'actor_email' => $feedback->email ?: '',
                'actor_avatar' => $feedback->user?->avatarUrl() ?? asset('images/fanhub-avatar.svg'),
                'heading' => $feedback->subject,
                'reference' => $feedback->reference_code,
                'occurred_at' => $feedback->created_at?->toIso8601String(),
            ],
        );

        return redirect()->to(route('contact.create').'#track-request')
            ->with('success', 'Thank you! Your message has been submitted.')
            ->with('feedback_reference', $feedback->reference_code)
            ->with('feedback_tracking_reference', $feedback->reference_code);
    }

    public function status(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->to(route('contact.create').'#track-request');
        }

        $request->merge(['query' => strtoupper(trim((string) $request->input('query')))]);
        $data = $request->validate([
            'query' => ['required', 'alpha_num', 'size:8'],
        ]);

        // The reference code is an unguessable credential; email alone is not.
        return redirect()->to(route('contact.create').'#track-request')
            ->with('feedback_tracking_reference', $data['query']);
    }
}
