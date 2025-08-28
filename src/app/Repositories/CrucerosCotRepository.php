<?php

namespace App\Repositories;

use App\Models\CrucerosCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class CrucerosCotRepository extends BaseRepository implements CrucerosCotRepositoryInterface
{
    public function __construct(CrucerosCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('proveedores.proveedor','tipo_camarote.opcion AS nombre_camarote'
        ,'cruceros_cot.estatus','companias.compania','cruceros.crucero_nombre'
        ,'cruceros.crucero_destinos','monedas.clave','cruceros_cot.id AS crucero_id'
        ,'cruceros_cot.precio','cruceros_cot.tipo_cambio','cruceros_cot.moneda_id'
        ,DB::raw("CONCAT(cruceros_cot.precio * DATEDIFF(cruceros_cot.fecha_llegada, cruceros_cot.fecha_salida)) AS precio_f")
        ,DB::raw("DATEDIFF(cruceros_cot.fecha_llegada, cruceros_cot.fecha_salida) AS num_dias")
        ,DB::raw("CONCAT(FORMAT(cruceros_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,DB::raw("CONCAT(cruceros_cot.fecha_salida, ' al ', cruceros_cot.fecha_llegada) AS fechas"))
        ->join('monedas','monedas.id','cruceros_cot.moneda_id')
        ->join('proveedores','proveedores.id','cruceros_cot.proveedor_id')
        ->join('companias','companias.id','cruceros_cot.compania_id')
        ->join('cruceros','cruceros.id','cruceros_cot.crucero_id')
        ->join('tipo_camarote','tipo_camarote.id','cruceros_cot.tipo_camarote')
        ->where('cruceros_cot.estatus', 1)
        ->where('cruceros_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(cruceros_cot.precio) AS total_precio"))
        ->where('cruceros_cot.cotizacion_id', $cotizacion_id)
        ->where('cruceros_cot.estatus', 1)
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
        return $this->model->select('*',DB::raw("DATEDIFF(fecha_llegada,  fecha_salida) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus',1)
        ->get();
    }
}