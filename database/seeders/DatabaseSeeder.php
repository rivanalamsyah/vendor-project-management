<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Roles
        $roles = [
            'super_admin' => 'System Administrator with full access',
            'project_manager' => 'Manages projects and assigns vendors',
            'procurement' => 'Handles vendor selection and contracts',
            'finance' => 'Manages payments and invoices',
            'vendor' => 'External vendor with limited access',
            'auditor' => 'Read-only access for audits and reporting',
        ];

        foreach ($roles as $roleName => $description) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web'], ['description' => $description]);
        }

        // 2. Create Permissions
        $permissions = [
            // Projects
            'view projects', 'create projects', 'edit projects', 'delete projects',
            // Contracts
            'view contracts', 'create contracts', 'edit contracts', 'delete contracts', 'approve contracts',
            // Invoices
            'view invoices', 'create invoices', 'edit invoices', 'delete invoices', 'approve invoices', 'process payments', 'view receipts', 'resolve disputes',
            // Vendors
            'view vendors', 'create vendors', 'edit vendors', 'delete vendors', 'evaluate vendors', 'suspend vendors', 
            // Vendor Documents
            'view vendor documents', 'upload vendor documents', 'approve vendor documents',
            // System
            'view audit logs', 'manage settings', 'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // 3. Assign Permissions to Roles
        
        // Super Admin gets everything
        $superAdminRole = Role::findByName('super_admin');
        $superAdminRole->givePermissionTo(Permission::all());

        // Project Manager
        $pmRole = Role::findByName('project_manager');
        $pmRole->givePermissionTo([
            'view projects', 'create projects', 'edit projects',
            'view contracts',
            'view invoices', 'approve invoices', // PMs often approve invoices for their projects
            'view vendors', 'evaluate vendors', 'view vendor documents',
        ]);

        // Procurement
        $procurementRole = Role::findByName('procurement');
        $procurementRole->givePermissionTo([
            'view vendors', 'create vendors', 'edit vendors', 'evaluate vendors',
            'view vendor documents', 'upload vendor documents', 'approve vendor documents',
            'view contracts', 'create contracts', 'edit contracts',
            'view projects',
        ]);

        // Finance
        $financeRole = Role::findByName('finance');
        $financeRole->givePermissionTo([
            'view invoices', 'edit invoices', 'approve invoices', 'process payments', 'view receipts',
            'view contracts',
            'view vendors',
            'view projects',
        ]);

        // Auditor
        $auditorRole = Role::findByName('auditor');
        $auditorRole->givePermissionTo([
            'view projects', 'view contracts', 'view invoices', 'view vendors', 'view audit logs', 'view vendor documents',
        ]);

        // Vendor
        $vendorRole = Role::findByName('vendor');
        $vendorRole->givePermissionTo([
            'view contracts',
            'view invoices', // Vendors need to see their invoices
            'create invoices', // Vendors often create invoices
            'edit invoices', // Vendors can edit their DRAFT invoices
            'delete invoices', // Vendors can delete their DRAFT invoices
        ]);
        

        // 4. Create Default Users
        $users = [
            ['name' => 'Super Administrator', 'email' => 'superadmin@app.com', 'password' => bcrypt('password'), 'role' => 'super_admin'],
            ['name' => 'Project Manager User', 'email' => 'pm@app.com', 'password' => bcrypt('password'), 'role' => 'project_manager'],
            ['name' => 'Finance Manager User', 'email' => 'finance@app.com', 'password' => bcrypt('password'), 'role' => 'finance'],
            ['name' => 'Procurement Officer', 'email' => 'procurement@app.com', 'password' => bcrypt('password'), 'role' => 'procurement'],
            ['name' => 'Vendor User', 'email' => 'vendor@app.com', 'password' => bcrypt('password'), 'role' => 'vendor'],
            ['name' => 'Auditor User', 'email' => 'auditor@app.com', 'password' => bcrypt('password'), 'role' => 'auditor'],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            
            $user = User::firstOrCreate(
                ['email' => $userData['email']], 
                array_merge($userData, ['status' => 'active'])
            );
            $user->assignRole($role);
        }

        // 5. Call Seeders
        $this->call([
            VendorSeeder::class,
            ProjectSeeder::class,
            ProjectMilestoneSeeder::class,
            ProjectRiskSeeder::class,
            ContractSeeder::class,
            InvoiceSeeder::class,
            RfqSeeder::class,
            DocumentSeeder::class,
            VendorEvaluationSeeder::class,
            AuditLogSeeder::class,
        ]);

        // 6. Post-Seeding Updates
        $vendorUser = User::where('email', 'vendor@app.com')->first();
        $vendorEntity = Vendor::where('email', 'contact@teknus.co.id')->first();

        if ($vendorUser && $vendorEntity) {
            $vendorUser->vendor_id = $vendorEntity->id;
            $vendorUser->save();
        }
    }
}