<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin' => [
                'access dashboard',
                'manage categories',
                'manage posts',
                'manage permissions',
                'manage roles',
                'manage users',
            ],
            'blogger' => [
                'access dashboard',
                'manage categories',
                'manage posts',             
            ],
        ];    
        
        foreach($roles as $name => $permissions){
            $role = Role::create([
                'name' => $name
            ]);

            //este matodo ya viend con el paquete laravel permissions y 
            //nos permite relacionar los permisos con los roles
            $role->syncPermissions($permissions);
        }
    }
}
