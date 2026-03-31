<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    //RESPUESTA EN ERROR DE VALIDACIONES
    public function responseValidation($message = '')
    {
        return response()->json([
            'title' => '¡Ups!',
            'message' => $message,
            'type' => 'info'
        ], 422);
    }
    //RESPUESTA EN ERROR DE LÓGICA
    public function responseWarning($message = '')
    {
        return response()->json([
            'title' => '¡Ups!',
            'message' => $message,
            'type' => 'warning'
        ], 400);
    }
    //RESPUESTA EN ERROR GRAVE
    public function responseError($title='¡Error!', $message = 'Ocurrió un error inesperado.')
    {
        return response()->json([
            'title' => $title,
            'message' => $message,
            'type' => 'error'
        ], 500);
    }
}
