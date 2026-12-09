<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Transforme la valeur enregistrée pour une image en adresse utilisable par le site :
 *  - un lien complet (https://…)        → utilisé tel quel
 *  - un chemin commençant par « / »     → fichier du site (ex : /images/photo.png)
 *  - un autre chemin                    → fichier du disque « public » (ancien envoi local)
 */
trait HasMediaUrls
{
    protected function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return url($path);
        }

        return Storage::disk('public')->url($path);
    }
}
