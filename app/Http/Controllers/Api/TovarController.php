<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tovar;
use App\Http\Resources\TovarResource;
use App\Http\Requests\TovarCreateRequest;
use App\Http\Requests\TovarUpdateRequest;

class TovarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tovar = Tovar::with(['kategoriya', 'taminotchi'])->paginate(10);

        if ($tovar->isEmpty()) {
            return response()->json(['message' => "Tovarlar rtopilmadi"], 404);
        }

        return TovarResource::collection($tovar);    
    }             
   
  
    /**
     * Store a newly created resource in storage.
     */
    public function store(TovarCreateRequest $request)
    {
        $tovar = Tovar::create($request->validated());

        return response()->json([
            'message' => "Yangi Tovar muvaffaqiaytli yaratildi",
            "data" => new TovarResource($tovar),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $tovar = Tovar::with(['kategoriya', 'taminotchi'])->find($id);

        if (!$tovar) {
            return response()->json(['message' => "$id ID'li Tovar topilmadi"], 404);
        }

        return response()->json([
            'message' => "$id ID'li Tovar:",
            "data" => new TovarResource($tovar),
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(TovarUpdateRequest $request, int $id)
    {
        $tovar = Tovar::find($id);

        if (!$tovar) {
            return response()->json(['message' => "$id ID'li Tovar yoq"], 404);
        }

        $data = $request->validated();
        $tovar->update($data);

        return response()->json([
            'message' => "Ma'lumotlar muvaffaqiyatli yangilandi",
            "data" => new TovarResource($tovar),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $tovar = Tovar::find($id);

        if (!$tovar) {
            return response()->json(['message' => "$id ID'li Tovar mavjud emas"], 404);
        }

        $tovar->delete(); 

        return response()->json([
            'message' => $tovar->name . ' nomli Tovar o\'chirildi'
        ]);
    }
}
