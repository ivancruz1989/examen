<?php

namespace App\Repositories;

use App\Models\ListadoCat;
use App\Models\TipoUsuario;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class ListadoCatRepository extends BaseRepository implements ListadoCatRepositoryInterface
{
    public function __construct(ListadoCat $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('id','nombre','estatus')
        ->where('estatus', 1)
        ->get();
    }

    public function busqueda($id)
    {
        return $this->model
        ->where('id', $id)
        ->first();
    }
}