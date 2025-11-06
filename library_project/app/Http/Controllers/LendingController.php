<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorelendingRequest;
use App\Http\Requests\UpdatelendingRequest;
use App\Models\lending;
use App\Models\Lending as ModelsLending;

class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ModelsLending::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorelendingRequest $request)
    {
        $lending = new Lending();
        $lending->fill($request->all());
        $lending->save();
        return response()->json($lending, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($user_id, $copy_id, $start)
    {
        $lending = Lending::where('user_id', $user_id)
        ->where('copy_id',$copy_id)
        ->where('start', $start);
        return $lending[0];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatelendingRequest $request, lending $lending)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($user_id, $copy_id, $start)
    {
        $lending = $this->show($user_id, $copy_id, $start);
        $lending->delete();
        return response()->json(NULL,200);
    }
}
