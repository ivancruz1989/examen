<?php

namespace App\Repositories;

use App\Models\TransportacionCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class TransportacionCotRepository extends BaseRepository implements TransportacionCotRepositoryInterface
{
    public function __construct(TransportacionCot $model)
    {
        parent::__construct($model);
    }

    public function list_transportacion($cotizacion_id)
    {
        return $this->model->select(
            'tipo_transportacion.tipo',
            'aeropuertos.nombre AS origen',
            'proveedores.proveedor',
            'transportacion_cot.fecha_salida',
            'aeropuertos2.nombre AS destino',
            'transportacion_cot.cant_maletas',
            'transportacion_cot.servicios_adicionales',
            'transportacion_cot.fecha_llegada',
            'transportacion_cot.hora_llegada',
            'transportacion_cot.hora_salida',
            'transportacion_cot.ver_hotel_zona',
            'transportacion_cot.zona_dia_salida',
            'transportacion_cot.zona_dia_llegada',
            'transportacion_cot.kg_maletas',
            'transportacion_cot.precio',
            DB::raw("CONCAT(transportacion_cot.fecha_salida, ' al ', transportacion_cot.fecha_llegada) AS fechas"),
            DB::raw("CONCAT(FORMAT(transportacion_cot.precio, 2), ' ', monedas.clave) AS precio2"),
            'transportacion_cot.id AS transportacion_id',
            'transportacion_cot.descripcion',
            'transportacion_cot.fecha',
            'transportacion_cot.precio',
            'transportacion_cot.estatus',
            DB::raw("CASE
                        WHEN transportacion_cot.tipo_transporte = 1 THEN ciudades.ciudad
                        WHEN transportacion_cot.tipo_transporte = 2 THEN ciudades0.ciudad
                        WHEN transportacion_cot.tipo_transporte = 4 THEN ciudades1.ciudad
                    END AS ciudad_origen"),
            DB::raw("CASE
                        WHEN transportacion_cot.tipo_transporte = 1 THEN ciudades2.ciudad
                        WHEN transportacion_cot.tipo_transporte = 2 THEN ciudades02.ciudad
                        WHEN transportacion_cot.tipo_transporte = 4 THEN ciudades3.ciudad
                    END AS ciudad_destino"),
            'transportacion_cot.id AS transportacion_id',
            'transportacion_cot.tipo_cambio',
            'transportacion_cot.moneda_id',
            'transportacion_cot.alojamiento_id'
        )
        ->join('monedas', 'monedas.id', '=', 'transportacion_cot.moneda_id')
        ->join('tipo_transportacion', 'tipo_transportacion.id', '=', 'transportacion_cot.tipo_transporte')
        ->leftJoin('estaciones', 'estaciones.id', '=', 'transportacion_cot.aeropuerto_origen')
        ->leftJoin('ciudades', 'ciudades.id', '=', 'estaciones.ciudad_id')
        ->leftJoin('estaciones AS estaciones2', 'estaciones2.id', '=', 'transportacion_cot.aeropuerto_destino')
        ->leftJoin('ciudades AS ciudades2', 'ciudades2.id', '=', 'estaciones2.ciudad_id')
        ->leftJoin('aeropuertos', 'aeropuertos.id', '=', 'transportacion_cot.aeropuerto_origen')
        ->leftJoin('ciudades AS ciudades0', 'ciudades0.id', '=', 'aeropuertos.ciudad_id')
        ->leftJoin('aeropuertos AS aeropuertos2', 'aeropuertos2.id', '=', 'transportacion_cot.aeropuerto_destino')
        ->leftJoin('ciudades AS ciudades02', 'ciudades02.id', '=', 'aeropuertos2.ciudad_id')
        ->leftJoin('ferrys', 'ferrys.id', '=', 'transportacion_cot.aeropuerto_origen')
        ->leftJoin('ciudades AS ciudades1', 'ciudades1.id', '=', 'ferrys.ciudad_id')
        ->leftJoin('ferrys AS ferrys2', 'ferrys2.id', '=', 'transportacion_cot.aeropuerto_destino')
        ->leftJoin('ciudades AS ciudades3', 'ciudades3.id', '=', 'ferrys2.ciudad_id')
        ->join('proveedores', 'proveedores.id', '=', 'transportacion_cot.proveedor_id')
        ->where('transportacion_cot.estatus', 1)
        ->where('transportacion_cot.option', 'normal')
        ->where('transportacion_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('transportacion_cot.fecha_salida','asc')
        ->orderBy('transportacion_cot.hora_salida','asc')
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