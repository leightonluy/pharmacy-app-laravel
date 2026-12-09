<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    private function checkAuthorization()
    {
        $user = Auth::user();
        if ($user && $user->role === 'customer') {
            abort(403, 'Customers cannot manage batches');
        }
    }

    public function index()
    {
        $batches = Batch::with('medicine')->paginate(15);
        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        $this->checkAuthorization();
        $medicines = Medicine::all();
        return view('batches.create', compact('medicines'));
    }

    public function store(Request $request)
    {
        $this->checkAuthorization();
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'batch_number' => 'required|string|unique:batches,batch_number',
            'quantity' => 'required|integer|min:1',
            'expiry_date' => 'required|date|after:today',
        ]);

        Batch::create($validated);
        return redirect('/batches')->with('success', 'Batch created successfully');
    }

    public function show(Batch $batch)
    {
        $batch->load('medicine');
        return view('batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        $this->checkAuthorization();
        $medicines = Medicine::all();
        return view('batches.edit', compact('batch', 'medicines'));
    }

    public function update(Request $request, Batch $batch)
    {
        $this->checkAuthorization();
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'batch_number' => "required|string|unique:batches,batch_number,{$batch->id}",
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'required|date|after:today',
        ]);

        $batch->update($validated);
        return redirect("/batches/{$batch->id}")->with('success', 'Batch updated successfully');
    }

    public function destroy(Batch $batch)
    {
        $this->checkAuthorization();
        $batch->delete();
        return redirect('/batches')->with('success', 'Batch deleted successfully');
    }
}
