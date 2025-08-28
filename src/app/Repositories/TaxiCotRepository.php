<?php

namespace App\Repositories;

use App\Models\TaxiCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class TaxiCotRepository extends BaseRepository implements TaxiCotRepositoryInterface
{
    public function __construct(TaxiCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('transfers_catalogo.transfer','taxi_cot.id AS taxi_cot_id','taxi_cot.salida'
        ,'taxi_cot.destino','taxi_cot.fecha_transfer','proveedores.proveedor','taxi_cot.precio AS precio_f'
        ,'taxi_cot.detalles','taxi_cot.moneda_id','taxi_cot.tipo_cambio'
        ,DB::raw("CONCAT(FORMAT(taxi_cot.precio,2), ' ', monedas.clave) AS importe2"),'taxi_cot.estatus')
        ->join('transfers_catalogo','transfers_catalogo.id','taxi_cot.transfer_id')
        ->join('proveedores','proveedores.id','taxi_cot.proveedor_id')
        ->join('monedas','monedas.id','taxi_cot.moneda_id')
        ->where('taxi_cot.cotizacion_id', $cotizacion_id)
        ->where('taxi_cot.estatus', 1)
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