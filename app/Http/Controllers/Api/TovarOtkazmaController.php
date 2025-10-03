<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TovarOtkazma;
use App\Http\Resources\TovarOtkazmaResource;
use App\Http\Requests\TovarOtkazmaCreateRequest;
use App\Http\Requests\TovarOtkazmaUpdateRequest;
use App\Models\Filial;
use App\Models\FilialOmbor;  
use App\Models\MainOmbor;

class TovarOtkazmaController extends Controller
{
    /**   
     * Display a listing of the resource.
     */
    public function index()   
    {
        $tovarOtkazma = TovarOtkazma::with(['filial', 'product'])->paginate(10);

        if ($tovarOtkazma->isEmpty()) {   
            return response()->json(['message' => "Tovar Otkazma Tarixlari topilmadi"], 404);
        }

        return TovarOtkazmaResource::collection($tovarOtkazma);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(TovarOtkazmaCreateRequest $request)
    {
        $validated = $request->validated();

        $total_amount = $validated['quantity'] * $validated['unit_price'];

        $mainOmbor = MainOmbor::where('product_id', $validated['product_id'])->first();

        if (!$mainOmbor || $mainOmbor->quantity < $validated['quantity']) {
            return response()->json(['message' => "Asosiy Omborda yetarli mahsulot mavjud emas"]);
        }

        $tovarOtkazma = TovarOtkazma::create([
            'branch_id' => $validated['branch_id'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'total_amount' => $total_amount,
        ]);

        $mainOmbor->decrement('quantity', $validated['quantity']);

        $filialOmbor = FilialOmbor::firstOrNew([
            'branch_id' => $validated['branch_id'],
            'product_id' => $validated['product_id'],
        ]);

        $filialOmbor->quantity = $filialOmbor->quantity + $validated['quantity'];
        $filialOmbor->save();

        $filial = Filial::findOrFail($validated['product_id']);
        $filial->increment('debt', $total_amount);

        return response()->json([
            'message' => "Mahsulot Filialga muvaffaqiyatli Otkazildi",
            "data" => new TovarOtkazmaResource($tovarOtkazma),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $tovarOtkazma = TovarOtkazma::with(['filial', 'product'])->find($id);

        if (!$tovarOtkazma) {
            return response()->json(['message' => "$id ID'li Tovar Otkazma tarixi topilmadi"], 404);
        }

        return new TovarOtkazmaResource($tovarOtkazma);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(TovarOtkazmaUpdateRequest $request, int $id)
    {
        $tovarOtkazma = TovarOtkazma::with(['filial', 'product'])->find($id);

        if (!$tovarOtkazma) {
            return response()->json(['message' => "$id ID'li Tovar Otkazma topilmadi"], 404);
        }

        $validated = $request->validated();

        $oldQuantity = $tovarOtkazma->quantity;
        $newQuantity = $validated['quantity'] ?? $oldQuantity;  
  
        $oldTotalAmount = $tovarOtkazma->total_amount;
        $newTotalAmount = ($validated['unit_price'] ?? $tovarOtkazma->unit_price) * $newQuantity;

        $mainOmbor = MainOmbor::where('product_id', $tovarOtkazma->product_id)->firstOrFail();
        $mainOmbor->quantity = $mainOmbor->quantity - $oldQuantity;
        $mainOmbor->quantity = $mainOmbor->quantity + $newQuantity;
        $mainOmbor->save();
        

        $filialOmbor = FilialOmbor::where('branch_id', $tovarOtkazma->branch_id)
            ->where('product_id', $tovarOtkazma->product_id)
            ->firstOrFail();
        $filialOmbor->quantity -= $oldQuantity;
        $filialOmbor->quantity += $newQuantity;
        $filialOmbor->save();


        // Filial qarzini yangilash
        $filial = Filial::findOrFail($tovarOtkazma->branch_id);
        $filial->debt -= $oldTotalAmount;
        $filial->debt += $newTotalAmount;
        $filial->save();       


        $tovarOtkazma->update([
            'quantity' => $newQuantity,
            'unit_price' => $validated['unit_price'] ?? $tovarOtkazma->unit_price,
            'total_amount' => $newTotalAmount,
        ]);

        return response()->json([
            'message' => "Tovar Otkazmasi muvaffaqiyatli yangilandi",
            "data" => new TovarOtkazmaResource($tovarOtkazma),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return response()->json(['message' => "Tovar Otkazma Tarixini o'chirib bolmaydi"]);
    }
}
