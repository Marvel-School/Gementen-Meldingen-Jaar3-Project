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

        // Get the absolute file path
        $filePath = Storage::disk($disk)->path($path);
        
        // Verify file exists
        if (!file_exists($filePath)) {
            abort(404, 'Foto niet gevonden');
        }
        
        // Return the file using Laravel's file response
        // This automatically handles Content-Type, Content-Length, etc.
        return response()->file($filePath);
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