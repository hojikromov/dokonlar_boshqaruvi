<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SotuvCreateRequest;
use App\Http\Requests\SotuvUpdateRequest;
use App\Http\Resources\SotuvResource;
use App\Models\Sotuv;
use App\Models\SotuvDetal;
use App\Models\FilialOmbor;
use App\Models\Filial;
use Illuminate\Support\Facades\DB;

class SotuvController extends Controller
{
    public function index()
    {
        $sotuvlar = Sotuv::with('detallar')->paginate(10);
        return SotuvResource::collection($sotuvlar);
    }

    public function store(SotuvCreateRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();

            $sotuv = Sotuv::create([
                'branch_id' => $data['branch_id'],
                'user_id' => $data['user_id'],
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($data['products'] as $product) {
                // Har bir mahsulot summasi
                $miqdorQatorlari = $product['unit_price'] * $product['quantity'];
                $totalAmount += $miqdorQatorlari;

                SotuvDetal::create([
                    'sale_id' => $sotuv->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['unit_price'],
                    'total_amount' => $miqdorQatorlari,
                ]);

                $ombor = FilialOmbor::where('branch_id', $data['branch_id'])
                    ->where('product_id', $product['product_id'])
                    ->first();

                if (!$ombor || $ombor->quantity < $product['quantity']) {
                    throw new \Exception("Filial Omborda yetarli mahsulot yo\'q!");
                }

                $ombor->decrement('quantity', $product['quantity']);
            }

            $sotuv->update(['total_amount' => $totalAmount]);

            $filial = Filial::find($data['branch_id']);
            if ($filial) {
                $filial->increment('balance', $totalAmount);
            } else {
                return "Xatolik";
            }

            return new SotuvResource($sotuv->load('detallar'));
        });
    }

    public function show($id)
    {
        $sotuv = Sotuv::with('detallar')->find($id);

        if (!$sotuv) {
            return response()->json(['message' => 'Sotuv topilmadi'], 404);
        }

        return new SotuvResource($sotuv);
    }

    public function update()                    
    {
        return response()->json(['message' => "Update qilishga ruxsat yo\'q"]);
    }

    public function destroy()
    {
        return response()->json(['message' => "Sotilgan narsa qaytarib olinmaydi, yani sotuvni o'chirishga ruxsat yo'q"]);
    }
}
