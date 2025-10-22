<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('leveranciersnummer', 'desc')->get();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bedrijfsnaam' => 'required|string|max:255',
            'contactpersoon' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefoonnummer' => 'nullable|string|max:50',
            'adres' => 'nullable|string|max:500',
            'postcode' => 'nullable|string|max:20',
            'plaats' => 'nullable|string|max:255',
            'land' => 'nullable|string|max:255',
            'kvk_nummer' => 'nullable|string|max:100',
            'btw_nummer' => 'nullable|string|max:100',
            'bankrekening' => 'nullable|string|max:100',
        ]);

        // Create vendor using fillable fields. Primary key is guarded.
        Vendor::create($data);

        return redirect()->route('vendors.index');
    }
}
