<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\ViewingRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();
        $properties = collect();
        $stats = [];
        $viewingRequests = collect();
        $viewingRequestCount = 0;

        if ($isAdmin) {
            $properties = Property::query()->latest()->take(5)->get();

            $stats = [
                'total' => Property::query()->count(),
                'published' => Property::query()->where('status', 'published')->count(),
                'drafts' => Property::query()->where('status', 'draft')->count(),
            ];
        } else {
            $viewingRequestsQuery = ViewingRequest::query()
                ->with('property:id,title,slug,location')
                ->where('user_id', $user->id)
                ->latest();

            $viewingRequestCount = (clone $viewingRequestsQuery)->count();
            $viewingRequests = (clone $viewingRequestsQuery)->take(6)->get();
        }

        return view('dashboard.index', compact(
            'isAdmin',
            'properties',
            'stats',
            'viewingRequests',
            'viewingRequestCount'
        ));
    }
}