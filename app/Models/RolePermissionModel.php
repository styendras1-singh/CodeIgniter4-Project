<?php

namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table = 'role_permissions';
    protected $primaryKey = 'role_id';
    
    public function getRolePermissionIds(int $roleId): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        
        $rows = $builder->select('permission_id')
            ->where('role_id', $roleId)
            ->get()
            ->getResultArray();
            
        return array_map('intval', array_column($rows, 'permission_id'));
    }
    
    public function syncRolePermissions(int $roleId, array $permissionIds): void
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        
        // Delete current mappings
        $builder->where('role_id', $roleId)->delete();
        
        // Insert new mappings
        foreach ($permissionIds as $permId) {
            if (!empty($permId)) {
                $builder->insert([
                    'role_id' => $roleId,
                    'permission_id' => (int)$permId
                ]);
            }
        }
    }
    
    public function deleteByRoleId(int $roleId): void
    {
        $db = \Config\Database::connect();
        $db->table($this->table)->where('role_id', $roleId)->delete();
    }
    
    public function deleteByPermissionId(int $permissionId): void
    {
        $db = \Config\Database::connect();
        $db->table($this->table)->where('permission_id', $permissionId)->delete();
    }
}
