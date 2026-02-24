<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll($perPage = 15)
    {
        return $this->model->paginate($perPage);
    }

    public function getById($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $record = $this->getById($id);
        if ($record) {
            $record->update($data);
        }
        return $record;
    }

    public function delete($id)
    {
        return $this->model->destroy($id);
    }

    public function search(string $query, array $columns = [])
    {
        if (empty($columns)) {
            $columns = $this->getSearchableColumns();
        }

        return $this->model
            ->where(function ($q) use ($query, $columns) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', "%{$query}%");
                }
            })
            ->paginate(15);
    }

    protected function getSearchableColumns(): array
    {
        return ['name'];
    }
}