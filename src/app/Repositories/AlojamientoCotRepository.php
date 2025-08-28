<?php

namespace App\Repositories;

use App\Models\AlojamientoCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class AlojamientoCotRepository extends BaseRepository implements AlojamientoCotRepositoryInterface
{
    public function __construct(AlojamientoCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad','proveedores.proveedor','alojamiento_cot.gama','alojamiento_cot.hotel_accor'
        ,DB::raw("FORMAT(alojamiento_cot.precio, 2) AS precio2"),'alojamiento_cot.id AS alojamiento_id','alojamiento_cot.transportacion_id'
        ,'alojamiento_cot.estatus','hoteles.hotel','alojamiento_cot.tipo_cambio','alojamiento_cot.moneda_id','tipo_habitacion.nombre AS tipo_habitacion'
        ,'alojamiento_cot.ver_hotel','alojamiento_cot.posicion','alojamiento_cot.precio','alojamiento_cot.descripcion_habitacion'
        ,'alojamiento_cot.fecha_llegada','alojamiento_cot.fecha_salida'
        ,DB::raw("CONCAT(FORMAT(alojamiento_cot.precio,2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("CONCAT(alojamiento_cot.fecha_llegada, ' al ', alojamiento_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','alojamiento_cot.moneda_id')
        ->join('ciudades','ciudades.id','alojamiento_cot.ciudad_id')
        ->join('hoteles','hoteles.id','alojamiento_cot.hotel_id')
        ->join('proveedores','proveedores.id','alojamiento_cot.proveedor_id')
        ->join('tipo_habitacion','tipo_habitacion.id','alojamiento_cot.tipo_habitacion')
        ->where('alojamiento_cot.estatus', 1)
        ->where('alojamiento_cot.option', 'normal')
        ->where('alojamiento_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('alojamiento_cot.fecha_salida','asc')
        ->get();
    }

    public function list2($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad','proveedores.proveedor','alojamiento_cot.gama','alojamiento_cot.hotel_accor'
        ,DB::raw("FORMAT(alojamiento_cot.precio, 2) AS precio2"),'alojamiento_cot.id AS alojamiento_id','tipo_transportacion.tipo'
        ,'alojamiento_cot.estatus','hoteles.hotel','alojamiento_cot.tipo_cambio','alojamiento_cot.moneda_id'
        ,'aeropuertos.nombre AS origen','aeropuertos2.nombre AS destino','transportacion_cot.fecha_salida','transportacion_cot.descripcion'
        ,DB::raw("CONCAT(FORMAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada),2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("CONCAT(alojamiento_cot.fecha_llegada, ' al ', alojamiento_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','alojamiento_cot.moneda_id')
        ->join('ciudades','ciudades.id','alojamiento_cot.ciudad_id')
        ->join('hoteles','hoteles.id','alojamiento_cot.hotel_id')
        ->join('proveedores','proveedores.id','alojamiento_cot.proveedor_id')
        ->join('transportacion_cot','transportacion_cot.id','alojamiento_cot.transportacion_id')
        ->join('tipo_transportacion','tipo_transportacion.id','transportacion_cot.tipo_transporte')
        ->join('aeropuertos','aeropuertos.id','transportacion_cot.aeropuerto_origen')
        ->join('aeropuertos AS aeropuertos2','aeropuertos2.id','transportacion_cot.aeropuerto_destino')
        ->where('alojamiento_cot.estatus', 1)
        ->where('alojamiento_cot.option', 'extra')
        ->where('alojamiento_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function list0($transportacion_id)
    {
        return $this->model->select('ciudades.ciudad','proveedores.proveedor'
        ,DB::raw("FORMAT(alojamiento_cot.precio, 2) AS precio2"),'alojamiento_cot.id AS alojamiento_id'
        ,'alojamiento_cot.transportacion_id','alojamiento_cot.id AS alojamiento_id'
        ,'alojamiento_cot.estatus','hoteles.hotel','alojamiento_cot.tipo_cambio','alojamiento_cot.moneda_id'
        ,DB::raw("CONCAT(FORMAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada),2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("CONCAT(alojamiento_cot.fecha_llegada, ' al ', alojamiento_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','alojamiento_cot.moneda_id')
        ->join('ciudades','ciudades.id','alojamiento_cot.ciudad_id')
        ->join('hoteles','hoteles.id','alojamiento_cot.hotel_id')
        ->join('proveedores','proveedores.id','alojamiento_cot.proveedor_id')
        ->where('alojamiento_cot.estatus', 1)
        ->where('alojamiento_cot.option', 'extra')
        ->where('alojamiento_cot.transportacion_id', $transportacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS total_precio")
        ,'moneda_id','tipo_cambio')
        ->where('cotizacion_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo0($transportacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('transportacion_id', $transportacion_id)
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

    public function busqueda_posicion($posicion)
    {
        return $this->model
        ->where('posicion', $posicion)
        ->first();
    }

    public function busqueda0($id)
    {
        return $this->model
        ->where('transportacion_id', $id)
        ->first();
    }

    public function busqueda_all($id)
    {
        return $this->model->select('*',DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}