<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Http\Requests\StoreTrainingRequest;
use App\Http\Requests\UpdateTrainingRequest;

class TrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Training::all();
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTrainingRequest $request)
    {
        $t = Training::create($request->validated());
        return $t;
    }

    /**
     * Display the specified resource.
     */
    public function show(Training $training)
    {
        return $training;
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTrainingRequest $request, Training $training)
    {
        $training->update($request->validated());
        return $training;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Training $training)
    {
        $training->delete();
        return response()->noContent();
    }

    public function registrationsOfTraining(Training $training)
    {
        return $training->registrations;
    }

}
