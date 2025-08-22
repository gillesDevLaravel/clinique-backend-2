<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
   protected function redirectTo($request)
     {
       // Forcer une réponse JSON 401 pour toutes les requêtes API
       if ($request->is('api/*')) {
        abort(response()->json([
            'message' => 'Unauthenticated.'
        ], 401));
           }

       // Si jamais c'est une requête web, on peut rediriger
          return route('login');
     }

}
