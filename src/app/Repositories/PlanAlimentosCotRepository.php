<?php

namespace App\Repositories;

use App\Models\PlanAlimentosCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class PlanAlimentosCotRepository extends BaseRepository implements PlanAlimentosCotRepositoryInterface
{
    public function __construct(PlanAlimentosCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad'
        ,DB::raw("CONCAT(FORMAT(plan_alimentos_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'plan_alimentos_cot.id AS plan_id','plan_alimentos_cot.estatus','plan_alimentos_cot.descripcion','plan_alimentos_cot.precio'
        ,'alojamiento_cot.hotel_accor','hoteles.hotel','tipo_alimentos.nombre AS tipo_alimentos'
        ,'alojamiento_cot.ver_hotel','ta.nombre AS tipo_alimentos2'
        ,'plan_alimentos_cot.fecha_salida','plan_alimentos_cot.fecha_llegada','plan_alimentos_cot.ver_hotel AS ver_hotel2'
        ,DB::raw("CONCAT(FORMAT(plan_alimentos_cot.precio * DATEDIFF(plan_alimentos_cot.fecha_salida, plan_alimentos_cot.fecha_llegada),2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(plan_alimentos_cot.fecha_llegada, ' al ', plan_alimentos_cot.fecha_salida) AS fechas"),'plan_alimentos_cot.tipo_cambio','plan_alimentos_cot.moneda_id'
        ,DB::raw("CONCAT(plan_alimentos_cot.precio * DATEDIFF(plan_alimentos_cot.fecha_salida, plan_alimentos_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("DATEDIFF(plan_alimentos_cot.fecha_salida, plan_alimentos_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','plan_alimentos_cot.moneda_id')
        ->join('ciudades','ciudades.id','plan_alimentos_cot.ciudad_id')
        ->leftJoin('alojamiento_cot', 'alojamiento_cot.id', 'plan_alimentos_cot.alojamiento_id')
        ->leftJoin('hoteles', 'hoteles.id', 'alojamiento_cot.hotel_id')
        ->leftJoin('tipo_alimentos', 'tipo_alimentos.id', 'alojamiento_cot.tipo_alimentos')
        ->leftJoin('tipo_alimentos AS ta', 'ta.id', 'plan_alimentos_cot.tipo_alimentos')
        ->where('plan_alimentos_cot.estatus', 1)
        ->where('plan_alimentos_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('plan_alimentos_cot.fecha_salida','asc')
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(plan_alimentos_cot.precio * DATEDIFF(plan_alimentos_cot.fecha_salida, plan_alimentos_cot.fecha_llegada)) AS total_precio"))
        ->where('cotizacion_id', $cotizacion_id)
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

    public function busqueda_alojamiento($id)
    {
        return $this->model
        // ->where('id', $id)
        ->where('alojamiento_id', $id)
        ->first();
    }

    public function busqueda_all($id)
    {
        return $this->model->select('*',DB::raw("DATEDIFF(fecha_salida, fecha_llegada) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}