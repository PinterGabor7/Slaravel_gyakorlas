<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\UpdateRegistrationRequest;
use App\Models\Training;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Registration::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRegistrationRequest $request)
    {
        $t = Training::find($request->training_id);
        
        if($t->free_spots < $request->persons){
            return response()->json(['message'=>'Nincs elég szabad hely!'], 422);
        }
        $r = Registration::create($request->validated());
        $t->decrement('free_spots', $r->persons);
        return $r;
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        return $registration;
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRegistrationRequest $request, Registration $registration)
    {
        $registration->update(($request->validated()));
        return $registration;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        $registration->delete();
        return response()->noContent();
    }
}
