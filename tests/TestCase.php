<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Ensure core roles and permissions exist for tests
        if (class_exists(\Spatie\Permission\Models\Permission::class)) {
            $permissions = [
                'view invoices', 'create invoices', 'edit invoices', 'delete invoices',
                'approve invoices', 'process payments', 'view receipts', 'resolve disputes',
            ];

            foreach ($permissions as $perm) {
                \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm]);
            }

            $roles = ['admin', 'project_manager', 'vendor', 'finance', 'procurement'];
            foreach ($roles as $role) {
                \Spatie\Permission\Models\Role::firstOrCreate(['name' => $role]);
            }
        }
    }
}
