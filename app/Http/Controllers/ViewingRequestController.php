<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ViewingRequestController extends Controller
{
    public function create(Property $property): View
    {
        abort_unless($property->status === 'published', 404);

        return view('viewings.create', compact('property'));
    }

    public function store(Request $request, Property $property): RedirectResponse
    {
        abort_unless($property->status === 'published', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $property->viewingRequests()->create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('properties.show', $property)
            ->with('status', 'Permintaan viewing diterima dan menunggu konfirmasi tim Maison.');
    }
}