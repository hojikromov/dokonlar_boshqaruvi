<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategoriya;
use App\Http\Resources\KategoriyaResource;
use App\Http\Requests\KategoriyaCreateRequest;
use App\Http\Requests\KategoriyaUpdateRequest;

class KategoriyaController extends Controller
{
    /**
     * Display a listing of the resource.      
     */
    public function index()
    {
        $kategoriya = Kategoriya::paginate(10);

        if ($kategoriya->isEmpty()) {       
            return response()->json(['message' => "Kategoriyalar topilmadi"], 404);
        }                                  

        return KategoriyaResource::collection($kategoriya);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(KategoriyaCreateRequest $request)
    {
        $kategoriya = Kategoriya::create($request->validated());

        return new KategoriyaResource($kategoriya);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $kategoriya = Kategoriya::find($id);

        if (!$kategoriya) {
            return response()->json(['message' => "$id ID'li Kategoriya topilmadi"], 404);
        }

        return new KategoriyaResource($kategoriya);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(KategoriyaUpdateRequest $request, int $id)
    {
        $kategoriya = Kategoriya::find($id);

        if (!$kategoriya) {
            return response()->json(['message' => "$id ID'li Kategoriya topilmadi"], 404);
        }

        $data = $request->validated();
        $kategoriya->update($data);

        return response()->json([
            "message" => "Ma'lumotlar muvaffaqiyatli yangilandi",
            "data" => new KategoriyaResource($kategoriya),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $kategoriya = Kategoriya::find($id);

        if (!$kategoriya) {
            return response()->json(['message' => "$id ID'li Kategoriya mavjud emas"], 404);
        }

        $kategoriya->delete();

        return response()->json([
            'message' => $kategoriya->name . ' nomli kategoriya o\'chirildi'
        ]);
    }
}
