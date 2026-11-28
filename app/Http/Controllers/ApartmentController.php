<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApartmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Apartment::with('primaryImage');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $apartments = $query->latest()->paginate(9);

        return view('apartments.index', compact('apartments'));
    }

    public function show(Apartment $apartment): View
    {
        $apartment->load('images');

        return view('apartments.show', compact('apartment'));
    }
}
