<?php

namespace App\Http\Controllers;

use App\Enums\StayStatus;
use App\Http\Requests\StoreStayRequest;
use App\Http\Requests\UpdateStayRequest;
use App\Models\Customer;
use App\Models\Stay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $stays = Stay::with('customer')
            ->sort($request->query('sort'), $request->query('direction'))
            ->paginate(5)
            ->withQueryString();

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
        // Permet de créer toutes les entités ou aucune s'il y a une erreur
        DB::transaction(function () use ($request) {
            $customer = Customer::create($request->validated('customer'));

            $stayData = $request->validated('stay');
            $stayData['status'] = StayStatus::PENDING;

            $customer->stays()->create($stayData);
        });

        return redirect()->route('stays.index')->with('success', 'Séjour créé avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stay $stay)
    {
        return view('stays.edit', [
            'stay' => $stay,
            'stayStatuses' => StayStatus::cases(),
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
