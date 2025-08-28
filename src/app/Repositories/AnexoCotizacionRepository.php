<?php

namespace App\Repositories;

use App\Models\AnexoCotizacion;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class AnexoCotizacionRepository extends BaseRepository implements AnexoCotizacionRepositoryInterface
{
    public function __construct(AnexoCotizacion $model)
    {
        parent::__construct($model);
    }

    public function list($id)
    {
        return $this->model->select('cat_adicionales.nombre AS tipo','anexo_cotizacion.id'
        ,'anexo_cotizacion.nombre AS titulo','anexo_cotizacion.descripcion')
        ->join('cat_adicionales', 'cat_adicionales.id', 'anexo_cotizacion.tipo')
        ->where('anexo_cotizacion.cotizacion_id', $id)
        ->get();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }
}