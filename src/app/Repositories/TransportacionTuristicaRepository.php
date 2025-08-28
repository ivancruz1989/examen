<?php

namespace App\Repositories;

use App\Models\TranspTuristica;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class TransportacionTuristicaRepository extends BaseRepository implements TransportacionTuristicaRepositoryInterface
{
    public function __construct(TranspTuristica $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('ciudades.ciudad','transp_turistica.nombre AS transportacion'
        ,'transp_turistica.clave','transp_turistica.id')
        ->join('ciudades','ciudades.id','transp_turistica.ciudad_id')
        ->where('transp_turistica.estatus', 1)
        ->get();
    }

    public function list_transportacion($cotizacion_id)
    {
        return $this->model->select('tipo_transportacion.tipo','aeropuertos.nombre AS origen','proveedores.proveedor'
        ,'transportacion_cot.fecha_salida','aeropuertos2.nombre AS destino','transportacion_cot.cant_maletas'
        ,'transportacion_cot.servicios_adicionales'
        ,DB::raw("CONCAT(FORMAT(transportacion_cot.precio, 2), ' ', monedas.clave) AS precio2"),'transportacion_cot.id AS transportacion_id'
        ,'transportacion_cot.descripcion','transportacion_cot.fecha','transportacion_cot.precio','transportacion_cot.estatus'
        // ,DB::raw('IF(transportacion_cot.tipo_transporte = 1, ciudades.ciudad, null) AS ciudad_origen')
        // ,DB::raw('IF(transportacion_cot.tipo_transporte = 1, ciudades2.ciudad, null) AS ciudad_destino')
        // ,DB::raw('IF(transportacion_cot.tipo_transporte = 2, ciudades0.ciudad, null) AS ciudad_origen')
        // ,DB::raw('IF(transportacion_cot.tipo_transporte = 2, ciudades02.ciudad, null) AS ciudad_destino')
        ,DB::raw('(CASE WHEN transportacion_cot.tipo_transporte = 1 THEN ciudades.ciudad
            WHEN transportacion_cot.tipo_transporte = 2 THEN ciudades0.ciudad END) AS ciudad_origen'),
        DB::raw('(CASE WHEN transportacion_cot.tipo_transporte = 1 THEN ciudades2.ciudad
            WHEN transportacion_cot.tipo_transporte = 2 THEN ciudades02.ciudad END) AS ciudad_destino')
        ,'transportacion_cot.id AS transportacion_id','transportacion_cot.tipo_cambio','transportacion_cot.moneda_id'
        ,'transportacion_cot.alojamiento_id')
        ->join('monedas','monedas.id','transportacion_cot.moneda_id')
        ->join('tipo_transportacion','tipo_transportacion.id','transportacion_cot.tipo_transporte')
        ->when('transportacion_cot.tipo_transporte == 1', function ($query){
            return $query->join('estaciones','estaciones.id','transportacion_cot.aeropuerto_origen')
                ->join('ciudades','ciudades.id','estaciones.ciudad_id')
                ->join('estaciones AS estaciones2','estaciones2.id','transportacion_cot.aeropuerto_destino')
                ->join('ciudades AS ciudades2','ciudades2.id','estaciones2.ciudad_id');
        })
        ->when('transportacion_cot.tipo_transporte == 2', function ($query){
            return $query->join('aeropuertos','aeropuertos.id','transportacion_cot.aeropuerto_origen')
                ->join('ciudades AS ciudades0','ciudades0.id','aeropuertos.ciudad_id')
                ->join('aeropuertos AS aeropuertos2','aeropuertos2.id','transportacion_cot.aeropuerto_destino')
                ->join('ciudades AS ciudades02','ciudades02.id','aeropuertos2.ciudad_id');
        })
        ->join('proveedores','proveedores.id','transportacion_cot.proveedor_id')
        ->where('transportacion_cot.estatus', 1)
        ->where('transportacion_cot.option', 'normal')
        ->where('transportacion_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('transportacion_cot.fecha_salida','asc')
        ->get();
    }

    public function list_transportacion0($cotizacion_id)
    {
        return $this->model->select('tipo_transportacion.tipo','aeropuertos.nombre AS origen','proveedores.proveedor','transportacion_cot.fecha_salida'
        ,'aeropuertos2.nombre AS destino',DB::raw("CONCAT(FORMAT(transportacion_cot.precio, 2), ' ', monedas.clave) AS precio2"),'transportacion_cot.id AS transportacion_id'
        ,'transportacion_cot.descripcion','transportacion_cot.fecha','transportacion_cot.precio','transportacion_cot.estatus'
        ,'transportacion_cot.id AS transportacion_id','transportacion_cot.tipo_cambio','transportacion_cot.moneda_id')
        ->join('monedas','monedas.id','transportacion_cot.moneda_id')
        ->join('tipo_transportacion','tipo_transportacion.id','transportacion_cot.tipo_transporte')
        ->join('aeropuertos','aeropuertos.id','transportacion_cot.aeropuerto_origen')
        ->join('aeropuertos AS aeropuertos2','aeropuertos2.id','transportacion_cot.aeropuerto_destino')
        ->join('proveedores','proveedores.id','transportacion_cot.proveedor_id')
        ->where('transportacion_cot.estatus', 1)
        ->where('transportacion_cot.option', 'extra')
        ->where('transportacion_cot.alojamiento_id', $cotizacion_id)
        ->get();
    }

    public function list_transportacion2($cotizacion_id)
    {
        return $this->model->select('tipo_transportacion.tipo','aeropuertos.nombre AS origen'
        ,'proveedores.proveedor','aeropuertos2.nombre AS destino','transportacion_cot.fecha_salida'
        ,'aeropuertos2.nombre AS destino',DB::raw("CONCAT(FORMAT(transportacion_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'transportacion_cot.id AS transportacion_id','transportacion_cot.descripcion','transportacion_cot.fecha'
        ,'transportacion_cot.precio','transportacion_cot.estatus','transportacion_cot.id AS transportacion_id'
        ,'transportacion_cot.tipo_cambio','transportacion_cot.moneda_id','ciudades.ciudad','hoteles.hotel'
        ,'ciudades.ciudad','alojamiento_cot.gama','alojamiento_cot.hotel_accor'
        ,DB::raw("CONCAT(alojamiento_cot.fecha_llegada, ' al ', alojamiento_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','transportacion_cot.moneda_id')
        ->join('tipo_transportacion','tipo_transportacion.id','transportacion_cot.tipo_transporte')
        ->join('aeropuertos','aeropuertos.id','transportacion_cot.aeropuerto_origen')
        ->join('aeropuertos AS aeropuertos2','aeropuertos2.id','transportacion_cot.aeropuerto_destino')
        ->join('proveedores','proveedores.id','transportacion_cot.proveedor_id')
        ->join('alojamiento_cot','alojamiento_cot.id','transportacion_cot.alojamiento_id')
        ->join('ciudades','ciudades.id','alojamiento_cot.ciudad_id')
        ->join('hoteles','hoteles.id','alojamiento_cot.hotel_id')
        ->where('transportacion_cot.estatus', 1)
        ->where('transportacion_cot.option', 'extra')
        ->where('transportacion_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(precio) * tipo_cambio AS total_precio"),'moneda_id','tipo_cambio')
        ->where('cotizacion_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo0($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(precio) * tipo_cambio AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('alojamiento_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo20($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(precio) * tipo_cambio AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo200($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(precio) * tipo_cambio AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('alojamiento_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo200_1($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(precio) AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('alojamiento_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function paged(int $start, int $length, string $order_by, string $order, string $search): array
    {
        $query =  $this->model
            ->select('companias.compania','cat_proveedores.nombre AS cat_proveedor','proveedores.proveedor'
            ,'transportacion_cot.descripcion','transportacion_cot.fecha','transportacion_cot.precio')
            ->join('companias','companias.id','transportacion_cot.compania_id')
            ->join('cat_proveedores','cat_proveedores.id','transportacion_cot.categoria_proveedor_id')
            ->join('proveedores','proveedores.id','transportacion_cot.proveedor_id')
            ->where('transportacion_cot.estatus', 1)
            ->skip($start)
            ->take($length);

        if (!empty($order_by))
            $query = $query->orderBy($order_by, $order);
        $query = $query->get();
        $count = $this->model->count();
        return [
            "data" => $query,
            "count" => $count
        ];
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }

    public function busqueda0($id)
    {
        return $this->model
        ->where('alojamiento_id', $id)
        ->first();
    }

    public function busqueda_all($id)
    {
        return $this->model
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}