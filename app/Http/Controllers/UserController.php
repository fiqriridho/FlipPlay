<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($id)
    {
        if (auth('api')->id() != $id) {
            return response()->json([
                'message' => 'Forbidden: Anda tidak memiliki akses ke akun pengguna lain.'
            ], 403);
        }

        $user = User::with('media')->findOrFail($id);
        return new UserResource($user);
    }

    public function addToCollection(Request $request, User $user)
    {
        if (auth('api')->id() != $user->id) {
            return response()->json([
                'message' => 'Forbidden: Anda tidak memiliki akses ke akun pengguna lain.'
            ], 403);
        }

        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($request->media_id);

        return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi'], 201);
    }

    public function removeFromCollection(User $user, $mediaId)
    {
        if (auth('api')->id() != $user->id) {
            return response()->json([
                'message' => 'Forbidden: Anda tidak memiliki akses ke akun pengguna lain.'
            ], 403);
        }

        if (!$user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media tidak ditemukan di koleksi'], 404);
        }

        $user->media()->detach($mediaId);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
