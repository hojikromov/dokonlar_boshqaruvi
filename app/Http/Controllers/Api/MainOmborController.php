<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;    
use App\Models\MainOmbor;
use App\Http\Resources\MainOmborResource;
use App\Http\Requests\MainOmborCreateRequest;
use App\Http\Requests\MainOmborUpdateRequest;
use App\Models\Tovar;

class MainOmborController extends Controller
{
    /**
     * Display a listing of the resource.
     */  
    public function index()
    {
        $mainOmbor = MainOmbor::with('product')->paginate(10);

        if ($mainOmbor->isEmpty()) {    
            return response()->json(['message' => "Main Ombor ma'lumotlari topilmadi"], 404);
        }

        return MainOmbor::collection($mainOmbor);
    }    
      
    /**
     * Store a newly created resource in storage.
     */
    public function store(MainOmborCreateRequest $request)
    {
        $validated = $request->validated();

        $mainOmbor = MainOmbor::where('product_id', $validated['product_id'])->first();

        if ($mainOmbor) {
            $mainOmbor->increment('quantity', $validated['quantity']);
        } else {
            MainOmbor::create($validated);
        }

        return response()->json([
            'message' => "Mahsulot asosiy Omborga muvaffaqiaytli qo\'shildi",
            "data" => new MainOmborResource($mainOmbor ?? MainOmbor::where('product_id', $validated['product_id'])->first())
        ]);
    }        
   
    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $mainOmbor = Tovar::with('tovar')->find($id);

        if (!$mainOmbor) {
            return response()->json(['message' => "$id ID'li Mahsulot topilmadi"], 404);
        }

        return new MainOmborResource($mainOmbor);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(MainOmborUpdateRequest $request, int $id)
    {
        $validated = $request->validated();

        $mainOmbor = MainOmbor::find($id);

        if (!$mainOmbor) {
            return response()->json(['message' => "$id ID'li mahsulot topilmadi"], 404);
        }

        $mainOmbor->update($validated);

        return response()->json([
            'message' => "Mahsulot ma'lumotlari muvaffaqiaytli yangilandi",
            "data" => new MainOmborResource($mainOmbor)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()    
    {
        return response()->json(['message' => "Main Ombor ma'lumotlarini o'chirish taqiqlanadi"]);
    }
} 