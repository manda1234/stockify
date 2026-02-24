<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function getByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getByRole(string $role)
    {
        return $this->model->where('role', $role)->get();
    }

    public function getAllWithoutTrashed($perPage = 15)
    {
        return $this->model->withoutTrashed()->paginate($perPage);
    }

    protected function getSearchableColumns(): array
    {
        return ['name', 'email', 'role'];
    }
}