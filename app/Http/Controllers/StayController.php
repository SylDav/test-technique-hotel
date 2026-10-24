<?php

namespace App\Http\Controllers;

use App\Enums\StayStatus;
use App\Http\Requests\StoreStayRequest;
use App\Http\Requests\UpdateStayRequest;
use App\Models\Customer;
use App\Models\Stay;

class StayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stays = Stay::with('customer')
            ->orderBy('start_date', 'desc')
            ->paginate(5);

        return view('stays.index', [
            'stays' => $stays,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stays.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStayRequest $request)
    {
        $validated = $request->validated();

        $customer = Customer::create($validated['customer']);

        $stay = new Stay($validated['stay']);
        $stay->customer()->associate($customer);
        $stay->status = StayStatus::PENDING;
        $stay->save();

        return redirect()->route('stays.index')->with('success', 'Séjour créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stay $stay)
    {
        return view('stays.show', [
            'stay' => $stay,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stay $stay)
    {
        return view('stays.edit', [
            'stay' => $stay,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStayRequest $request, Stay $stay)
    {
        $stay->update($request->validated());

        return redirect()->route('stays.index')->with('success', 'Séjour mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stay $stay)
    {
        $stay->delete();

        return redirect()->route('stays.index')->with('success', 'Séjour supprimé avec succès.');
    }
}
