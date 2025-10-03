<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FilialOmbor;
use App\Http\Resources\FilialOmborResource;
use App\Http\Requests\FilialOmborCreateRequest;
use App\Http\Requests\FilialOmborUpdateRequest;
use App\Models\MainOmbor;

class FilialOmborController extends Controller
{
    /**       
     * Display a listing of the resource.      
     */  
    public function index()     
    {
        $filialOmbor = FilialOmbor::with(['filial', 'product'])->paginate(10);

        if ($filialOmbor->isEmpty()) {
            return response()->json(['message' => "Filiallar Omborlari topilmadi"], 404);
        }

        return FilialOmborResource::collection($filialOmbor);      
    }
        
     
    /**
     * Store a newly created resource in storage.
     */
    public function store(FilialOmborCreateRequest $request)
    {
        $data = $request->validated();

        $main = MainOmbor::where('product_id', $data['product_id'])->first();

        if (!$main || $main->quantity < $data['quantity']) {
            return response()->json(['message' => "Main OMborda Yetarli mahsulot yo'q"]);
        }

        $main = MainOmbor::decrement('quantity', $data['quantity']);

        $filialOmbor = FilialOmbor::firstOrCreate(
            ['branch_id' => $data['branch_id'], 'product_id' => $data['product_id']],
            ['quantity' => 0]
        );

        $filialOmbor->increment('quantity', $data['quantity']);

        return response()->json($filialOmbor->fresh(['filial', 'product']));
    }
  
    /**   
     * Display the specified resource.
     */
    public function show(int $id)
    {  
        $filialOmbor = FilialOmbor::with(['filial', 'product']);

        if (!$filialOmbor) {
            return response()->json(['message' => "$id ID'li Filial Ombor mavjud emas"]);
        }

        return new FilialOmborResource($filialOmbor);
    }
        

    /**
     * Update the specified resource in storage.
     */
    public function update(FilialOmborUpdateRequest $request, int $id)
    {
        $validated = $request->validated();

        $filialOmbor = FilialOmbor::findOrFail($id);

        $oldQuantity = $filialOmbor->quantity;
        $newQuantity = $validated['qiantity'] ?? $oldQuantity; 

        $miqdorFarqi = $newQuantity - $oldQuantity;                

        if ($filialOmbor->quantity < abs($miqdorFarqi)) {
            return response()->json(['message' => "Omborda Yetarli mahsulot yoq"]);
        }
        
        $filialOmbor->update($validated);

        return response()->json([
            'message' => "Filial Ombor Mahsulotlari muvaffaqiyatli yangilandi",
            'data' => new FilialOmborResource($filialOmbor),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return response()->json(['message' => "Filial Ombor Mahsulotlarini ochirib bolmaydi"]);
    }
}
  