<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmailVerificationController extends Controller
{
    public function sendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Générer un code à 6 chiffres
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Générer un token unique
        $token = Str::random(60);

        // Enregistrer le code et le token dans la base de données
        DB::table('email_verification_codes')->updateOrInsert(
            ['email' => $request->email],
            [
                'code' => $code,
                'token' => $token,
                'expires_at' => Carbon::now()->addMinutes(10),
                'verified' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        );

        // Envoyer l'email avec le code
        Mail::send('emails.verification-code', ['code' => $code], function($message) use ($request) {
            $message->to($request->email)
                   ->subject('Code de vérification - Khaleen Schools');
        });

        return response()->json([
            'message' => 'Code de vérification envoyé',
            'token' => $token
        ]);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'token' => 'required|string'
        ]);

        $verification = DB::table('email_verification_codes')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$verification) {
            return response()->json([
                'message' => 'Données de vérification invalides'
            ], 400);
        }

        if (Carbon::parse($verification->expires_at)->isPast()) {
            return response()->json([
                'message' => 'Le code de vérification a expiré'
            ], 400);
        }

        if ($verification->code !== $request->code) {
            return response()->json([
                'message' => 'Code de vérification incorrect'
            ], 400);
        }

        // Marquer comme vérifié
        DB::table('email_verification_codes')
            ->where('email', $request->email)
            ->update(['verified' => true]);

        return response()->json([
            'message' => 'Email vérifié avec succès'
        ]);
    }
}
