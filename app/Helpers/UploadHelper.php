<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class UploadHelper
{
    // Permet l'upload des fichiers de notre Storage. (Utilisé pour les images)
    public function uploadFile(UploadedFile $file, string $directory = 'uploads'): string|false
    {
        return $file->store($directory, 'public');
    }

    // Permet de verifier si un fichier existe déjà dans notre Storage.
    public function isFileExist(string $filePath): bool
    {
        return Storage::disk('public')->exists($filePath);
    }
    
    // Permet de détruire un fichier de notre Storage. (Utilisé pour les images)
    public function destroyFile(string $filePath): bool
    {

        if(str_contains($filePath, "default")){
            return false;
        }

        if ($this->isFileExist($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }

        return false;
    }
}
