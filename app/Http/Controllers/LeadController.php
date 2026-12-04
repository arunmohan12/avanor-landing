<?php

namespace App\Http\Controllers\Api;

namespace App\Http\Controllers;

use App\Http\Resources\LeadResource;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Jobs\SyncLeadToGoogleSheets;
use Illuminate\Validation\Rule;
use App\Services\ThankYouPageService;

class LeadController extends Controller
{
    public function show(Lead $lead): LeadResource
    {
        $lead->load([
            'developer:id,name',
            'property:id,name',
        ]);

        return new LeadResource($lead);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => [
                'nullable',
                'exists:properties,id',
            ],

            'developer_id' => [
                'nullable',
                'exists:developers,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
                'unique:leads,phone',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:leads,email',
            ],

            'budget' => [
                'nullable',
                'string',
                'max:255',
            ],

            'source' => [
                'nullable',
                'string',
                'max:100',
            ],
            'message' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'utm_source' => ['nullable', 'string', 'max:255'],
            'utm_medium' => ['nullable', 'string', 'max:255'],
            'utm_campaign' => ['nullable', 'string', 'max:255'],
            'utm_content' => ['nullable', 'string', 'max:255'],
            'utm_term' => ['nullable', 'string', 'max:255'],

            'gclid' => ['nullable', 'string', 'max:255'],
            'fbclid' => ['nullable', 'string', 'max:255'],

            'page_url' => ['nullable', 'string', 'max:1000'],

        ], [
            'phone.unique' => 'This mobile number has already been registered with us.',
            'email.unique' => 'This email address has already been registered with us.',
        ]);

        Lead::create($validated);

        return back()->with(
            'lead_success',
            'Thank you. Our property advisor will contact you shortly.'
        );
    }

    public function storeLanding(Request $request)
    {
        $validated = $request->validate([
            'property_id' => [
                'nullable',
                'exists:properties,id',
            ],

            'developer_id' => [
                'nullable',
                'exists:developers,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
                'unique:leads,phone',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:leads,email',
            ],

            'budget' => [
                'nullable',
                'string',
                'max:255',
            ],

            'source' => [
                'nullable',
                'string',
                'max:100',
            ],

            'message' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'utm_source' => ['nullable', 'string', 'max:255'],
            'utm_medium' => ['nullable', 'string', 'max:255'],
            'utm_campaign' => ['nullable', 'string', 'max:255'],
            'utm_content' => ['nullable', 'string', 'max:255'],
            'utm_term' => ['nullable', 'string', 'max:255'],

            'gclid' => ['nullable', 'string', 'max:255'],
            'fbclid' => ['nullable', 'string', 'max:255'],

            'page_url' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'phone.unique' => 'This mobile number has already been registered with us.',

            'email.unique' => 'This email address has already been registered with us.',
        ]);

        Lead::create($validated);

        return redirect()
            ->route('landing.thank-you');
    }

    
public function storeLandingV2(Request $request)
{
Log::info('Landing page lead form submitted', [
    'name' => $request->input('name'),
    'phone' => $request->input('phone'),
    'email' => $request->input('email'),
    'bedroom_type' => $request->input('bedroom_type'),
    'source' => $request->input('source'),
    'ag' => $request->input('ag'),
    'url' => $request->input('page_url') ?? $request->fullUrl(),
    'time' => now()->toDateTimeString(),
]);

    $validated = $request->validate([
        'property_id' => [
            'nullable',
            'exists:properties,id',
        ],

        'developer_id' => [
            'nullable',
            'exists:developers,id',
        ],

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'phone' => [
            'required',
            'string',
            'max:30',
            'regex:/^\+\d{6,29}$/',
        ],

        'email' => [
            'required',
            'email',
            'max:255',
        ],

        'bedroom_type' => [
            'required',
            'string',
            'max:255',
        ],

        'interested_in' => [
            'nullable',
            'string',
            \Illuminate\Validation\Rule::in([
                'Address Tierra',
                'Palace Ostra',
                'Mareva',
                'Not sure',
                'Townhouse',
                'Villa',
                'Not sure yet',
            ]),
        ],

        'budget' => [
            'nullable',
            'string',
            'max:255',
        ],

        'source' => [
            'nullable',
            'string',
            'max:100',
        ],

        'message' => [
            'nullable',
            'string',
            'max:2000',
        ],

        'utm_source' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_medium' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_campaign' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_content' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_term' => [
            'nullable',
            'string',
            'max:255',
        ],

        'gclid' => [
            'nullable',
            'string',
            'max:255',
        ],

        'fbclid' => [
            'nullable',
            'string',
            'max:255',
        ],

        'page_url' => [
            'nullable',
            'string',
            'max:1000',
        ],
    ], [
        'phone.required' => 'Please enter your mobile number.',
        'phone.regex' => 'Please enter a valid mobile number.',
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address.',
    ]);

    // Restore campaign tracking values from the session.
    foreach ([
        'gclid',
        'utm_source',
        'utm_medium',
        'utm_campaign',
    ] as $parameter) {
        $validated[$parameter] = $request->session()->get(
            "campaign.$parameter"
        );
    }

    // Select the correct thank-you page based on the lead source.
$thankYouView = app(\App\Services\ThankYouPageService::class)
    ->selectView(
        isset($validated['property_id'])
            ? (int) $validated['property_id']
            : null
    );

// Reusable thank-you response for AJAX and normal form submissions.
$thankYouResponse = function () use (
    $request,
    $thankYouView,
    $validated
) {
    $redirectUrl = route('landing.thank-you');

    // AJAX requests receive JSON instead of an HTTP redirect.
    if ($request->expectsJson()) {

        $request->session()->flash('thank_you_view', $thankYouView);
        $request->session()->flash('lead_email', $validated['email'] ?? null);
        $request->session()->flash('lead_phone', $validated['phone'] ?? null);

        return response()->json([
            'redirect' => $redirectUrl,
        ]);
    }

    // Preserve existing behaviour for normal form submissions.
    return redirect()
        ->route('landing.thank-you')
        ->with([
            'thank_you_view' => $thankYouView,
            'lead_email' => $validated['email'] ?? null,
            'lead_phone' => $validated['phone'] ?? null,
        ]);
};
    

    $interestedIn = $validated['interested_in'] ?? null;
$purchaseTimeline = $validated['message'] ?? null;
    // Prevent duplicate enquiries for the same property.
    $phone = trim($validated['phone']);
    $email = mb_strtolower(trim($validated['email']));

    $duplicateExists = Lead::query()
        ->where('property_id', $validated['property_id'] ?? null)
        ->where(function ($query) use ($phone, $email) {
            $query->where('phone', $phone)
                ->orWhereRaw('LOWER(email) = ?', [$email]);
        })
        ->exists();

    if ($duplicateExists) {
        return back()
            ->withInput()
            ->withErrors([
                'email' => 'You have already enquired about this property. Our team will contact you soon.',
            ]);
    }

    // Attempt 1: Save the lead to the database.
    try {
        $lead = Lead::create($validated);

        
    } catch (\Throwable $exception) {
        Log::error('Lead database insert failed.', [
            'error' => $exception->getMessage(),
            'environment' => app()->environment(),
        ]);

        app(\App\Services\ErrorAlertService::class)->send(
            'Lead database insertion failed',
            'A landing-page enquiry could not be saved to the database.',
            [
                'name' => $validated['name'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'bedroom_type' => $validated['bedroom_type'] ?? null,
                'page_url' => $validated['page_url'] ?? null,
                'ip_address' => $request->ip(),
                'error' => $exception->getMessage(),
                'timestamp' => now()->toDateTimeString(),
                'environment' => app()->environment(),
                'route' => $request->path(),
            ]
        );

return $thankYouResponse();
    }

    // Attempt 2: Queue the Google Sheets synchronization.
    try {
        SyncLeadToGoogleSheets::dispatch(
            $lead->id,
            $request->ip(),
            $interestedIn,
            $purchaseTimeline
        )->onQueue('default');

    } catch (\Throwable $exception) {
        Log::error('Failed to queue Google Sheets lead sync.', [
            'lead_id' => $lead->id,
            'error' => $exception->getMessage(),
        ]);

        app(\App\Services\ErrorAlertService::class)->send(
            'Google Sheets sync could not be queued',
            'A lead was saved, but Laravel could not queue its Google Sheets synchronization.',
            [
                'lead_id' => $lead->id,
                'name' => $lead->name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'bedroom_type' => $lead->bedroom_type,
                'page_url' => $validated['page_url'] ?? null,
                'ip_address' => $request->ip(),
                'error' => $exception->getMessage(),
                'timestamp' => now()->toDateTimeString(),
                'environment' => app()->environment(),
            ]
        );

        return $thankYouResponse();
    }

    // Trigger the internal lead notification.
    try {
        Http::withHeaders([
            'X-Internal-Secret' => config('services.internal.secret'),
        ])->post(
            rtrim(config('services.avanor_api_url'), '/')
                . "/internal/leads/{$lead->id}/notify"
        )->throw();

    } catch (\Throwable $exception) {
        Log::error('Failed to trigger lead notification.', [
            'lead_id' => $lead->id,
            'error' => $exception->getMessage(),
        ]);
    }



return $thankYouResponse();
}


    public function storeAldarEnquiry(Request $request)
{
    Log::info('The Grounds enquiry form submitted', [
        'name' => $request->input('name'),
        'phone' => $request->input('phone'),
        'email' => $request->input('email'),
        'interested_in' => $request->input('interested_in'),
        'bedroom_type' => $request->input('bedroom_type'),
        'budget' => $request->input('budget'),
        'purchase_timeline' => $request->input('purchase_timeline'),
        'page_url' => $request->input('page_url'),
        'time' => now()->toDateTimeString(),
    ]);

    /*
    |--------------------------------------------------------------------------
    | Normalize phone input before validation
    |--------------------------------------------------------------------------
    */

    $phoneInput = preg_replace(
        '/[\s().-]+/',
        '',
        (string) $request->input('phone')
    );

    $request->merge([
        'phone' => $phoneInput,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Validate enquiry
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([

        'property_id' => [
            'required',
            'exists:properties,id',
        ],

        'developer_id' => [
            'nullable',
            'exists:developers,id',
        ],

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'phone' => [
            'required',
            'string',
            'regex:/^(?:(?:\+971|00971|0))?5\d{8}$/',
        ],

        'email' => [
            'required',
            'email',
            'max:255',
        ],

        'interested_in' => [
            'required',
            \Illuminate\Validation\Rule::in([
                'Home buyer',
                'Investor',
                'Real estate agent',
            ]),
        ],

        'bedroom_type' => [
            'required',
            \Illuminate\Validation\Rule::in([
                '3-bed townhouse',
                '4-bed townhouse',
                '4-bed twin villa',
                '3-bed standalone villa',
                '4-bed standalone villa',
                'Not sure yet',
            ]),
        ],

        'budget' => [
            'required',
            \Illuminate\Validation\Rule::in([
                'Under AED 3M',
                'AED 3–4M',
                'AED 4–5M',
                'AED 5M+',
            ]),
        ],

        'purchase_timeline' => [
            'required',
            \Illuminate\Validation\Rule::in([
                'Ready to book at launch',
                'Within 3 months',
                'Just exploring',
            ]),
        ],

        'source' => [
            'nullable',
            'string',
            'max:100',
        ],

        'page_url' => [
            'nullable',
            'string',
            'max:1000',
        ],

        'message' => [
            'nullable',
            'string',
            'max:2000',
        ],

        'utm_source' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_medium' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_campaign' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_content' => [
            'nullable',
            'string',
            'max:255',
        ],

        'utm_term' => [
            'nullable',
            'string',
            'max:255',
        ],

        'gclid' => [
            'nullable',
            'string',
            'max:255',
        ],

        'fbclid' => [
            'nullable',
            'string',
            'max:255',
        ],

    ], [

        'name.required' => 'Please enter your name.',

        'phone.required' => 'Please enter a valid UAE mobile number, for example 50 123 4567.',
        'phone.regex' => 'Please enter a valid UAE mobile number, for example 50 123 4567.',

        'email.required' => 'Please enter a valid email address.',
        'email.email' => 'Please enter a valid email address.',

        'interested_in.required' => 'Please choose an option.',
        'interested_in.in' => 'Please choose an option.',

        'bedroom_type.required' => 'Please choose an option.',
        'bedroom_type.in' => 'Please choose an option.',

        'budget.required' => 'Please choose an option.',
        'budget.in' => 'Please choose an option.',

        'purchase_timeline.required' => 'Please choose an option.',
        'purchase_timeline.in' => 'Please choose an option.',

    ]);

    /*
    |--------------------------------------------------------------------------
    | Normalize UAE phone number to +971 format
    |--------------------------------------------------------------------------
    */

    $phone = $validated['phone'];

    if (str_starts_with($phone, '00971')) {

        $phone = '+' . substr($phone, 2);

    } elseif (str_starts_with($phone, '0')) {

        $phone = '+971' . substr($phone, 1);

    } elseif (!str_starts_with($phone, '+971')) {

        $phone = '+971' . $phone;

    }

    $validated['phone'] = $phone;

    /*
    |--------------------------------------------------------------------------
    | Normalize email
    |--------------------------------------------------------------------------
    */

    $email = mb_strtolower(trim($validated['email']));

    $validated['email'] = $email;

    /*
    |--------------------------------------------------------------------------
    | Campaign tracking
    |--------------------------------------------------------------------------
    */

    foreach (
        [
            'gclid',
            'utm_source',
            'utm_medium',
            'utm_campaign',
        ] as $parameter
    ) {

        $validated[$parameter] = $request->session()->get(
            "campaign.$parameter",
            $validated[$parameter] ?? null
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Extract Purchase Timeline for Google Sheets only
    |--------------------------------------------------------------------------
    */

    $purchaseTimeline = $validated['purchase_timeline'];

    unset($validated['purchase_timeline']);

    /*
    |--------------------------------------------------------------------------
    | Duplicate enquiry check
    |--------------------------------------------------------------------------
    */

    $duplicateExists = Lead::query()
        ->where('property_id', $validated['property_id'])
        ->where(function ($query) use ($phone, $email) {

            $query->where('phone', $phone)
                ->orWhereRaw('LOWER(email) = ?', [$email]);

        })
        ->exists();

    if ($duplicateExists) {

        return back()
            ->withInput()
            ->withErrors([
                'email' => 'You have already enquired about this property. Our team will contact you soon.',
            ]);

    }

    /*
    |--------------------------------------------------------------------------
    | Save lead to database
    |--------------------------------------------------------------------------
    |
    | purchase_timeline is excluded.
    |
    */

    try {

        $lead = Lead::create($validated);

    } catch (\Throwable $exception) {

        Log::error('The Grounds enquiry database insert failed', [
            'error' => $exception->getMessage(),
            'environment' => app()->environment(),
        ]);

        app(\App\Services\ErrorAlertService::class)->send(
            'The Grounds enquiry database insertion failed',
            'A The Grounds enquiry could not be saved.',
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'property_id' => $validated['property_id'],
                'page_url' => $validated['page_url'] ?? null,
                'error' => $exception->getMessage(),
            ]
        );

        return back()
            ->withInput()
            ->withErrors([
                'form' => 'We could not submit your enquiry right now. Please try again shortly.',
            ]);

    }

    /*
    |--------------------------------------------------------------------------
    | Google Sheets synchronization
    |--------------------------------------------------------------------------
    |
    | Purchase Timeline is passed separately.
    | It is not stored in the leads database.
    |
    */

    try {

        SyncLeadToGoogleSheets::dispatch(
            $lead->id,
            $request->ip(),
            $validated['interested_in'],
            $purchaseTimeline
        )->onQueue('default');

    } catch (\Throwable $exception) {

        Log::error('The Grounds Google Sheets sync could not be queued', [
            'lead_id' => $lead->id,
            'error' => $exception->getMessage(),
        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | Internal lead notification
    |--------------------------------------------------------------------------
    */

    try {

        Http::withHeaders([
            'X-Internal-Secret' => config('services.internal.secret'),
        ])->post(
            rtrim(config('services.avanor_api_url'), '/')
                . "/internal/leads/{$lead->id}/notify"
        )->throw();

    } catch (\Throwable $exception) {

        Log::error('The Grounds enquiry notification failed', [
            'lead_id' => $lead->id,
            'error' => $exception->getMessage(),
        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | Redirect to thank-you page
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('landing.thank-you')
        ->with([
            'lead_email' => $validated['email'],
            'lead_phone' => $validated['phone'],
        ]);
}
}
