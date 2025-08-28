<?php

namespace App\Repositories;

use App\Models\CatTipoTransportacion;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class CatTipoTransportacionRepository extends BaseRepository implements CatTipoTransportacionRepositoryInterface
{
    public function __construct(CatTipoTransportacion $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('cotizacion.id','cotizacion.cliente_id','cotizacion.estatus'
        ,'cotizacion.num_personas','cotizacion.fecha_viaje_inicio','cliente.telefono','cliente.email'
        ,DB::raw('(CASE WHEN cotizacion.estatus = "0" THEN "Rechazada" WHEN cotizacion.estatus = "1" THEN "En proceso"
        WHEN cotizacion.estatus = "6" THEN "Enviada terminado" WHEN cotizacion.estatus = "2" THEN "Aprobada" 
        WHEN cotizacion.estatus = "3" THEN "Pagada" WHEN cotizacion.estatus = "4" THEN "Facturada"
        WHEN cotizacion.estatus = "5" THEN "Finalizada" WHEN cotizacion.estatus = "6" THEN "Erronea" END) AS nombre_estatus')
        ,DB::raw("CONCAT(cliente.nombre,' ', cliente.apellidos) AS nombre_cliente")
        ,DB::raw("CONCAT(users.nombre,' ', users.apellidos) AS nombre_ventas")
        ,DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS nombre_logistica"))
        ->join('users', 'users.id', 'cotizacion.ventas_usuario_id')
        ->join('users AS users2', 'users2.id', 'cotizacion.logistica_usuario_id')
        ->join('cliente', 'cliente.id', 'cotizacion.cliente_id')
        // ->where('cotizacion.estatus', 1)
        ->orderBy('cotizacion.id','DESC')
        ->get();
    }

    public function list_ventas()
    {
        return $this->model->select('cotizacion.id','cotizacion.cliente_id','cotizacion.estatus'
        ,'cotizacion.num_personas','cotizacion.fecha_viaje_inicio','cliente.telefono','cliente.email'
        ,DB::raw('(CASE WHEN cotizacion.estatus = "0" THEN "Rechazada" WHEN cotizacion.estatus = "1" THEN "En proceso"
        WHEN cotizacion.estatus = "6" THEN "Enviada terminado" WHEN cotizacion.estatus = "2" THEN "Aprobada" 
        WHEN cotizacion.estatus = "3" THEN "Pagada" WHEN cotizacion.estatus = "4" THEN "Facturada"
        WHEN cotizacion.estatus = "5" THEN "Finalizada" WHEN cotizacion.estatus = "6" THEN "Erronea" END) AS nombre_estatus')
        ,DB::raw("CONCAT(cliente.nombre,' ', cliente.apellidos) AS nombre_cliente")
        ,DB::raw("CONCAT(users.nombre,' ', users.apellidos) AS nombre_ventas")
        ,DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS nombre_logistica"))
        ->join('users', 'users.id', 'cotizacion.ventas_usuario_id')
        ->join('users AS users2', 'users2.id', 'cotizacion.logistica_usuario_id')
        ->join('cliente', 'cliente.id', 'cotizacion.cliente_id')
        ->where('cotizacion.estatus', '<>', 0)
        ->where('cotizacion.estatus', '<>', 1)
        ->where('cotizacion.estatus', '<>', 6)
        ->get();
    }

    public function list2($cotizacion_id)
    {
        return $this->model->select('cotizacion.id','cotizacion.cliente_id','cotizacion.estatus'
        ,'cotizacion.fecha_cotizacion','cotizacion.num_personas','cotizacion.fecha_viaje_fin'
        ,'cotizacion.porcentaje_anticipo','cotizacion.total','cotizacion.total_proveedor','cotizacion.porcentaje_descuento'
        ,'cotizacion.num_personas','cotizacion.fecha_viaje_inicio','cliente.telefono','cliente.email'
        ,DB::raw('(CASE WHEN cotizacion.estatus = "0" THEN "Rechazada" WHEN cotizacion.estatus = "1" THEN "Enviada sin terminar"
        WHEN cotizacion.estatus = "6" THEN "Enviada terminado" WHEN cotizacion.estatus = "2" THEN "Aprobada y en proceso" 
        WHEN cotizacion.estatus = "3" THEN "Pagada" WHEN cotizacion.estatus = "4" THEN "Facturada"
        WHEN cotizacion.estatus = "5" THEN "Finalizada" WHEN cotizacion.estatus = "6" THEN "Erronea" END) AS nombre_estatus')
        ,DB::raw("CONCAT(cliente.nombre,' ', cliente.apellidos) AS nombre_cliente")
        ,DB::raw("CONCAT(users.nombre,' ', users.apellidos) AS nombre_ventas")
        ,DB::raw("CONCAT(users2.nombre,' ', users2.apellidos) AS nombre_logistica"))
        ->join('users', 'users.id', 'cotizacion.ventas_usuario_id')
        ->join('users AS users2', 'users2.id', 'cotizacion.logistica_usuario_id')
        ->join('cliente', 'cliente.id', 'cotizacion.cliente_id')
        // ->where('cotizacion.estatus', 1)
        ->where('cotizacion.id', $cotizacion_id)
        ->first();
    }

    public function costo_cliente($cotizacion_id)
    {
        return $this->model->select('porcentaje_ganancia')
        ->where('id', $cotizacion_id)
        // ->where('estatus', 1)
        ->first();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }

    public function gama($ciudad_id)
    {
        return DB::table('hoteles')
        ->select('gama')
        ->where('id_ciudad', $ciudad_id)
        ->distinct()->get();
    }

    public function detalle_hotel($gama_id, $ciudad_id)
    {
        return DB::table('hoteles')
        ->select('detalle_hotel.id','detalle_hotel.nombre AS detalle_nombre')
        ->join('detalle_hotel','detalle_hotel.id','hoteles.detalle')
        ->where('gama', $gama_id)
        ->where('id_ciudad', $ciudad_id)
        ->distinct()->get();
    }

    public function valoracion($gama_id, $ciudad_id, $detalle_id)
    {
        return DB::table('hoteles')
        ->select('hoteles.valoracion')
        ->where('gama', $gama_id)
        ->where('id_ciudad', $ciudad_id)
        ->where('detalle', $detalle_id)
        ->distinct()->get();
    }

    public function hotel($gama_id, $ciudad_id, $detalle_id, $valoracion)
    {
        return DB::table('hoteles')
        ->select('hoteles.hotel','hoteles.id')
        ->where('gama', $gama_id)
        ->where('id_ciudad', $ciudad_id)
        ->where('detalle', $detalle_id)
        ->where('valoracion', $valoracion)
        ->distinct()->get();
    }

    public function hotel2($ciudad_id)
    {
        return DB::table('hoteles')
        ->select('hoteles.hotel','hoteles.id')
        ->where('id_ciudad', $ciudad_id)
        ->distinct()->get();
    }
}