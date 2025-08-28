<?php

namespace App\Repositories;

use App\Models\Cliente;
use App\Models\TipoUsuario;
use Illuminate\Support\Facades\DB;
use App\Repositories\Base\BaseRepository;
use Illuminate\Support\Collection;

class ClienteRepository extends BaseRepository implements ClienteRepositoryInterface
{
    public function __construct(Cliente $model)
    {
        parent::__construct($model);
    }

    public function list()
    {
        return $this->model->select('id','empresa','calle','colonia'
        ,'ciudad','cp','telefono','email','sexo','fecha_nacimiento','anotacion_cliente'
        ,'estatus','fecha','hora','rfc',DB::raw("CONCAT(nombre,' ', apellidos) AS nombre"))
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