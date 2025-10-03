<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PulOtkazma;
use App\Http\Resources\PulOtkazmaResource;
use App\Http\Requests\PulOtkazmaCreateReuest;
use App\Http\Requests\PulOtkazmaUpdateRequest;
use App\Models\MainKassa;
use App\Models\Filial;
use App\Models\Taminotchi;

class PulOtkazmaController extends Controller
{
    /** * Display a listing of the resource.                   
     */
    public function index()
    {
        $pulOtkazma = PulOtkazma::with(['filial', 'taminotchi'])->paginate(10);

        if ($pulOtkazma->isEmpty()) {
            return response()->json(['message' => "Pul Otkazmalar tarixi topilmadi"], 404);
        }

        return PulOtkazmaResource::collection($pulOtkazma);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PulOtkazmaCreateReuest $request)
    {
        $data = $request->validated();
        $mainKassa = MainKassa::first();

        if (!$mainKassa) {
            $mainKassa = MainKassa::create(['balance' => 0]);
        }

        if ($data['type'] === 'branch_to_main') {
            $filial = Filial::findOrFail($data['branch_id']);

            if ($filial->balance < $data['amount']) {
                return response()->json(['message' => "Filial kassada yetarli mablag' mavjud emas"]);
            }

            $filial->decrement('balance', $data['amount']);
            $mainKassa->increment('balance', $data['amount']);
        } else if ($data['type'] === 'main_to_supplier') {
            $taminotchi = Taminotchi::findOrFail($data['supplier_id']);

            if ($mainKassa->balance < $data['amount']) {
                return response()->json(['message' => "Main kassada mablag' yetarli emas"]);
            }
         
            if ($data['amount'] > $taminotchi->debt) {
                return response()->json(['message' => "Qarzdan ortiqcha to'lov qilish mumkin emas"]);
            }

            $mainKassa->decrement('balance', $data['amount']);
            $taminotchi->decrement('debt', $data['amount']);
        }

        $pulOtkazma = PulOtkazma::create($data);

        return response()->json([
            'message' => 'Pul o\'tkazmasi muvaffaqiyatli amalga oshirildi',
            'data' => new PulOtkazmaResource($pulOtkazma),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $pulOtkazma = PulOtkazma::with(['filial', 'taminotchi'])->find($id);

        if (!$pulOtkazma) {
            return response()->json(['message' => "$id ID'li pul otkazmasi mavjud emas"], 404);
        }

        return new PulOtkazmaResource($pulOtkazma);
    }

    

    /**       
     * Update the specified resource in storage.
     */
    public function update(PulOtkazmaUpdateRequest $request, int $id)
    {
        $pulOtkazma = PulOtkazma::find($id);
   
        if (!$pulOtkazma) {
            return response()->json(['message' => "$id ID'li Pul otkazma tarixi topilmadi"], 404);
        }       

        $validated = $request->validated();
        $oldData = $pulOtkazma->toArray();

        $mainKassa = MainKassa::firstOrFail();

        if ($oldData['type'] === 'branch_to_main') {
            $filial = Filial::findOrFail($oldData['branch_id']);
            $filial->increment('balance', $oldData['amount']);
            $mainKassa->decrement('balance', $oldData['amount']);
        } else if ($oldData['type'] === 'main_to_supplier') {
            $taminotchi = Taminotchi::findOrFail($oldData['supplier_id']);
            $mainKassa->increment('balance', $oldData['amount']);
            $taminotchi->increment('debt', $oldData['amount']);
        }

        $pulOtkazma->update($validated);
        $newData = $pulOtkazma->toArray();


        if ($newData['type'] === 'branch_to_main') {
            $filial = Filial::findOrFail($newData['branch_id']);

            if ($filial->balance < $newData['amount']) {
                return response()->json(['message' => "Yangi o'tkazma uchun Filial kassada mablag' yetarli emas."]);
            }

            $filial->decrement('balance', $newData['amount']);
            $mainKassa->increment('balance', $newData['amount']);
        } else if ($newData['type'] === 'main_to_supplier') {
            $taminotchi = Taminotchi::findOrFail($newData['supplier_id']);

            if ($mainKassa->balance < $newData['amount']) {
                return response()->json(['message' => "Yangi to'lov uchun Main kassada mablag' yetarli emas."]);
            }

            if ($newData['amount'] > $taminotchi->debt) {
                return response()->json(['message' => "Yangi to'lov qarzdan ortiqcha bo'lishi mumkin emas."]);
            }

            $mainKassa->decrement('balance', $newData['amount']);
            $taminotchi->decrement('debt', $newData['amount']);
        }

        return response()->json([
            'message' => "Pul Otkazmasi muvaffaqiyatli yangilandi",
            "data" => new PulOtkazmaResource($pulOtkazma),
        ]);
    }

    /**
     * Remove the specified resource from storage. 
     */
    public function destroy()    
    {
        return response()->json(['message' => "Pul otkazma tarixini o'chirish taqiqlangan"]);
    }
}
