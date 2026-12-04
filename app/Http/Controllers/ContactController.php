<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactStoreRequest;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Handle public contact form submission.
     */
    public function store(ContactStoreRequest $request, ContactService $contactService): RedirectResponse
    {
        $contactService->createMessage(
            $request->validated(),
            $request->ip()
        );

        $targetUrl = strtok(url()->previous(), '#') . '#contact';

        return redirect()->to($targetUrl)
            ->with('contact_success', 'Thank you! Your message has been received. I will review it and get back to you shortly.');
    }
}
