<?php

namespace App\Repositories;

use App\Models\ServiciosAdicionalesCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class ServiciosAdicionalesCotRepository extends BaseRepository implements ServiciosAdicionalesCotRepositoryInterface
{
    public function __construct(ServiciosAdicionalesCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad','proveedores.proveedor','servicios_adicionales.moneda'
        ,DB::raw("CONCAT(FORMAT(servicios_adicionales.precio, 2), ' ', servicios_adicionales.moneda) AS precio2")
        ,'servicios_adicionales.titulo','servicios_adicionales_cot.id AS servs_add_id','servicios_adicionales.precio'
        ,'servicios_adicionales_cot.tipo_cambio','servicios_adicionales.valoracion','servicios_adicionales_cot.fecha'
        ,'servicios_adicionales_cot.estatus')
        ->join('ciudades','ciudades.id','servicios_adicionales_cot.ciudad_id')
        ->join('servicios_adicionales','servicios_adicionales.id','servicios_adicionales_cot.serv_add')
        ->join('proveedores','proveedores.id','servicios_adicionales.id_proveedor')
        ->where('servicios_adicionales_cot.estatus', 1)
        ->where('servicios_adicionales_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(servicios_adicionales.precio) AS total_precio"))
        ->join('servicios_adicionales','servicios_adicionales.id','servicios_adicionales_cot.serv_add')
        ->where('servicios_adicionales_cot.cotizacion_id', $cotizacion_id)
        ->where('servicios_adicionales_cot.estatus', 1)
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
        ->where('estatus', 1)
        ->get();
    }

    public function busqueda_all2($cotizacion_id)
    {
        return $this->model->select('servicios_adicionales.precio','servicios_adicionales_cot.tipo_cambio'
        ,'servicios_adicionales.moneda')
        ->join('servicios_adicionales','servicios_adicionales.id','servicios_adicionales_cot.serv_add')
        ->where('servicios_adicionales_cot.cotizacion_id', $cotizacion_id)
        ->where('servicios_adicionales_cot.estatus', 1)
        ->get();
    }
}