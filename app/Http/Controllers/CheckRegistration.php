<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MailAdress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class CheckRegistration extends Controller
{
    public function index(Request $request)
    {
        $json = $request->query('json') ?? $request->query('data');

        if (!$json) {
            return response()->json([
                'message' => 'Aucune donnée reçue.',
                'data' => null,
                'plan' => null
            ], 400);
        }

        $decoded = json_decode($json, true);

        if (!$decoded || !isset($decoded['plan'])) {
            return response()->json([
                'message' => 'Format JSON invalide ou plan manquant.',
                'data' => null,
                'plan' => null
            ], 422);
        }

        $validator = Validator::make($decoded, [
            'plan' => 'required|in:starter,pro,high',
            'schoolInfo.name' => 'required|string|max:255',
            'contact.email' => 'required|email',
            'contact.phone' => 'required|string',
            'contact.country' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $validator->errors(),
                'data' => $decoded,
                'plan' => $decoded['plan']
            ], 422);
        }

        $email = $decoded['contact']['email'];
        $existingUser = User::where('email', $email)->first();
        
        if ($existingUser) {
            return response()->json([
                'message' => 'Cet email est déjà utilisé par un établissement.',
                'data' => null,
                'plan' => $decoded['plan']
            ], 422);
        }

        $this->addEmailToMailAddress($email, $decoded['schoolInfo']['name']);

        $publicKey = 'PUB-' . strtoupper(Str::random(16));
        $secretKey = 'SEC-' . strtoupper(Str::random(32));
        $paymentState = false;

        $logoPath = null;
        if (isset($decoded['schoolInfo']['logo']) && $decoded['schoolInfo']['logo']) {
            $logoPath = $this->saveLogo($decoded['schoolInfo']['logo'], $decoded['schoolInfo']['name']);
        }

        try {
            MailAdress::create([
                'emails' => $email,
            ]);
        } catch (\Throwable $th) {
            \log::warning("Erreur lors de l'ajout de l'email à MailAdress: " . $th->getMessage());
        }
        $school = User::create([
            'plan' => $decoded['plan'],

            'logo' => $logoPath, 

            'name' => $decoded['schoolInfo']['name'],
            'sigle' => $decoded['schoolInfo']['acronym'] ?? null,
            'devise' => $decoded['schoolInfo']['motto'] ?? null,
            'levels' => $decoded['schoolInfo']['educationLevel'] ?? null,
            'type' => $decoded['schoolInfo']['schoolType'] ?? null,
            'religion' => $decoded['schoolInfo']['religion'] ?? null,
            'founding_year' => $decoded['schoolInfo']['foundingYear'] ?? null,

            'email' => $email,
            'phone' => $decoded['contact']['phone'],
            'address' => $decoded['contact']['address'] ?? null,
            'po_box' => $decoded['contact']['poBox'] ?? null,
            'city' => $decoded['contact']['city'] ?? null,
            'province' => $decoded['contact']['province'] ?? null,
            'country' => $decoded['contact']['country'],

            'staff_students' => $decoded['staff']['students'] ?? null,
            'staff_teachers' => $decoded['staff']['teachers'] ?? null,
            'staff_admin' => $decoded['staff']['admin'] ?? null,
            'staff_support' => $decoded['staff']['support'] ?? null,

            'finance_budget' => $decoded['finances']['budget'] ?? null,
            'finance_funding' => $decoded['finances']['funding'] ?? null,

            'social_facebook' => $decoded['socials']['facebook'] ?? null,
            'social_youtube' => $decoded['socials']['youtube'] ?? null,
            'social_linkedin' => $decoded['socials']['linkedin'] ?? null,
            'social_instagram' => $decoded['socials']['instagram'] ?? null,
            'social_other' => $decoded['socials']['other'] ?? null,

            'public_key' => $publicKey,
            'secret_key' => $secretKey,
            'payment_state' => $paymentState,

            'password' => Hash::make($decoded['password']),

            'json_timestamp' => now(),
        ]);

        // 7️⃣ Envoyer les emails de notification
        $this->sendRegistrationEmails($school, $decoded);

        // 8️⃣ Réponse JSON finale
        return response()->json([
            'message' => 'Établissement enregistré avec succès.',
            'data' => $school,
            'plan' => $decoded['plan'],
            'keys' => [
                'public_key' => $publicKey,
                'secret_key' => $secretKey,
            ],
            'payment_state' => $paymentState // ← FALSE
        ]);
    }

    /**
     * Ajoute l'email à la table MailAddress s'il n'existe pas
     */
    private function addEmailToMailAddress($email, $schoolName)
    {
        // Vérifier si le modèle MailAddress existe
        if (!class_exists('App\Models\MailAdress')) {
            \Log::warning('Modèle MailAdress non trouvé');
            return;
        }

        try {
            $existingMail = MailAdress::where('email', $email)->first();
            
            if (!$existingMail) {
                MailAdress::create([
                    'emails' => $email,
                ]);
                \Log::info("Email ajouté à MailAddress: {$email}");
            }
        } catch (\Exception $e) {
            \Log::error("Erreur lors de l'ajout à MailAddress: " . $e->getMessage());
        }
    }

    /**
     * Envoie les emails de notification
     */
    private function sendRegistrationEmails($school, $decoded)
    {
        try {
            // Email à l'administrateur (khaleen.sites@outlook.com)
            Mail::send('emails.admin_notification', [
                'school' => $school,
                'data' => $decoded
            ], function ($message) use ($school) {
                $message->to('khaleen.sites@outlook.com')
                        ->subject('🎉 Nouvelle inscription - ' . $school->name)
                        ->from('khaleen.sites@outlook.com', 'Khaleen Schools');
            });

            // Email de bienvenue à l'établissement
            Mail::send('emails.welcome_school', [
                'school' => $school,
                'data' => $decoded
            ], function ($message) use ($school) {
                $message->to($school->email)
                        ->subject('Bienvenue sur Khaleen Schools - ' . $school->name)
                        ->from('khaleen.sites@outlook.com', 'Khaleen Schools Support');
            });

            \Log::info("Emails envoyés pour l'inscription: {$school->email}");

        } catch (\Exception $e) {
            \Log::error("Erreur envoi email inscription: " . $e->getMessage());
            // Ne pas bloquer l'inscription si l'email échoue
        }
    }
    private function saveLogo($base64Logo, $schoolName)
    {
    try {
        // Vérifier si c'est une image base64 valide
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Logo, $type)) {
            $data = substr($base64Logo, strpos($base64Logo, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, gif
            
            // Vérifier le type d'image
            if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
                throw new \Exception('Type d\'image non supporté');
            }
            
            $data = base64_decode($data);
            
            if ($data === false) {
                throw new \Exception('Échec du décodage base64');
            }
            
            // Créer le nom du fichier
            $filename = 'logo-' . Str::slug($schoolName) . '-' . time() . '.' . $type;
            $path = 'schools/logos/' . $filename;
            
            // Sauvegarder le fichier
            \Storage::disk('public')->put($path, $data);
            
            return $path;
        }
    } catch (\Exception $e) {
        \Log::error('Erreur sauvegarde logo: ' . $e->getMessage());
    }

    return null;
    }
}