<?php

namespace App\Repositories;

use App\Models\Trenes;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class TrenesRepository extends BaseRepository implements TrenesRepositoryInterface
{
    public function __construct(Trenes $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('trenes.id','trenes.nombre AS tren','ciudades.ciudad','trenes.clave')
        ->join('ciudades','ciudades.id','trenes.ciudad_id')
        ->where('trenes.estatus', 1)
        ->get();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }
}