<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOnboardingRequest;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        if ($user->currentOrganization()) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Onboarding', [
            'defaults' => [
                'billing_email' => $user->email,
            ],
        ]);
    }

    public function store(StoreOnboardingRequest $request)
    {
        $user = $request->user();

        if ($user->currentOrganization()) {
            return redirect()->route('dashboard');
        }

        $name = $request->input('organization_name');

        $org = Organization::create([
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(6)),
            'billing_email' => $user->email,
            'status' => 'active',

            'industry' => $request->input('industry'),
            'company_size' => $request->input('company_size'),
            'country' => $request->input('country'),
            'phone' => $request->input('phone'),
            'hiring_volume' => $request->input('hiring_volume'),
        ]);

        $org->members()->create([
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        return redirect()->route('dashboard')->with('success', 'Organization created.');
    }
}