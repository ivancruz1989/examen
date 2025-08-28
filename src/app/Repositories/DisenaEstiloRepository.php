<?php

namespace App\Repositories;

use App\Models\DisenaEstilo;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class DisenaEstiloRepository extends BaseRepository implements DisenaEstiloRepositoryInterface
{
    public function __construct(DisenaEstilo $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('cliente.telefono','disena_estilo.enviado_cliente'
        ,'cliente.email AS correo','disena_estilo.fecha','disena_estilo.id'
        ,DB::raw("CONCAT(cliente.nombre, ' ', cliente.apellidos) AS nombre_cliente")
        ,DB::raw("CONCAT(users.nombre, ' ', users.apellidos) AS nombre_ventas"))
        ->join('users', 'users.id', 'disena_estilo.usuario_id')
        ->join('cliente', 'cliente.id', 'disena_estilo.cliente_id')
        ->where('disena_estilo.estatus', 1)
        ->get();
    }

    public function list0($transportacion_id)
    {
        return $this->model->select('ciudades.ciudad','proveedores.proveedor'
        ,DB::raw("FORMAT(alojamiento_cot.precio, 2) AS precio2"),'alojamiento_cot.id AS alojamiento_id'
        ,'alojamiento_cot.transportacion_id'
        ,'alojamiento_cot.estatus','hoteles.hotel','alojamiento_cot.tipo_cambio','alojamiento_cot.moneda_id'
        ,DB::raw("CONCAT(FORMAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada),2), ' ', monedas.clave) AS importe2")
        ,DB::raw("CONCAT(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS precio_f")
        ,DB::raw("CONCAT(alojamiento_cot.fecha_llegada, ' al ', alojamiento_cot.fecha_salida) AS fechas")
        ,DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->join('monedas','monedas.id','alojamiento_cot.moneda_id')
        ->join('ciudades','ciudades.id','alojamiento_cot.ciudad_id')
        ->join('hoteles','hoteles.id','alojamiento_cot.hotel_id')
        ->join('proveedores','proveedores.id','alojamiento_cot.proveedor_id')
        ->where('alojamiento_cot.estatus', 1)
        ->where('alojamiento_cot.transportacion_id', $transportacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS total_precio")
        ,'moneda_id','tipo_cambio')
        ->where('cotizacion_id', $cotizacion_id)
        ->where('estatus', 1)
        ->first();
    }

    public function costo0($transportacion_id)
    {
        return $this->model
        ->select(DB::raw("SUM(alojamiento_cot.precio * DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada)) AS total_precio")
        ,'moneda_id','tipo_cambio','cotizacion_id')
        ->where('transportacion_id', $transportacion_id)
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
        ->join('cliente','cliente.id','disena_estilo.cliente_id')
        ->where('disena_estilo.id', $id)
        ->first();
    }

    public function busqueda2($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }

    public function busqueda_all($id)
    {
        return $this->model->select('*',DB::raw("DATEDIFF(alojamiento_cot.fecha_salida, alojamiento_cot.fecha_llegada) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus', 1)
        ->get();
    }
}