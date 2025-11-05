<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class LogoController extends Controller
{
    public function getLogo($userId)
    {
        try {
            $school = User::find($userId);
            
            if (!$school) {
                Log::warning("École non trouvée pour ID: $userId");
                return response()->json(['error' => 'École non trouvée'], 404);
            }
            
            if (!$school->logo) {
                Log::warning("Logo non trouvé pour l'école: $school->name");
                return response()->json(['error' => 'Logo non configuré'], 404);
            }
            
            $filePath = storage_path('app/public/' . $school->logo);
            
            if (!file_exists($filePath)) {
                Log::error("Fichier logo non trouvé: $filePath");
                return response()->json(['error' => 'Fichier logo introuvable'], 404);
            }
            
            // Retourner le fichier image
            return response()->file($filePath);
            
        } catch (\Exception $e) {
            Log::error("Erreur serveur logo: " . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }
}