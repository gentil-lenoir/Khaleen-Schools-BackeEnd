<?php

// use App\Http\Controllers\Auth\CheckRegistration;
use App\Http\Controllers\CheckRegistration;
use App\Http\Controllers\School\Prefet\ConsoleController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\sendMailController;
use App\Models\ContactUs;
use App\Models\Eleves;
use App\Models\MailAdress;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/check_registration', [CheckRegistration::class, 'index'])->name('check.registration');

// Routes de vérification d'email
Route::post('/email/send-verification', [EmailVerificationController::class, 'sendVerificationCode']);
Route::post('/email/verify', [EmailVerificationController::class, 'verifyCode']);

Route::post('/contact-us', [ContactUsController::class, 'store']);

Route::post('/admin/{adminkey}/select/users', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };

    $users = User::all();

    return response()->json([
        'message' => 'Liste des utilisateurs récupérée avec succès',
        'data' => $users
    ]);
});
Route::post('/admin/{adminkey}/count/users', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };
    
    $users = User::count();

    return response()->json([
        'message' => 'Liste des utilisateurs récupérée avec succès',
        'data' => $users
    ]);
});

Route::post('/admin/{adminkey}/count/students', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };
    
    $students = Eleves::count();

    return response()->json([
        'message' => 'Liste des éleves récupérée avec succès',
        'data' => $students
    ]);
});

Route::post('/admin/{adminkey}/count/messages', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };
    
    $messages = ContactUs::count();

    return response()->json([
        'message' => 'Liste des utilisateurs récupérée avec succès',
        'data' => $messages,
    ]);
});

Route::post('/admin/{adminkey}/count/emails', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };
    
    $emails = MailAdress::count();

    return response()->json([
        'message' => 'Liste des utilisateurs récupérée avec succès',
        'data' => $emails,
    ]);
});
Route::post('/admin/{adminkey}/select/emails', function ($adminkey) {

    if($adminkey != env('ADMIN_KEY')) {
        return response()->json([
            'error' => 'Clé admin invalide',
        ], 403);
    };

    $emails = MailAdress::all();

    return response()->json([
        'message' => 'Liste des utilisateurs récupérée avec succès',
        'data' => $emails,
    ]);
});

// DEFINITION DE LA VARIABLE POUR ADMIN KEY
$env_admin_key = env('ADMIN_KEY');

Route::post("/admin/$env_admin_key/send/mail/to_schools", [sendMailController::class, 'send_to_schools']);
Route::post("/admin/$env_admin_key/send/mail/to_personnal_mails", [sendMailController::class, 'send_to_personnals']);

Route::post("/school/$env_admin_key/auth/login", function (Request $request) {
    $request->validate([ 
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();
    
    if (!$user) {
        return response()->json(['message' => 'Utilisateur non trouvé'], 401);
    }

    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Identifiants incorrects'], 401);
    }

    $user = Auth::user();
    
    // Créer un vrai token Sanctum
    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'message' => 'Connexion réussie',
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
        'token' => $token // Vrai token Sanctum
    ]);
});
// Route::post("/school/auth/login", function (Request $request) {
//     $request->validate([ 
//         'email' => 'required|email',
//         'password' => 'required|string',
//     ]);

//     // DEBUG
//     \Log::info('Tentative de connexion:', $request->all());
//     \Log::info('Email reçu: ' . $request->email);

//     // Vérifier si l'utilisateur existe
//     $user = \App\Models\User::where('email', $request->email)->first();
    
//     if (!$user) {
//         \Log::info('Utilisateur non trouvé: ' . $request->email);
//         return response()->json([
//             'message' => 'Utilisateur non trouvé'
//         ], 401);
//     }

//     \Log::info('Utilisateur trouvé: ' . $user->email);

//     if (!Auth::attempt($request->only('email', 'password'))) {
//         \Log::info('Mot de passe incorrect pour: ' . $request->email);
//         return response()->json([
//             'message' => 'Identifiants incorrects'
//         ], 401);
//     }

//     $user = Auth::user();
//     \Log::info('Connexion réussie pour: ' . $user->email);

//     return response()->json([
//         'message' => 'Connexion réussie',
//         'user' => [
//             'id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,
//         ],
//         'token' => 'auth-token-' . time()
//     ]);
// });


Route::get('/school/{id}/logo', [App\Http\Controllers\LogoController::class, 'getLogo']);


Route::post("/school/$env_admin_key/register/eleve", [ConsoleController::class, 'addEleve']);
Route::post("/school/$env_admin_key/register/enseignant", [ConsoleController::class, 'addEnseignant']);
Route::post("/school/$env_admin_key/register/classe", [ConsoleController::class, 'addClasse']);
Route::post("/school/$env_admin_key/register/cours", [ConsoleController::class, 'addCours']);
Route::post("/school/$env_admin_key/register/staff", [ConsoleController::class, 'addStaff']);

Route::get("/school/{school_id}/$env_admin_key/lists", function ($school_id) {
    $eleves = \App\Models\Eleves::where('school_id', $school_id)->get();
    $enseignants = \App\Models\Enseignant::where('school_id', $school_id && 'role', 'teacher')->get();
    $classes = \App\Models\Classe::where('school_id', $school_id)->get();
    $cours = \App\Models\Cours::where('school_id', $school_id)->get();
    $staffs = \App\Models\Staffs::where('school_id', $school_id)->get();

    return response()->json([
        'message' => 'Listes récupérées avec succès',
        'data' => [
            'eleves' => $eleves,
            'enseignants' => $enseignants,
            'classes' => $classes,
            'cours' => $cours,
            'staffs' => $staffs,
        ],
    ]);
});

Route::get("/school/{school_id}/$env_admin_key/counts", function ($school_id) {

    $elevesCount = \App\Models\Eleves::where('school_id', $school_id)->count();
    $enseignantsCount = \App\Models\Enseignant::where('school_id', $school_id)->count();
    $classesCount = \App\Models\Classe::where('school_id', $school_id)->count();
    $coursCount = \App\Models\Cours::where('school_id', $school_id)->count();
    $staffsCount = \App\Models\Staffs::where('school_id', $school_id)->count();

    return response()->json([
        'message' => 'Comptes récupérés avec succès',
        'data' => [
            'eleves' => $elevesCount,
            'enseignants' => $enseignantsCount,
            'classes' => $classesCount,
            'cours' => $coursCount,
            'staffs' => $staffsCount,
        ],
    ]);
});