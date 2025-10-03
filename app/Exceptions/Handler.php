<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use TypeError;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Handler extends ExceptionHandler
{
    public function register(): void
    {
        $this->renderable(function (TypeError $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => "Noto'g'ri format kiritildi. ID musbat butun son bo'lishi kerak"
                ], 400);
            }
        });      

        $this->renderable(function (NotFoundHttpException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => "Berilgan URL topilmadi"
                ], 404);
            }
        });  
    }
}
