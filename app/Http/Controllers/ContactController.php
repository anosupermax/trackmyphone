<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $redirect = redirect()->to(route('contact'))->withFragment('contact-form');

        if ($request->filled('website')) {
            return $redirect->with('status', $this->successMessage());
        }

        $data = $request->validated();

        try {
            Mail::to(config('tracking.support_email'))->send(new ContactMessageMail(
                senderName: $data['name'],
                senderEmail: $data['email'],
                subjectLine: $data['subject'],
                messageBody: $data['message'],
            ));
        } catch (Throwable $exception) {
            report($exception);

            return $redirect
                ->withInput($request->except('website'))
                ->with('error', 'Sorry, we could not send your message right now. Please try again or email '.config('tracking.support_email').' directly.');
        }

        return $redirect->with('status', $this->successMessage());
    }

    private function successMessage(): string
    {
        return 'Thanks for reaching out! Our support team will reply within one business day.';
    }
}
