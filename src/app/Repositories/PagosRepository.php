<?php

namespace App\Repositories;

use App\Models\Pagos;
use App\Models\TipoUsuario;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class PagosRepository extends BaseRepository implements PagosRepositoryInterface
{
    public function __construct(Pagos $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('cotizacion.id','cotizacion.cliente_id','cotizacion.estatus','pagos.importe'
        ,'cotizacion.num_personas','cotizacion.fecha_viaje_inicio','cliente.telefono','cliente.email'
        ,'pagos.fecha_pago','cotizacion.total_indiv','forma_pago.descripcion')
        ->join('cotizacion', 'cotizacion.id', 'pagos.cotizacion_id')
        ->join('cliente', 'cliente.id', 'cotizacion.cliente_id')
        ->join('forma_pago', 'forma_pago.id', 'pagos.forma_pago')
        ->where('pagos.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function list2($cotizacion_id)
    {
        return $this->model->select('cotizacion.id','cotizacion.cliente_id','cotizacion.estatus'
        ,DB::raw("CONCAT(cliente.nombre,' ', cliente.apellidos) AS nombre_cliente")
        ,'cotizacion.total_indiv','pagos.forma_pago','pagos.fecha_pago','pagos.fecha'
        ,'cotizacion.num_personas','cotizacion.fecha_viaje_inicio','cliente.telefono','cliente.email')
        ->join('cotizacion', 'cotizacion.id', 'pagos.cotizacion_id')
        ->join('cliente', 'cliente.id', 'cotizacion.cliente_id')
        ->where('pagos.cotizacion_id', $cotizacion_id)
        ->first();
    }

    public function suma($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(pagos.importe) AS total_precio"))
        ->where('pagos.cotizacion_id', $cotizacion_id)
        ->where('pagos.estatus', 1)
        ->first();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }
}