<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    protected $model;

    public function __construct(User $user)
    {
        $this->model = $user;
    }

    // Ambil semua user
    public function getAllUsers()
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    // Ambil user dengan pagination + optional search
    public function getPaginatedUsers($search = null, $perPage = 10)
    {
        $query = $this->model->newQuery();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('name', 'asc')
                     ->paginate($perPage)
                     ->withQueryString();
    }

    public function getUserById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function createUser(array $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        return $this->model->create($data);
    }

    public function updateUser($id, array $data)
    {
        $user = $this->getUserById($id);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        return $user->update($data);
    }

    public function deleteUser($id)
    {
        return $this->getUserById($id)->delete();
    }
}