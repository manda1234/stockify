<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
        $this->middleware('auth');
        $this->middleware('admin');
    }

    // List user dengan pagination
    public function index(Request $request)
    {
        $search = $request->input('q');

        $users = $this->userService->getPaginatedUsers($search);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = ['Admin', 'Staff Gudang', 'Manajer Gudang'];
        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $this->userService->createUser($request->validated());

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->userService->getUserById($id);
        $roles = ['Admin', 'Staff Gudang', 'Manajer Gudang'];
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $this->userService->updateUser($id, $request->validated());

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->userService->deleteUser($id);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }

   
}
