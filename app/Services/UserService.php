<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function findOrFail(int $id): User
    {
        return User::findOrFail($id);
    }
    public function paginateWithRelations(int $perPage = 10): LengthAwarePaginator
    {
        return User::with(['department:id,name', 'role:id,name'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }
    public function create(array $data): User
    {
        $password = $data['password'] ?? null;
        $password = $password && trim($password) !== '' ? $password : '123456';

        return User::create([
            'employee_code' => $data['employee_code'] ?? null,
            'name' => $data['name'],
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'],
            'address' => $data['address'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'role_id' => $data['role_id'] ?? null,
            'degree' => $data['degree'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? null,
            'status' => (int) $data['status'],
            'password' => Hash::make($password),
        ]);
    }

    public function update(User $user, array $data): User
    {
        $user->update([
            'employee_code' => $data['employee_code'] ?? null,
            'name' => $data['name'],
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'],
            'address' => $data['address'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'role_id' => $data['role_id'] ?? null,
            'degree' => $data['degree'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? null,
            'status' => (int) $data['status'],
        ]);

        // optional: nếu bạn muốn cho phép đổi password ở màn edit (hiện đang không cho)
        // if (!empty($data['password'])) {
        //     $user->update(['password' => Hash::make($data['password'])]);
        // }

        return $user;
    }
}
