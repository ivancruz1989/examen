<?php

namespace App\Repositories;

use App\Models\ExtrasCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class ExtrasCotRepository extends BaseRepository implements ExtrasCotRepositoryInterface
{
    public function __construct(ExtrasCot $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('extras_cot.id','extras_cot.nombre','extras_cot.precio'
        ,DB::raw("CONCAT(extras_cot.precio, ' ', monedas.clave) AS precio2")
        ,'proveedores.proveedor','ciudades.ciudad')
        ->join('proveedores','proveedores.id','extras_cot.proveedor_id')
        ->join('ciudades','ciudades.id','extras_cot.ciudad_id')
        ->join('monedas','monedas.clave','extras_cot.moneda_id')
        ->where('extras_cot.estatus', 1)
        ->get();
    }

    public function list0($transportacion_id)
    {
        return $this->model->select('ciudades.ciudad','extras_cot.proveedor'
        ,DB::raw("FORMAT(extras_cot.precio, 2) AS precio2"),'extras_cot.id AS alojamiento_id'
        ,'extras_cot.transportacion_id'
        ,'extras_cot.estatus','extras_cot.hotel','extras_cot.tipo_cambio','extras_cot.moneda_id'
        ,DB::raw("CONCAT(FORMAT(extras_cot.precio * DATEDIFF(extras_cot.fecha_salida, extras_cot.fecha_llegada),2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(extras_cot.precio * DATEDIFF(extras_cot.fecha_salida, extras_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("CONCAT(extras_cot.fecha_llegada, ' al ', extras_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(extras_cot.fecha_salida, extras_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','extras_cot.moneda_id')
        ->join('ciudades','ciudades.id','extras_cot.ciudad_id')
        ->join('extras_cot','extras_cot.id','extras_cot.hotel_id')
        ->join('extras_cot','extras_cot.id','extras_cot.proveedor_id')
        ->where('extras_cot.estatus', 1)
        ->where('extras_cot.transportacion_id', $transportacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model
        ->select('moneda_id','precio')
        ->where('cotizacion_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo0($transportacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(extras_cot.precio * DATEDIFF(extras_cot.fecha_salida, extras_cot.fecha_llegada)) AS total_precio")
        ,'moneda_id','cotizacion_id')
        ->where('transportacion_id', $transportacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function paged(int $start, int $length, string $order_by, string $order, string $search): array
    {
        $query =  $this->model
            ->select('companias.compania','cat_extras_cot.nombre AS cat_proveedor','extras_cot.proveedor'
            ,'transportacion_cot.descripcion','transportacion_cot.fecha','transportacion_cot.precio')
            ->join('companias','companias.id','transportacion_cot.compania_id')
            ->join('cat_extras_cot','cat_extras_cot.id','transportacion_cot.categoria_proveedor_id')
            ->join('extras_cot','extras_cot.id','transportacion_cot.proveedor_id')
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
        ->where('transportacion_id', $id)
        ->first();
    }

    public function busqueda_all($id)
    {
        return $this->model->select('*',DB::raw("DATEDIFF(extras_cot.fecha_salida, extras_cot.fecha_llegada) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}