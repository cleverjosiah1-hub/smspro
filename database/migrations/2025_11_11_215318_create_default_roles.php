<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up()
    {
        $roles = [
            'SuperAdmin',
            'SchoolAdmin',
            'Teacher', 
            'Student',
            'Bursar'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web'
            ]);
        }
    }

    public function down()
    {
        // Optional: Remove roles if needed
        Role::whereIn('name', [
            'SuperAdmin',
            'SchoolAdmin',
            'Teacher',
            'Student', 
            'Bursar'
        ])->delete();
    }
};
