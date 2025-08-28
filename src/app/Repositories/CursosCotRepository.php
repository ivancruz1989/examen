<?php

namespace App\Repositories;

use App\Models\CursosCot;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class CursosCotRepository extends BaseRepository implements CursosCotRepositoryInterface
{
    public function __construct(CursosCot $model)
    {
        parent::__construct($model);
    }

    public function list($cotizacion_id)
    {
        return $this->model->select('proveedores.proveedor'
        ,'cursos_cot.estatus','ciudades.ciudad','cursos_cot.num_semanas'
        ,'cursos.curso_nombre','monedas.clave','cursos_cot.id AS curso_id_'
        ,'cursos_cot.precio','cursos_cot.tipo_cambio','cursos_cot.moneda_id'
        ,DB::raw("CONCAT(cursos_cot.precio * DATEDIFF(cursos_cot.fecha_termino, cursos_cot.fecha_inicio)) AS precio_f")
        ,DB::raw("CONCAT(FORMAT(cursos_cot.precio, 2), ' ', monedas.clave) AS precio2")
        ,DB::raw("CONCAT(cursos_cot.fecha_inicio, ' al ', cursos_cot.fecha_termino) AS fechas"))
        ->join('monedas','monedas.id','cursos_cot.moneda_id')
        ->join('proveedores','proveedores.id','cursos_cot.proveedor_id')
        ->join('ciudades','ciudades.id','cursos_cot.ciudad_id')
        ->join('cursos','cursos.id','cursos_cot.curso_id')
        ->where('cursos_cot.estatus', 1)
        ->where('cursos_cot.cotizacion_id', $cotizacion_id)
        ->get();
    }

    public function costo($cotizacion_id)
    {
        return $this->model->select(DB::raw("SUM(cursos_cot.precio) AS total_precio"))
        ->where('cursos_cot.cotizacion_id', $cotizacion_id)
        ->where('cursos_cot.estatus', 1)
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
        return $this->model->select('*',DB::raw("DATEDIFF(fecha_termino, fecha_inicio) AS num_dias"))
        ->where('cotizacion_id', $id)
        ->where('estatus',1)
        ->get();
    }
}