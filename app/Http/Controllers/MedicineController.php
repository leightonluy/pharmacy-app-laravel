<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Batch;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{
    private function checkAuthorization()
    {
        $user = Auth::user();
        if ($user && $user->role === 'customer') {
            abort(403, 'Customers cannot manage medicines');
        }
    }

    public function index()
    {
        $medicines = Medicine::with('batches')->paginate(15);
        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        $this->checkAuthorization();
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        $this->checkAuthorization();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_prescription' => 'boolean',
        ]);

        $validated['is_prescription'] = $request->has('is_prescription');
        Medicine::create($validated);

        return redirect('/medicines')->with('success', 'Medicine created successfully');
    }

    public function show(Medicine $medicine)
    {
        $medicine->load('batches');
        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine)
    {
        $this->checkAuthorization();
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $this->checkAuthorization();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_prescription' => 'boolean',
        ]);

        $validated['is_prescription'] = $request->has('is_prescription');
        $medicine->update($validated);

        return redirect("/medicines/{$medicine->id}")->with('success', 'Medicine updated successfully');
    }

    public function destroy(Medicine $medicine)
    {
        $this->checkAuthorization();
        $medicine->delete();
        return redirect('/medicines')->with('success', 'Medicine deleted successfully');
    }
}
