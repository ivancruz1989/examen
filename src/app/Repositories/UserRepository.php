<?php

namespace App\Repositories;

use App\Models\Usuario;
use App\Models\TipoUsuario;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(Usuario $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos) AS nombre_completo")
        ,'depto.depto','users.id AS user_id','users.usuario'
        ,'users.estatus AS estatus_user','users.whatsapp')
        ->join('depto', 'depto.id','users.depto_id')
        ->get();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }

    public function busqueda_avanzado($id)
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos) AS nombre_completo")
        ,'depto.depto','users.id AS user_id','users.usuario','users.nombre','users.apellidos','users.domicilio','users.email','users.bio'
        ,'users.estatus AS estatus_user','users.whatsapp','users.telefono','users.skype','users.curp','users.rfc','users.pasaporte'
        ,'depto.id AS depto_id','users.imagen_perfil','users.whatsapp_empresarial','users.telefono_empresarial','users.email_empresarial'
        ,'users.nombre_referencia_personal','users.tel_referencia_personal','users.tel_referencia_familiar','users.nombre_referencia_familiar')
        ->join('depto', 'depto.id','users.depto_id')
        ->where('users.id', $id)
        ->first();
    }
}