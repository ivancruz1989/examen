<?php


namespace App\Repositories\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Throwable;

class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

    public function find($id): ?Model
    {
        return $this->model->find($id);
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function undeleted(): Collection
    {
        return $this->model->where('deleted_at', '=', null)->get();
    }

    public function actives(): Collection
    {
        return $this->model->where('deleted_at', '=', null)
            ->where('active', '=', 1)
            ->get();
    }

    public function restore($id): bool
    {
        return $this->findOnlyTrashedById($id)->restore();
    }

    public function save(Model $model): bool
    {
        return $model->save();
    }

    public function delete($id): bool
    {
        return $this->find($id)->forceDelete();
    }

    public function deleteLogic($id): bool
    {
        try
        {
            $for_delete = $this->model->find($id);
            
            if (isset($for_delete))
            {
                $for_delete->active = 0;
                $for_delete->deleted_at = now();
                $this->save($for_delete);
                return true;
            }
        }
        catch (Throwable $ex)
        {
        }

        return false;
    }

    public function whereCategory($id): Collection
    {
        return $this->model->where('category_topic_id', $id)
            ->where('active', 1)
            ->get();
    }

    public function paged(int $start, int $length, string $order_by, string $order, string $search): array
    {
        $query = $this->model->where('deleted_at', '=', null)
            ->where('name', 'like', $search . '%')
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

    public function truncate(): void
    {
        $this->model->truncate();
    }
}