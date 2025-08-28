<?php

namespace App\Repositories;

use App\Models\MesaAyuda;
use App\Models\TipoUsuario;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class MesaAyudaRepository extends BaseRepository implements MesaAyudaRepositoryInterface
{
    public function __construct(MesaAyuda $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos, ' / ',entidad.entidad) AS envia_mesa")
        ,'mesa_ayuda.descripcion','entidad.entidad AS entidad','mesa_ayuda.id AS mesa_id'
        ,'estatus_ticket.estatus','mesa_ayuda.asunto','mesa_ayuda.fecha','mesa_ayuda.hora','mesa_ayuda.estatus AS mesa_estatus'
        ,DB::raw("CONCAT(mesa_ayuda.fecha,' / ', mesa_ayuda.hora) AS fecha_hora")
        ,'mesa_ayuda.observaciones',DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS responde_mesa"))
        ->join('users', 'users.id','mesa_ayuda.envia')
        ->join('entidad', 'entidad.id','mesa_ayuda.entidad_id')
        ->join('estatus_ticket', 'estatus_ticket.id','mesa_ayuda.estatus')
        ->leftjoin('users as users2', 'users2.id','mesa_ayuda.responde')
        ->get();
    }

    public function list2($id)
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos, ' / ',entidad.entidad) AS envia_mesa")
        ,'mesa_ayuda.descripcion','entidad.entidad AS entidad','mesa_ayuda.id AS mesa_id'
        ,'estatus_ticket.estatus','mesa_ayuda.asunto','mesa_ayuda.fecha','mesa_ayuda.hora','mesa_ayuda.fecha_act','mesa_ayuda.hora_act'
        ,DB::raw("CONCAT(mesa_ayuda.fecha,' / ', mesa_ayuda.hora) AS fecha_hora")
        ,DB::raw("CONCAT(mesa_ayuda.fecha_act,' / ', mesa_ayuda.hora_act) AS fecha_hora_act")
        ,'cliente.nombre AS nombre_cliente','cliente.rfc','cliente.contacto','cliente.telefono'
        ,'cliente.direccion','cliente.email','entidad2.entidad AS entidad_cliente'
        ,'mesa_ayuda.observaciones',DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS responde_mesa"))
        ->join('users', 'users.id','mesa_ayuda.envia')
        ->join('entidad', 'entidad.id','mesa_ayuda.entidad_id')
        ->join('estatus_ticket', 'estatus_ticket.id','mesa_ayuda.estatus')
        ->join('cliente', 'cliente.id','mesa_ayuda.cliente_id')
        ->leftjoin('users as users2', 'users2.id','mesa_ayuda.responde')
        ->leftjoin('entidad as entidad2', 'entidad2.id','cliente.estado')
        ->where('mesa_ayuda.id', $id)
        ->first();
    }

    public function list3($id)
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos, ' / ',entidad.entidad) AS envia_mesa")
        ,'mesa_ayuda.descripcion','entidad.entidad AS entidad','mesa_ayuda.id AS mesa_id'
        ,'estatus_ticket.estatus','mesa_ayuda.asunto','mesa_ayuda.fecha','mesa_ayuda.hora'
        ,DB::raw("CONCAT(mesa_ayuda.fecha,' / ', mesa_ayuda.hora) AS fecha_hora")
        ,DB::raw("CONCAT(mesa_ayuda.fecha_act,' / ', mesa_ayuda.hora_act) AS fecha_hora_act")
        ,'mesa_ayuda.observaciones',DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS responde_mesa"))
        ->join('users', 'users.id','mesa_ayuda.envia')
        ->join('entidad', 'entidad.id','mesa_ayuda.entidad_id')
        ->join('estatus_ticket', 'estatus_ticket.id','mesa_ayuda.estatus')
        ->leftjoin('users as users2', 'users2.id','mesa_ayuda.responde')
        ->where('mesa_ayuda.id', $id)
        ->get();
    }

    public function list4($id)
    {
        return $this->model->select(DB::raw("CONCAT(users.nombre,' ', users.apellidos, ' / ',entidad.entidad) AS envia_mesa")
        ,'mesa_ayuda.descripcion','entidad.entidad AS entidad','mesa_ayuda.id AS mesa_id'
        ,'estatus_ticket.estatus','mesa_ayuda.asunto','mesa_ayuda.fecha','mesa_ayuda.hora','mesa_ayuda.estatus AS mesa_estatus'
        ,DB::raw("CONCAT(mesa_ayuda.fecha,' / ', mesa_ayuda.hora) AS fecha_hora")
        ,'mesa_ayuda.observaciones',DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS responde_mesa"))
        ->join('users', 'users.id','mesa_ayuda.envia')
        ->join('entidad', 'entidad.id','mesa_ayuda.entidad_id')
        ->join('estatus_ticket', 'estatus_ticket.id','mesa_ayuda.estatus')
        ->leftjoin('users as users2', 'users2.id','mesa_ayuda.responde')
        ->where('users.id',$id)
        ->get();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }
}