<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function iniciar_sesion(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'usuario' => 'required',
                'password' => 'required'
            ], [
                'usuario.required' => 'Debe ingresar usuario',
                'password.required' => 'Debe ingresar contraseña'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'title' => '¡Ups!',
                    'message' => $validator->errors()->first(),
                    'type' => 'info'
                ], 422);
            }
            $user = Colaborador::where('correo_corporativo',$request->usuario)->first();
            if($user && password_verify($request->password,$user->password)){
                Auth::login($user);
            }else{
                return response()->json([
                    'title' => '¡Ups!',
                    'message' => 'Los datos ingresados de usuario y/o contraseña son incorrectos',
                    'type' => 'warning'
                ], 400);
            }
        } catch (\Throwable $th) {
            Log::channel('db_logs')->error($th->getMessage(), ['exception' => $th]);
            Auth::logout();
            return response()->json([
                'title' => '¡Error!',
                'message' => 'Ocurrió un error inesperado.',
                'type' => 'error'
            ], 500);
        }
    }

    public function modal_horario()
    {
        return view('login.modal_horario');
    }

    public function modal_fut()
    {
        return view('login.modal_fut');
    }

    public function home()
    {
        return 'Ya me loguee mano '.auth()->user()->apellido_paterno;
    }
}
