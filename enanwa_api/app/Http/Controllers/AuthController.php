<?php

// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Log de debug pour vérifier que la requête arrive bien
        Log::info('📥 Requête d\'inscription reçue', [
            'name' => $request->name,
            'email' => $request->email
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            Log::warning('❌ Validation échouée', $validator->errors()->toArray());
            return response()->json($validator->errors(), 422);
        }

        // Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Log::info('✅ Utilisateur créé avec succès', ['user_id' => $user->id]);

        // Génération du token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Envoi de l'email de bienvenue
        try {
            Log::info('📧 Tentative d\'envoi d\'email à: ' . $user->email);
            Mail::to($user->email)->send(new WelcomeMail($user->name));
            Log::info('✅ Email envoyé avec succès à: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
            // On continue quand même, l'inscription est réussie même si l'email échoue
        }

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie ! Vérifiez votre email.',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::where('email', $request['email'])->firstOrFail();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Hi ' . $user->name,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => __($status),
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => __($status),
        ], 422);
    }
}
