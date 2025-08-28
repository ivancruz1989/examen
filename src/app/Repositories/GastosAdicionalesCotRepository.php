<?php

namespace App\Repositories;

use App\Models\GastosAdicionalesCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class GastosAdicionalesCotRepository extends BaseRepository implements GastosAdicionalesCotRepositoryInterface
{
    public function __construct(GastosAdicionalesCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('gastos_adicionales_cot.concepto','proveedores.proveedor','gastos_adicionales_cot.moneda_id'
        ,DB::raw("FORMAT(gastos_adicionales_cot.precio, 2) AS precio2"),'gastos_adicionales_cot.estatus'
        ,DB::raw("CONCAT(FORMAT(gastos_adicionales_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'gastos_adicionales_cot.precio','gastos_adicionales_cot.tipo_cambio'
        ,'gastos_adicionales_cot.id AS gasto_id','gastos_adicionales_cot.fecha_gasto','monedas.clave')
        ->join('monedas','monedas.id','gastos_adicionales_cot.moneda_id')
        ->join('proveedores','proveedores.id','gastos_adicionales_cot.proveedor_id')
        ->where('gastos_adicionales_cot.estatus', 1)
        ->where('gastos_adicionales_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(gastos_adicionales_cot.precio) AS total_precio"))
        ->where('gastos_adicionales_cot.cotizacion_id', $cotizacion_id)
        ->where('gastos_adicionales_cot.estatus', 1)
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