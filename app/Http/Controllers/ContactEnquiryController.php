<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiryConfirmation;
use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContactEnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'message' => ['required', 'string', 'max:5000'],
                'type' => ['nullable', Rule::in([
                    ContactEnquiry::TYPE_ABOUT,
                    ContactEnquiry::TYPE_FEEDBACK,
                    ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
                    ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT,
                ])],
                'cf-turnstile-response' => [
                    'bail',
                    'required',
                    'string',
                    'max:2048',
                    function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                        $siteKey = config('services.turnstile.site_key');
                        $secretKey = config('services.turnstile.secret_key');

                        if (! is_string($siteKey) || $siteKey === '' || ! is_string($secretKey) || $secretKey === '') {
                            $fail('Security verification is not configured. Please try again later.');

                            return;
                        }

                        try {
                            $response = Http::asForm()
                                ->timeout(5)
                                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                                    'secret' => $secretKey,
                                    'response' => $value,
                                    'remoteip' => $request->ip(),
                                ]);
                        } catch (ConnectionException $exception) {
                            $fail('Security verification is temporarily unavailable. Please try again.');

                            return;
                        }

                        if (! $response->successful() || $response->json('success') !== true) {
                            $fail('Please complete the security verification and try again.');
                        }
                    },
                ],
            ]);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo($this->contactRedirectUrl($request));
        }

        $type = $data['type'] ?? ContactEnquiry::TYPE_ABOUT;

        $enquiry = ContactEnquiry::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'type' => $type,
            'status' => ContactEnquiry::STATUS_NEW,
        ]);

        $adminEmail = (string) config('mail.contact_admin_address');

        Mail::to($adminEmail)->send(new ContactEnquiryReceived($enquiry));
        Mail::to($enquiry->email, $enquiry->name)->send(new ContactEnquiryConfirmation($enquiry));

        if ($type === 'feedback') {
            return redirect()
                ->route('feedback')
                ->withFragment('feedback-form')
                ->with('status', 'Thanks — your feedback helps us improve Force4Good.');
        }

        return back()
            ->withFragment('contact')
            ->with('status', 'Thanks — we will be in touch soon.');
    }

    private function contactRedirectUrl(Request $request): string
    {
        if ($request->string('type')->toString() === 'feedback') {
            return route('feedback').'#feedback-form';
        }

        return url()->previous().'#contact';
    }
}
