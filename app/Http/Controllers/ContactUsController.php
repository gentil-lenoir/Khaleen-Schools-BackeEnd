<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ContactUs;
use App\Models\MailAdress;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{
    public function store(Request $request)
    {
        // 1️⃣ Validation directe du body JSON
        $validator = Validator::make($request->all(), [
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string',
            'message' => 'required|string',
            'phone' => 'nullable|string|max:20', // ← Rendre phone nullable
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Erreur de validation',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        // 2️⃣ Récupérer les données validées
        $validatedData = $validator->validated();

        // 3️⃣ Enregistrement en base
        $contact_us = ContactUs::create([
            'full_name' => $validatedData['fullName'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'] ?? null, // ← Utiliser l'opérateur null coalescent
            'subject' => $validatedData['subject'],
            'message' => $validatedData['message'],
        ]);

        try {
            MailAdress::create([
                'emails' => $validatedData['email'],
            ]);
        } catch (\Throwable $th) {
            \Log::warning('Email déjà existant dans mail_adresses: ' . $validatedData['email']);
        }

        // 4️⃣ Envoi des emails
        try {
            // Email vers l'expéditeur
            Mail::send('emails.sender-contact-us', ['name' => $validatedData['fullName']], function ($message) use ($validatedData) {
                $message->to($validatedData['email'])
                    ->subject($validatedData['fullName'] . ' — Votre message vers Khaleen Schools a été envoyé avec succès. Vous recevrez une réponse par email. Merci !');
            });

            // Email vers l'administrateur
            Mail::send('emails.recever-contact', [
                'full_name' => $validatedData['fullName'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'] ?? 'Non fourni', // ← Correction ici aussi
                'subject' => $validatedData['subject'],
                'message_content' => $validatedData['message']
            ], function ($message) {
                $message->to('khaleen.sites@outlook.com')
                    ->subject('📩 Nouveau message de contact reçu sur Khaleen Schools');
            });

        } catch (\Exception $e) {
            // Logger l'erreur mais ne pas bloquer la réponse
            \Log::error('Erreur envoi email contact: ' . $e->getMessage());
        }

        // 5️⃣ Réponse JSON
        return response()->json([
            'message' => 'Message reçu avec succès.',
            'data' => $contact_us
        ]);
    }
}