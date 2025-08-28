<?php

namespace App\Repositories;

use App\Models\AutosCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class AutosCotRepository extends BaseRepository implements AutosCotRepositoryInterface
{
    public function __construct(AutosCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('proveedores.proveedor'
        ,'autos_cot.estatus','autos_cot.tipo_id_auto','autos.titulo','autos_cot.fecha_entrega_auto'
        ,'monedas.clave','autos_cot.id AS autos_id'
        ,'autos_cot.precio','autos_cot.tipo_cambio','autos_cot.moneda_id'
        ,DB::raw("CONCAT(autos_cot.precio * DATEDIFF(autos_cot.fecha_entrega_auto, autos_cot.fecha_recepcion_auto)) AS precio_f")
        ,DB::raw("CONCAT(FORMAT(autos_cot.precio, 2), ' ', monedas.clave) AS precio2"))
        ->join('monedas','monedas.id','autos_cot.moneda_id')
        ->join('proveedores','proveedores.id','autos_cot.proveedor_id')
        ->join('autos','autos.id','autos_cot.modelo_id')
        ->where('autos_cot.estatus', 1)
        ->where('autos_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(autos_cot.precio) AS total_precio"))
        ->where('autos_cot.cotizacion_id', $cotizacion_id)
        ->where('autos_cot.estatus', 1)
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
        return $this->model->select('*',DB::raw("DATEDIFF(fecha_entrega_auto,  fecha_recepcion_auto) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus',1)
        ->get();
    }
}