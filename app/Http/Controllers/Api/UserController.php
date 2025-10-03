<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Support\Facades\Hash;      
     
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()  
    {
        $user = User::with('filial')->paginate(10);

        if ($user->isEmpty()) {
            return response()->json(['message' => "Userlar topilmadi"], 404);
        }

        return UserResource::collection($user);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(UserCreateRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return new UserResource($user);
    }

    /**  
     * Display the specified resource.     
     */
    public function show(int $id)
    {
        $user = User::with('filial');

        if (!$user) {
            return response()->json(['message' => "$id ID'li User yoq"], 404);
        }

        return new UserResource($user);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => "$id ID'li Foydalanuvchi topilmadi"], 404);
        }

        $data = $request->validated();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = User::find($id);

        if (!$user) { 
            return response()->json(['message' => "$id ID'li User mavjud emas"], 404);
        }
  
        $user->delete();

        return response()->json([
            'message' => $user->full_name . ' ismli Foydalanuvchi ochirildi',
        ]);
    }
}
