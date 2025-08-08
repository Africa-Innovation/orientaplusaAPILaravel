<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Http\Requests\StoreImageRequest;
use App\Http\Requests\UpdateImageRequest;
use App\Http\Resources\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $images = Image::orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Images récupérées avec succès',
                'data' => ImageResource::collection($images)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des images',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImageRequest $request): JsonResponse
    {
        try {
            $file = $request->file('image');
            
            // Générer un nom de fichier unique
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            
            // Stocker le fichier
            $path = $file->storeAs('images', $filename, 'public');
            
            // Obtenir les dimensions de l'image
            $imageInfo = getimagesize($file->getPathname());
            $width = $imageInfo ? $imageInfo[0] : null;
            $height = $imageInfo ? $imageInfo[1] : null;

            // Créer l'enregistrement en base de données
            $image = Image::create([
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'width' => $width,
                'height' => $height,
                'alt_text' => $request->alt_text
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploadée avec succès',
                'data' => new ImageResource($image)
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload de l\'image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Image récupérée avec succès',
                'data' => new ImageResource($image)
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateImageRequest $request, string $id): JsonResponse
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image non trouvée'
                ], 404);
            }

            // Mettre à jour seulement le texte alternatif
            $image->update([
                'alt_text' => $request->alt_text
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image mise à jour avec succès',
                'data' => new ImageResource($image->fresh())
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image non trouvée'
                ], 404);
            }

            // Supprimer le fichier physique
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            // Supprimer l'enregistrement de la base de données
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image supprimée avec succès'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the public URL of an image
     */
    public function getPublicUrl(string $id): JsonResponse
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'URL de l\'image récupérée avec succès',
                'data' => [
                    'id' => $image->id,
                    'url' => $image->url,
                    'filename' => $image->filename,
                    'original_name' => $image->original_name
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'URL',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
