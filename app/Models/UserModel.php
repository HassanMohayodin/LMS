<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'Users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'password_hash', 'role_id', 'is_active', 'semester', 'created_at'];

    public function getUserWithRole($email)
    {
        return $this->select('Users.*, Roles.name as role_name')
                    ->join('Roles', 'Roles.id = Users.role_id')
                    ->where('email', $email)
                    ->first();
    }

    public function getById(int $id): ?array
    {
        return $this->select('Users.*, Roles.name as role_name')
                    ->join('Roles', 'Roles.id = Users.role_id')
                    ->where('Users.id', $id)
                    ->first();
    }

    public function getSemester(int $userId): int
    {
        $row = $this->select('semester')->find($userId);
        return (int)($row['semester'] ?? 5);
    }
}
