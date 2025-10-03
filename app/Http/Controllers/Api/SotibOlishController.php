<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SotibOlish;
use App\Http\Resources\SotibOlishResource;
use App\Http\Requests\SotibOlishCreateRequest;
use App\Http\Requests\SotibOlishUpdateRequest;  
use App\Models\MainOmbor;
use App\Models\Taminotchi;      

class SotibOlishController extends Controller     
{    
    /**
     * Display a listing of the resource.     
     */
    public function index()
    {
        $sotibOlish = SotibOlish::with(['taminotchi', 'product'])->paginate(10);

        if ($sotibOlish->isEmpty()) {
            return response()->json(['message' => "Sotib Olish tarixlari topilmadi"], 404);
        }

        return SotibOlishResource::collection($sotibOlish);
    }       
 

    /** 
     * Store a newly created resource in storage.
     */
    public function store(SotibOlishCreateRequest $request)
    {     
        $validated = $request->validated();

        $total_amount = $validated['quantity'] * $validated['unit_price'];

        $sotibOlish = SotibOlish::create([
            'supplier_id' => $validated['supplier_id'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'total_amount' => $total_amount,
        ]);
  
        $mainOmbor = MainOmbor::where('product_id', $validated['product_id']);
        $mainOmbor->quantity = $mainOmbor->quantity + $validated['quantity'];
        $mainOmbor->save();

        $taminotchi = Taminotchi::findOrFail($validated['supplier_id']);
        $taminotchi->increment('debt', $total_amount);

        return response()->json([
            'message' => "Muhsulot muvaffaqiyatli xarid qilindi",
            "data" => $sotibOlish,
        ]);    
    }
 
    /**
     * Display the specified resource.  
     */
    public function show(int $id)
    {
        $sotibOlish = SotibOlish::with(['taminotchi', 'product'])->find($id);

        if (!$sotibOlish) {
            return response()->json(['message' => "$id ID'li Sotib Olish tarixi topilmadi"], 404);
        }

        return new SotibOlishResource($sotibOlish);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(SotibOlishUpdateRequest $request, string $id)
    {
        $sotibOlish = SotibOlish::find($id);

        if ($sotibOlish->isEmpty()) {
            return response()->json(['message' => "$id ID'li Sotib Olish tarixi topilmadi"], 404);
        }

        $validated = $request->validated();
  
        $oldQuantity = $sotibOlish->quantity;
        $old_total_amount = $sotibOlish->total_amount;     

        $sotibOlish->update($validated);

        $new_total_amount = $sotibOlish->quantity * $sotibOlish->unit_price;

        $mainOmbor = MainOmbor::where('product_id', $sotibOlish->product_id)->firstOrFail();
        $mainOmbor->quantity = $mainOmbor->quantity - $oldQuantity;
        $mainOmbor->quantity = $mainOmbor->quantity + $sotibOlish->quantity;

        $taminotchi = Taminotchi::findOrFail($sotibOlish->supplier_id);
        $taminotchi->debt = $taminotchi->debt - $old_total_amount;
        $taminotchi->debt = $taminotchi->debt + $new_total_amount;

        return response()->json([
            'message' => "Xarid yangilandi",
            "data" => $sotibOlish,
        ]);
    }       

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $sotibOlish = SotibOlish::find($id);

        if (!$sotibOlish) {
            return response()->json(['message' => "$id ID'li Sotib Olish tarixi topilmadi"], 404);
        }

        $mainOmbor = MainOmbor::where('product_id', $sotibOlish->product_id)->firstOrFail(); 

        if ($mainOmbor->quantity < $sotibOlish->quantity) {
            return response()->json(['message' => "Main Omborda yetarli mahsulot mavjud emas"]);
        }
      
        $mainOmbor->decrement('quantity', $sotibOlish->quantity);

        $taminotchi = Taminotchi::findOrFail($sotibOlish->supplier_id);
        $taminotchi->decrement('debt', $sotibOlish->total_amount);   
   
        $sotibOlish->delete();

        return response()->json(['message' => "Sotib Olish tarixi o\'chirildi"]);
    }
}
         