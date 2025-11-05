<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddDirectorsController extends Controller
{
    public function addPrimaryDirector(Request $request, $env_admin_key)
    {
        // Vérifier la clé admin
        if ($env_admin_key !== env('ADMIN_KEY')) {
            return response()->json([
                'error' => 'Clé admin invalide',
            ], 403);
        }

        $json = $request->query('json') ?? $request->query('data');

        if (!$json) {
            return response()->json([
                'message' => 'Aucune donnée reçue.',
                'data' => null,
            ], 400);
        }

        $decoded = json_decode($json, true);

        if (!$decoded || !isset($decoded['plan'])) {
            return response()->json([
                'message' => 'Format JSON invalide ou plan manquant.',
                'data' => null,
            ], 422);
        }

        $validator = Validator::make($decoded, [
            'school_id' => 'required|integer|exists:schools,id',
            'director.name' => 'required|string|max:255',
            'director.email' => 'required|email',
            'director.phone' => 'required|string',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $validator->errors(),
                'data' => $decoded,
                'plan' => $decoded['plan']
            ], 422);
        }

    }
}
