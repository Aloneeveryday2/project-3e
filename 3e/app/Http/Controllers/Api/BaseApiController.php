<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaseApiController extends Controller
{
    /**
     * Vérifier l'authentification
     */
    protected function checkAuth()
    {
        if (!Auth::check()) {
            return $this->errorResponse('Non authentifié', 401);
        }
        return null;
    }

    /**
     * Vérifier le rôle de l'utilisateur
     */
    protected function checkRole($roleId)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $user = Auth::user();
        if ($user->role_id !== $roleId) {
            return $this->errorResponse('Accès non autorisé', 403);
        }
        return null;
    }

    /**
     * Obtenir l'utilisateur authentifié
     */
    protected function getAuthenticatedUser()
    {
        return Auth::user();
    }

    /**
     * Réponse de succès
     */
    protected function successResponse($data = null, $message = 'Succès', $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Réponse d'erreur
     */
    protected function errorResponse($message = 'Erreur', $statusCode = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}