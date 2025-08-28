<?php

namespace App\Repositories;

use App\Models\RutasCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class RutasCotRepository extends BaseRepository implements RutasCotRepositoryInterface
{
    public function __construct(RutasCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('rutas.ruta_paises','proveedores.proveedor'
        ,'rutas_cot.estatus'
        ,DB::raw("CONCAT(FORMAT(rutas_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'rutas.ruta_nombre AS nombre_ruta','rutas.ruta_ciudades AS ciudad_ruta'
        ,'rutas_cot.precio','rutas_cot.tipo_cambio','rutas_cot.moneda_id'
        ,DB::raw("CONCAT(rutas_cot.fecha_salida, ' al ', rutas_cot.fecha_llegada) AS fechas")
        ,'rutas_cot.id AS ruta_id','monedas.clave')
        ->join('monedas','monedas.id','rutas_cot.moneda_id')
        ->join('proveedores','proveedores.id','rutas_cot.proveedor_id')
        ->join('rutas','rutas.id','rutas_cot.ruta_id')
        ->where('rutas_cot.estatus', 1)
        ->where('rutas_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(rutas_cot.precio) AS total_precio"))
        ->where('rutas_cot.cotizacion_id', $cotizacion_id)
        ->where('rutas_cot.estatus', 1)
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

    public function busqueda_all($id)
    {
        return $this->model
        ->where('cotizacion_id', $id)
        ->where('estatus',1)
        ->get();
    }
}