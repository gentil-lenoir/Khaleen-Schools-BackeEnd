<?php

namespace App\Http\Controllers\School\Prefet;

use Illuminate\Http\Request;
use App\Models\Eleves;
use App\Models\Enseignant;
use App\Models\Classe;
use App\Models\Cours;
use App\Models\MailAdress;
use App\Models\Staffs;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ConsoleController extends Controller
{
    // ======= ÉLÈVES =======
    public function listEleves()
    {
        return response()->json(Eleves::with('classe')->get());
    }

    public function addEleve(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:100',
                'post_nom' => 'required|string|max:100',
                'prenom' => 'required|string|max:100',
                'email' => 'required|email|unique:eleves,email',
                'telephone' => 'required|string|max:20',
                'classe_id' => 'required|exists:classes,id',
                'date_naissance' => 'required|date',
                'parent_nom' => 'required|string|max:100',
                'parent_email' => 'nullable|email|max:150',
                'parent_telephone' => 'nullable|string|max:20',
                'origine' => 'nullable|string|max:100',
                'etat' => 'nullable|string|max:50',
                'school_id' => 'required|exists:users,id',
                'sexe' => 'nullable|in:masculin,feminin,autre',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);
            \log::warn('Erreur 422 : ', $e);
        }

        $student_roll_number = str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);

        $eleve = Eleves::create([
            $validated,
            'student_roll_number' => $student_roll_number,
        ]);

        if($request->email){
            try {
                MailAdress::create(['emails' => $request->email]);
                MailAdress::create(['emails' => $request->parent_email]);
            } catch (\Throwable $th) {
                \Log::warning('Échec de l\'ajout MailAdress: ' . $th->getMessage());
            }
        }

            $school = User::find($eleve->school_id);
        try {
            Mail::send('emails.welcome_student', ['school' => $school, 'eleve' => $eleve], function ($message) use ($eleve) {
                $message->to($eleve->email, $eleve->prenom . ' ' . $eleve->nom)
                        ->subject("🎉 Inscription réussi");
            });

            Mail::send('emails.parent_of_student_register_confirmation', ['school' => $school, 'eleve' => $eleve], function ($message) use ($eleve) {
                $message->to($eleve->email, $eleve->prenom . ' ' . $eleve->nom)
                        ->subject("Félicitations 🎉 Inscription réussi");
            });
        } catch (\Exception $e) {
            \Log::error("Erreur lors de l'envoi de l'email à {$eleve->email} : " . $e->getMessage());
        }

        return response()->json([
            'message' => '✅ Élève ajouté avec succès',
            'eleve' => $eleve
        ]);
    }


    // ======= ENSEIGNANTS =======
    public function listEnseignants()
    {
        return response()->json(Enseignant::all());
    }

    public function addEnseignant(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'post_nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:enseignants,email',
            'telephone' => 'required|string|max:20',
            'matiere' => 'required|string|max:100',
            'specialite' => 'nullable|string|max:150',
            'salaire' => 'required|numeric|min:0',
            'school_id' => 'required|exists:users,id',
        ]);

        $enseignant = Enseignant::create($request->all());

        try {
            MailAdress::create([
                'emails' => $request->email,
            ]);
        } catch (\Throwable $th) {
            \Log::warning('Échec de l\'ajout de l\'adresse e-mail dans MailAdress: ' . $th->getMessage());
        };

        return response()->json([
            'message' => '✅ Enseignant ajouté avec succès',
            'enseignant' => $enseignant
        ]);
    }


    // ======= CLASSES =======
    public function listClasses()
    {
        return response()->json(Classe::with('profPrincipal')->get());
    }

    public function addClasse(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'niveau' => 'required|string|max:20',
            'prof_principal_id' => 'nullable|exists:enseignants,id',
            'effectif_max' => 'required|integer|min:1',
            'school_id' => 'required|exists:users,id',
        ]);

        $classe = Classe::create($request->all());

        return response()->json([
            'message' => '✅ Classe ajoutée avec succès',
            'classe' => $classe
        ]);
    }


    // ======= COURS =======
    public function listCours()
    {
        return response()->json(Cours::with(['enseignant', 'classe'])->get());
    }

    public function addCours(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'classe_id' => 'required|exists:classes,id',
            'horaire' => 'required|string|max:255',
            'salle' => 'required|string|max:50',
            'school_id' => 'required|exists:users,id',
        ]);

        $cours = Cours::create($request->all());

        return response()->json([
            'message' => '✅ Cours ajouté avec succès',
            'cours' => $cours
        ]);
    }


    // ======= STAFF =======
    public function listStaffs()
    {
        return response()->json(Staffs::all());
    }

    public function addStaff(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'post_nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'poste' => 'required|exists:postes,name',
            'salaire' => 'required|numeric|min:0',
            'etat_civil' => 'nullable|string|max:50',
            'origine' => 'nullable|string|max:100',
            'adresse' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:staffs,email',
            'telephone' => 'nullable|string|max:20',
            'school_id' => 'required|exists:users,id',
        ]);

        $staff = Staffs::create($request->all());

        try {
            MailAdress::create([
                'emails' => $request->email,
            ]);
        } catch (\Throwable $th) {
            \Log::warning('Échec de l\'ajout de l\'adresse e-mail dans MailAdress: ' . $th->getMessage());
        };

        return response()->json([
            'message' => '✅ Personnel ajouté avec succès',
            'staff' => $staff
        ]);
    }
}
