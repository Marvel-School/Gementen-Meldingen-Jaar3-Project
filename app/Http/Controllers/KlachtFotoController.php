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
        // Check if file exists
        if (!Storage::disk('klacht_fotos')->exists($foto->bestandsnaam)) {
            abort(404, 'Foto niet gevonden');
        }

        // Get file content and MIME type
        $fileContent = Storage::disk('klacht_fotos')->get($foto->bestandsnaam);
        $mimeType = Storage::disk('klacht_fotos')->mimeType($foto->bestandsnaam);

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
        // Check if file exists
        if (!Storage::disk('klacht_fotos')->exists($foto->bestandsnaam)) {
            abort(404, 'Foto niet gevonden');
        }

        // Return download response
        return Storage::disk('klacht_fotos')->download(
            $foto->bestandsnaam,
            $foto->originele_naam
        );
    }
}