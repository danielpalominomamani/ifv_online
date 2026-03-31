<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Colaborador extends Authenticatable
{
    protected $connection = 'snappy_mysql';
    protected $table = 'colaborador';
    protected $primaryKey = 'id_colaborador';

    protected $fillable = [
        'id_empresa',
        'id_sede',
        'id_perfil',
        'id_cargo_foto',
        'apellido_paterno',
        'apellido_materno',
        'nombres',
        'dni',
        'fec_nacimiento',
        'correo_personal',
        'celular',
        'direccion',
        'id_departamento',
        'id_provincia',
        'id_distrito',
        'codigo_gll',
        'codigo_glla',
        'inicio_funciones',
        'fin_funciones',
        'nickname',
        'correo_corporativo',
        'usuario',
        'password',
        'password_desencriptado',
        'banco',
        'cuenta_bancaria',
        'foto',
        'observaciones',
        'archivo_dni',
        'cv',
        'comentariog',
        'fecha_validacion',
        'validar_modal_extranet',
        'estado',
        'fec_reg',
        'user_reg',
        'fec_act',
        'user_act',
        'fec_eli',
        'user_eli'
    ];
}
