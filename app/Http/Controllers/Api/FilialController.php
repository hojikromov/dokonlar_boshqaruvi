<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Filial;
use App\Http\Resources\FilialResource;
use App\Http\Requests\FilialCreateRequest;
use App\Http\Requests\FilialUpdateRequest;

class FilialController extends Controller
{
    /**
     * Display a listing of the resource.      
     */
    public function index(Request $request)
    {

        $user = $request->user();

        if (!$user) {   
            return response()->json(['message' => "Sizni huquqingiz yo'q"]);
        }

        $filial = Filial::paginate(10);

        if ($filial->count() === 0) {
            return response()->json(['message' => "Filiallar topilmadi"], 404);
        }

        return FilialResource::collection($filial);  
    }   


    /**
     * Store a newly created resource in storage.
     */
    public function store(FilialCreateRequest $request)
    {
        $filial = Filial::create($request->validated());

        return new FilialResource($filial);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $filial = Filial::find($id);

        if (!$filial) {
            return response()->json(['message' => "$id ID'li Filial nomi topilmadi"], 404);
        }

        return new FilialResource($filial);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(FilialUpdateRequest $request, int $id)
    {
        $filial = Filial::find($id);

        if (!$filial) {
            return response()->json(['message' => "$id ID'li Filial topilmadi"], 404);
        }

        $data = $request->validated();
        $filial->update($data);

        return response()->json([
            "message" => "Ma'lumotlar muvaffaqiyatli yangilandi",
            "data" => new FilialResource($filial),
        ]);
    }

    /**
     * Remove the specified resource from storage. 
     */
    public function destroy(int $id)
    {
        $filial = Filial::find($id);

        if (!$filial) {
            return response()->json(['message' => "$id ID'li Filial topilmadi"], 404);
        }

        $filial->delete();

        return response()->json([
            'message' => $filial->name . ' nomli Filial muvaffaqiyatli o\'chirildi'
        ]);
    }
}
