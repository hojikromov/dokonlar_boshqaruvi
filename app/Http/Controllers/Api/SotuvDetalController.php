<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SotuvDetalResource;
use App\Models\SotuvDetal;

class SotuvDetalController extends Controller
{
    public function index()
    {

        $sotuvDetal = SotuvDetal::with(['sotuv', 'product'])->paginate(10);

        if ($sotuvDetal->isEmpty()) {
            return response()->json(['message' => "Sotuv detallari tarixi topilmadi"], 404);
        }

        return SotuvDetalResource::collection($sotuvDetal);
    }

    public function show($id)
    {
        $detail = SotuvDetal::find($id);

        if (!$detail) {
            return response()->json(['message' => "$id ID'li Sotuv detali topilmadi"], 404);
        }

        return $detail;
    }

    public function update()
    {
        return response()->json(['message' => "Xatolik!!!"]);
    }

    public function destroy()
    {
        return response()->json(['message' => "Xato urinish!!!"]);
    }
}
