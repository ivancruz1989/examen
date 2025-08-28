<?php


namespace App\Repositories\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface BaseRepositoryInterface
{
    public function create(array $attributes): Model;

    public function find($id): ?Model;

    public function all(): Collection;

    public function undeleted(): Collection;

    public function actives(): Collection;

    public function restore(int $id): bool;

    public function save(Model $model): bool;

    public function delete(int $id): bool;

    public function deleteLogic(int $id): bool;

    public function whereCategory(int $id): Collection;

    public function paged(int $start, int $length, string $order_by, string $order, string $search): array;

    public function truncate(): void;
}