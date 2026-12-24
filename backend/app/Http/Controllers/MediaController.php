<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return MediaResource::collection($query->paginate(10));
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('media', 'public');
        }

        $media = Media::create($data);
        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    public function show($id)
    {
        $media = Media::with('users')->findOrFail($id);
        return new MediaResource($media);
    }

    public function update(StoreMediaRequest $request, $id)
    {
        $media = Media::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('file_path')) {
            if ($media->file_path) {
                Storage::disk('public')->delete($media->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('media', 'public');
        }

        $media->update($data);
        return new MediaResource($media);
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        if ($media->file_path) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();
        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
