<?php

namespace App\Http\Controllers;

use App\Models\KlachtFoto;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class KlachtFotoController extends Controller
{
    /**
     * Serve a complaint photo securely
     */
    public function show(KlachtFoto $foto)
    {
        $disk = config('fileupload.disk', 'klacht_fotos');
        $path = $foto->bestandsnaam;
        
        if (!Storage::disk($disk)->exists($path)) {
            abort(404, 'Foto niet gevonden');
        }

        // Get file content and MIME type
        $fileContent = Storage::disk($disk)->get($path);
        $mimeType = Storage::disk($disk)->mimeType($path);

        // Return file response with appropriate headers
        return response($fileContent)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . $foto->originele_naam . '"')
            ->header('Cache-Control', 'public, max-age=3600'); // Cache for 1 hour
    }

    /**
     * Download a complaint photo
     */
    public function download(KlachtFoto $foto)
    {
        $disk = config('fileupload.disk', 'klacht_fotos');
        $path = $foto->bestandsnaam;
        
        if (!Storage::disk($disk)->exists($path)) {
            abort(404, 'Foto niet gevonden');
        }

        // Return download response
        return Storage::disk($disk)->download(
            $path,
            $foto->originele_naam
        );
    }
}