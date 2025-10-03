<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OylikTolov;
use App\Http\Resources\OylikTolovREsource;
use App\Http\Requests\OylikTolovCreateRequest;
use App\Http\Requests\OylikTolovUpdateREquest;
use App\Models\MainKassa;

class OylikTolovController extends Controller  
{
    /**        
     * Display a listing of the resource.  
     */
    public function index()
    {
        $oylokTolov = OylikTolov::with(['user', 'filial'])->paginate(10);

        if ($oylokTolov->isEmpty()) {
            return response()->json(['message' => "Oylik Tolovlar tarixi topilmadi"], 404);
        }

        return OylikTolovREsource::collection($oylokTolov);
    }    
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(OylikTolovCreateRequest $request)
    {
        $validated = $request->validated();

        $mainKassa = MainKassa::first();

        if ($mainKassa->balance < $validated['amount']) {
            return response()->json(['message' => "Main Kassada yetarli mablag\' mavjud emas"]);
        }     

        $mainKassa->decrement('balance', $validated['amount']);


        $oylikTolov = OylikTolov::create([
            'user_id' => $validated['user_id'],
            'branch_id' => $validated['branch_id'],
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? "Ishchiga oylik maosh to\'lovi"
        ]);

        return response()->json([
            'message' => "Ishchiga maosh to\'landi",
            "data" => new OylikTolovResource($oylikTolov),
            "new_balance" => $mainKassa->balance,
        ]);
    }



    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $oylokTolov = OylikTolov::with(['user', 'filial'])->find($id);

        if (!$oylokTolov) {
            return response()->json(['message' => "$id ID'li Oylik Tolov tarixi topilmadi"], 404);
        }

        return new OylikTolovREsource($oylokTolov);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(OylikTolovUpdateREquest $request, int $id)
    {
        $validated = $request->validated();

        $oylikTolov = OylikTolov::find($id);

        if (!$oylikTolov) {
            return response()->json(['message' => "Ushbu ID'li Oylik tolov topilmadi"], 404);
        }

        $mainKassa = MainKassa::first();  

        if (isset($validated['amount'])) {
            $oldAmount = $oylikTolov->amount;
            $newAmount = $validated['amount'];

            // yangi miqdor korp bolsa     
            if ($newAmount > $oldAmount) {
                $summaFarq = $newAmount - $oldAmount;

                if ($mainKassa->balance < $summaFarq) {
                    return response()->json(['message' => "Main Kassada yetarli mablag' mavjud emas"]);
                }

                $mainKassa->decrement('balance', $summaFarq);
            } else {
                // eski miqdor kop bolsa     
                $summaFarq = $oldAmount - $newAmount;     

                $mainKassa->increment('balance', $summaFarq);
            }

            $oylikTolov->amount = $newAmount;
        }

        $oylikTolov->save(); 
    
        return response()->json([
            'message' => "Oylik tolov muvaffaqiyatli yangilandi",
            "data" => new OylikTolovREsource($oylikTolov),
            "new balance" => $mainKassa->balance,
        ]);
    }
  
    /**    
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return response()->json(['message' => "Oylik Tolov tarixini o'chirish taqiqlangan"]);
    }
}
      