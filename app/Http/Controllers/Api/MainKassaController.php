<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\MainKassaResource;
use App\Models\MainKassa;
use App\Http\Requests\MainKassaRequest;

class MainKassaController extends Controller
{
    /**
     * Display a listing of the resource.
     */        
    public function index()   
    {  
        $mainKassa = MainKassa::select('id', 'balance')->get();

        if ($mainKassa->isEmpty()) {          
            return response()->json(['message' => "Kassa malumotlari topilmadi"], 404);
        }

        return MainKassaResource::collection($mainKassa);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store()              
    {
        return response()->json([
            'message' => "Kassa ma'lumotlari qo'lda yaratilmaydi! Kassa faqat Tranzaksiyalar orqali paydo bo'ladi"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $mainKassa = MainKassa::find($id);
      
        if (!$mainKassa) {
            return response()->json(['message' => "$id ID'li Kassa mavjud emas"], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return response()->json([
            'message' => 'Balans faqat tranzaksiyalar orqali o\'zgarishi mumkin!!!'
        ]);
    }
            

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        return response()->json(['message' => 'Kassa malumotlarini o\'chirish taqiqlangan!!!']);
    }
}
