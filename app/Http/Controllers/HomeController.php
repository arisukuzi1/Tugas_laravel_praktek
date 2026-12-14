<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $properties = Property::published()
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        return view('home', compact('properties'));
    }

    public function show(Property $property): View
    {
        abort_unless($property->status === 'published', 404);

        return view('properties.show', compact('property'));
    }
}