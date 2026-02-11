<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filtro por username: ?username=X
        if ($request->has('username')) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        // Filtro por email:  ?email=X
        if ($request->has('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // Filtro para usuarios eliminados: ?is_trashed=true
        if ($request->has('is_trashed') && $request->is_trashed === 'true') {
            $query->onlyTrashed();
        }

        $users = $query->get();
        
        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        
        // Si no se envía hiring_date, se asigna la fecha actual
        if (!isset($data['hiring_date'])) {
            $data['hiring_date'] = now()->toDateString();
        }
        
        $data['password'] = Str::random(8); // contraseña por defecto
        
        $user = User::create($data);
        
        return response()->json(UserResource::make($user), 201);
    }

    /**
     * Display the specified resource
     */
    public function show($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }
        
        return response()->json(UserResource::make($user));
    }

    /**
     * Update the specified resource in storage
     * PUT → llama a PATCH
     */
    public function update(UpdateUserRequest $request, $id)
    {
        return $this->partialUpdate($request, $id);
    }

    /**
     * Partially update the specified resource in storage
     * PATCH → tiene la lógica real
     */
    public function partialUpdate(UpdateUserRequest $request, $id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }
        
        $user->update($request->validated());
        
        return response()->json(UserResource::make($user));
    }

    /**
     * Remove the specified resource from storage
     * Soft Delete: no elimina físicamente
     */
    public function destroy($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }
        
        $user->delete();
        
        return response()->json([
            'message' => 'El usuario ha sido eliminado correctamente.'
        ]);
    }

    /**
     * Restore a soft deleted user
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        
        if (!$user) {
            return response()->json([
                'message' => 'Usuario eliminado no encontrado'
            ], 404);
        }
        
        $user->restore();
        
        return response()->json([
            'message' => 'Usuario restaurado correctamente.'
        ]);
    }
}