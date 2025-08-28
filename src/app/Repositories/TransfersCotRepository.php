<?php

namespace App\Repositories;

use App\Models\TransfersCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class TransfersCotRepository extends BaseRepository implements TransfersCotRepositoryInterface
{
    public function __construct(TransfersCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad AS salida','transfers_catalogo.transfer','transfers_cot.moneda_id'
        ,DB::raw("CONCAT(FORMAT(transfers_cot.precio, 2), ' ', monedas.clave) AS importe2"),'transfers_cot.id AS transfer_id'
        ,'transfers_cot.estatus','transfers_cot.detalles','ciudades2.ciudad AS destino'
        ,'proveedores.proveedor'
        ,'transfers_cot.fecha_transfer','transfers_cot.precio','transfers_cot.tipo_cambio')
        ->join('monedas','monedas.id','transfers_cot.moneda_id')
        ->join('ciudades','ciudades.id','transfers_cot.salida')
        ->join('ciudades AS ciudades2','ciudades2.id','transfers_cot.destino')
        ->join('transfers_catalogo','transfers_catalogo.id','transfers_cot.transfer_id')
        ->join('proveedores','proveedores.id','transfers_cot.proveedor_id')
        ->where('transfers_cot.estatus', 1)
        ->where('transfers_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('transfers_cot.fecha_transfer','asc')
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(transfers_cot.precio) AS total_precio"))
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

    public function busqueda_all($id)
    {
        return $this->model
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}