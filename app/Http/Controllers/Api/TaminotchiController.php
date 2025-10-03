<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Taminotchi;
use App\Http\Resources\TaminotchiREsource;
use App\Http\Requests\TaminotchiCreateRequest;
use App\Http\Requests\TaminotchiUpdateRequest;      

class TaminotchiController extends Controller
{                                             
    /**
     * Display a listing of the resource.    
     */
    public function index()
    {
        $taminotchi = Taminotchi::paginate(10);

        if ($taminotchi->isEmpty()) {
            return response()->json(['message' => "Taminotchilar topilmadi"], 404);
        }

        return response()->json([
            'Taminotchilar soni' => count($taminotchi),
            "data" => TaminotchiREsource::collection($taminotchi)
        ]);  
    } 
   
  
    /**
     * Store a newly created resource in storage.
     */
    public function store(TaminotchiCreateRequest $request)
    {
        $taminotchi = Taminotchi::create($request->validated());

        return new TaminotchiREsource($taminotchi);
    }
  
    /**  
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $taminotchi = Taminotchi::find($id);

        if (!$taminotchi) {
            return response()->json(['message' => "$id ID'li Taminotchi mavjud emas"], 404);
        }

        return new TaminotchiREsource($taminotchi);
    }
  

    /**
     * Update the specified resource in storage.
     */
    public function update(TaminotchiUpdateRequest $request, int $id)
    {
        $taminotchi = Taminotchi::find($id);

        if (!$taminotchi) {  
            return response()->json(['message' => "$id ID'li Taminotchi yoq"], 404);
        }         
         
        $data = $request->validated();   
        $taminotchi->update($data);

        return response()->json([
            "message" => "Ma'lumotlar muvaffaqiyatli yangilandi",
            "data" => new TaminotchiResource($taminotchi),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $taminotchi = Taminotchi::find($id);

        if (!$taminotchi) {
            return response()->json(['message' => "$id ID'li Taminotchi topilmadi"], 404);
        }

        $taminotchi->delete();

        return response()->json([
            'message' => $taminotchi->name . ' nomli Taminotchi o\'chirildi'
        ]);
    }
}