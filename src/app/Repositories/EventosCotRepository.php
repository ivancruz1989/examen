<?php

namespace App\Repositories;

use App\Models\EventosCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class EventosCotRepository extends BaseRepository implements EventosCotRepositoryInterface
{
    public function __construct(EventosCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad','eventos_cot.moneda_id'
        ,'eventos_cot.estatus',DB::raw("CONCAT(FORMAT(eventos_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'eventos_cot.precio','eventos_cot.tipo_cambio','eventos_cot.id AS evento_id','eventos_cot.descripcion'
        ,'eventos_cot.fecha_evento','servicios_adicionales.titulo AS eventos','servicios_adicionales.imagen'
        ,'servicios_adicionales.descripcion AS descripcion2','servicios_adicionales.duracion')
        ->join('monedas','monedas.id','eventos_cot.moneda_id')
        ->join('ciudades','ciudades.id','eventos_cot.ciudad_id')
        ->join('servicios_adicionales','servicios_adicionales.id','eventos_cot.tipo_evento')
        ->where('eventos_cot.estatus', 1)
        ->where('eventos_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('eventos_cot.fecha_evento', 'ASC')
        ->get();
    }
    public function list2($cotizacion_id)
    {
        return $this->model->select('ciudades.ciudad','eventos_cot.moneda_id'
        ,'eventos_cot.estatus',DB::raw("CONCAT(FORMAT(eventos_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,'eventos_cot.precio','eventos_cot.tipo_cambio','eventos_cot.id AS evento_id','eventos_cot.descripcion'
        ,'eventos_cot.fecha_evento','servicios_adicionales.titulo AS eventos','servicios_adicionales.imagen'
        ,'proveedores.proveedor'
        ,'servicios_adicionales.descripcion AS descripcion2','servicios_adicionales.duracion')
        ->join('monedas','monedas.id','eventos_cot.moneda_id')
        ->join('ciudades','ciudades.id','eventos_cot.ciudad_id')
        ->join('servicios_adicionales','servicios_adicionales.id','eventos_cot.tipo_evento')
        ->join('proveedores','proveedores.id','servicios_adicionales.id_proveedor')
        ->where('eventos_cot.estatus', 1)
        ->where('eventos_cot.cotizacion_id', $cotizacion_id)
        ->orderBy('eventos_cot.fecha_evento', 'ASC')
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(eventos_cot.precio) AS total_precio"))
        ->where('eventos_cot.cotizacion_id', $cotizacion_id)
        ->where('eventos_cot.estatus', 1)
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

    public function comparativa($cotizacion_id)
    {
        return $this->model->select('eventos_cot.moneda_id','servicios_adicionales.imagen'
        ,'eventos_cot.estatus'
        ,'eventos_cot.precio','eventos_cot.tipo_cambio','eventos_cot.id AS evento_id','eventos_cot.descripcion'
        ,'eventos_cot.fecha_evento','servicios_adicionales.titulo AS eventos','servicios_adicionales.imagen'
        ,'servicios_adicionales.descripcion AS descripcion2','servicios_adicionales.duracion')
        ->join('servicios_adicionales','servicios_adicionales.id','eventos_cot.tipo_evento')
        ->where('eventos_cot.estatus', 1)
        ->where('eventos_cot.cotizacion_id', $cotizacion_id)
        ->whereNull('servicios_adicionales.imagen')
        ->get();
    }

    public function comparativa2($cotizacion_id)
    {
        return $this->model->select('eventos_cot.moneda_id','servicios_adicionales.imagen'
        ,'eventos_cot.estatus'
        ,'eventos_cot.precio','eventos_cot.tipo_cambio','eventos_cot.id AS evento_id','eventos_cot.descripcion'
        ,'eventos_cot.fecha_evento','servicios_adicionales.titulo AS eventos','servicios_adicionales.imagen'
        ,'servicios_adicionales.descripcion AS descripcion2','servicios_adicionales.duracion')
        ->join('servicios_adicionales','servicios_adicionales.id','eventos_cot.tipo_evento')
        ->where('eventos_cot.estatus', 1)
        ->where('eventos_cot.cotizacion_id', $cotizacion_id)
        ->whereNull('servicios_adicionales.imagen')
        ->first();
    }
}