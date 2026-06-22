<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createAdmin(array $attributes = [])
    {
        $admin = \App\Models\User::factory()->create($attributes);
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->assignRole($role);
        return $admin;
    }

    protected function createUser(array $attributes = [])
    {
        $user = \App\Models\User::factory()->create($attributes);
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'user']);
        $user->assignRole($role);
        return $user;
    }
}
