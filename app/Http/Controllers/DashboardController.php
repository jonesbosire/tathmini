<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $organization = $user->currentOrganization();

        return Inertia::render('Dashboard', [
            'organization' => [
                'id' => $organization->id,
                'name' => $organization->name,
                'status' => $organization->status,
            ],
            'user' => [
                'name' => $user->name,
                'role' => $user
                    ->organizationMemberships()
                    ->where('organization_id', $organization->id)
                    ->value('role'),
            ],
        ]);
    }
}
