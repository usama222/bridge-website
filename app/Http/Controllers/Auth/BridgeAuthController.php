<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\DayDispatchClient;
use App\Services\HrPortalClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class BridgeAuthController extends Controller
{
    public function __construct(
        protected DayDispatchClient $dayDispatchClient,
        protected HrPortalClient $hrPortalClient,
    ) {
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'User_Type' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:100'],
            'Company_Name' => ['required', 'string', 'max:100'],
            'Company_Country' => ['required', 'string', 'max:100'],
            'Other_Country' => ['nullable', 'string', 'max:100'],
            'Company_Email' => ['required', 'email', 'max:150'],
            'Company_Address' => ['required', 'string', 'max:255'],
            'Contact_Phone' => ['required', 'string', 'max:30'],
            'Company_Password' => ['required', 'string', 'min:8', 'same:password_confirmation'],
            'password_confirmation' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Please accept terms and conditions.',
            'Company_Password.same' => 'Password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('open_modal', 'signup');
        }

        $validated = $validator->validated();

        try {
            $response = $this->dayDispatchClient->register($validated);
        } catch (RuntimeException $e) {
            return back()->withInput()->with('open_modal', 'signup')->with('error', $e->getMessage());
        }

        $country = ($validated['Company_Country'] ?? '') === 'Other'
            ? ($validated['Other_Country'] ?? 'Other')
            : ($validated['Company_Country'] ?? null);

        $hrWarning = null;

        try {
            $this->hrPortalClient->createEmployee([
                'name' => $validated['name'],
                'email' => $validated['Company_Email'],
                'password' => $validated['Company_Password'],
                'phone' => $validated['Contact_Phone'],
                'address' => $validated['Company_Address'],
                'country' => $country,
                'state_id' => $validated['Company_Name'],
                'user_type' => $validated['User_Type'],
            ]);
        } catch (RuntimeException $e) {
            $hrWarning = $e->getMessage();
        }

        return redirect()
            ->route('landing')
            ->with('success', $response['message'] ?? 'Signup completed. Please verify your email and then log in.')
            ->with('warning', $hrWarning);
    }

    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'destination' => ['nullable', 'in:daydispatch,hrportal'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('open_modal', 'login');
        }

        $payload = [
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
        ];

        $destination = $request->string('destination')->toString() ?: 'daydispatch';

        try {
            $response = $destination === 'hrportal'
                ? $this->hrPortalClient->login($payload)
                : $this->dayDispatchClient->login($payload);
        } catch (RuntimeException $e) {
            return back()
                ->withInput()
                ->with('open_modal', 'login')
                ->with('login_error', $e->getMessage());
        }

        if (!empty($response['redirect_url'])) {
            return redirect()->away($response['redirect_url']);
        }

        return back()
            ->withInput()
            ->with('open_modal', 'login')
            ->with('login_error', 'Invalid login response from bridge.');
    }
}
