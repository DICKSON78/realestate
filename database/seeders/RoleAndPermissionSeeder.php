<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionsByModule = [
            'Properties' => ['view-properties', 'create-properties', 'edit-properties', 'delete-properties', 'approve-properties', 'feature-properties'],
            'Clients' => ['view-clients', 'create-clients', 'edit-clients', 'delete-clients'],
            'Contracts' => ['view-contracts', 'create-contracts', 'edit-contracts', 'delete-contracts', 'approve-contracts', 'terminate-contracts'],
            'Quotations' => ['view-quotations', 'create-quotations', 'edit-quotations', 'delete-quotations', 'send-quotations', 'accept-quotations'],
            'Reservations' => ['view-reservations', 'create-reservations', 'edit-reservations', 'delete-reservations', 'confirm-reservations', 'cancel-reservations'],
            'Leads' => ['view-leads', 'create-leads', 'edit-leads', 'delete-leads', 'assign-leads', 'convert-leads', 'approve-leads'],
            'Payments' => ['view-payments', 'create-payments', 'verify-payments', 'refund-payments'],
            'Employees' => ['view-employees', 'create-employees', 'edit-employees', 'delete-employees'],
            'Payroll' => ['view-payroll', 'create-payroll', 'approve-payroll'],
            'Leave' => ['view-leave', 'approve-leave'],
            'Attendance' => ['view-attendance', 'edit-attendance'],
            'Commissions' => ['view-commissions', 'approve-commissions', 'pay-commissions', 'set-commission-rates'],
            'Expenses' => ['view-expenses', 'create-expenses', 'approve-expenses', 'delete-expenses'],
            'Reports' => ['view-reports', 'export-reports', 'create-reports'],
            'Settings' => ['view-settings', 'manage-users', 'manage-roles'],
            'Activity Log' => ['view-activity-log', 'export-activity-log'],
            'Branches' => ['view-branches', 'create-branches', 'edit-branches', 'delete-branches'],
            'Support Tickets' => ['view-tickets', 'create-tickets', 'reply-tickets', 'close-tickets'],
            'Projects' => ['view-projects', 'create-projects', 'edit-projects', 'delete-projects'],
            'Site Visits' => ['view-visits', 'create-visits', 'edit-visits', 'delete-visits', 'approve-visits'],
            'Marketing' => ['view-campaigns', 'create-campaigns', 'edit-campaigns', 'delete-campaigns'],
            'Inspections' => ['view-inspections', 'create-inspections', 'edit-inspections', 'approve-inspections'],
            'Valuations' => ['view-valuations', 'create-valuations', 'edit-valuations', 'approve-valuations'],
            'Targets' => ['view-targets', 'set-targets', 'edit-targets'],
            'Documents' => ['view-documents', 'upload-documents', 'delete-documents'],
        ];

        $allPermissions = [];
        foreach ($permissionsByModule as $permissions) {
            foreach ($permissions as $permission) {
                $allPermissions[] = Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            }
        }

        // ─── 1. super_admin — full system access ───
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions($allPermissions);

        // ─── 2. director — all except manage-roles, manage-users ───
        $director = Role::firstOrCreate(['name' => 'director', 'guard_name' => 'web']);
        $director->syncPermissions(collect($allPermissions)
            ->reject(fn($p) => in_array($p->name, ['manage-roles', 'manage-users']))
            ->all());

        // ─── 3. branch_manager — full branch control except user/role mgmt & delete ───
        $branchManager = Role::firstOrCreate(['name' => 'branch_manager', 'guard_name' => 'web']);
        $bmPermissions = collect($allPermissions)->filter(fn($p) => (
            str_starts_with($p->name, 'view-') ||
            str_starts_with($p->name, 'create-') ||
            str_starts_with($p->name, 'edit-') ||
            $p->name === 'approve-leave' ||
            $p->name === 'approve-commissions' ||
            $p->name === 'approve-expenses' ||
            $p->name === 'approve-visits' ||
            $p->name === 'approve-leads' ||
            $p->name === 'assign-leads' ||
            $p->name === 'reply-tickets' ||
            $p->name === 'close-tickets' ||
            $p->name === 'set-commission-rates' ||
            $p->name === 'set-targets' ||
            $p->name === 'edit-targets' ||
            $p->name === 'upload-documents' ||
            $p->name === 'create-reports' ||
            $p->name === 'export-reports' ||
            $p->name === 'convert-leads'
        ))->reject(fn($p) => (
            str_ends_with($p->name, '-delete') ||
            $p->name === 'delete-documents'
        ))->all();
        $branchManager->syncPermissions($bmPermissions);

        // ─── 4. sales_manager — manages sales team, leads, deals ───
        $salesManager = Role::firstOrCreate(['name' => 'sales_manager', 'guard_name' => 'web']);
        $salesManager->syncPermissions([
            'view-properties', 'view-clients', 'create-clients', 'edit-clients',
            'view-contracts', 'create-contracts', 'edit-contracts', 'approve-contracts',
            'view-quotations', 'create-quotations', 'edit-quotations', 'send-quotations', 'accept-quotations',
            'view-reservations', 'create-reservations', 'edit-reservations', 'confirm-reservations', 'cancel-reservations',
            'view-leads', 'create-leads', 'edit-leads', 'assign-leads', 'convert-leads', 'approve-leads',
            'view-payments',
            'view-visits', 'create-visits', 'edit-visits',
            'view-commissions', 'approve-commissions',
            'view-tickets', 'create-tickets', 'reply-tickets', 'close-tickets',
            'view-targets', 'set-targets', 'edit-targets',
            'view-reports', 'export-reports', 'create-reports',
        ]);

        // ─── 5. agent / sales_officer — sells properties, manages leads ───
        $agent = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $agent->syncPermissions([
            'view-properties',
            'view-clients', 'create-clients', 'edit-clients',
            'view-contracts', 'create-contracts', 'edit-contracts',
            'view-quotations', 'create-quotations', 'edit-quotations', 'send-quotations',
            'view-reservations', 'create-reservations', 'edit-reservations',
            'view-leads', 'create-leads', 'edit-leads', 'convert-leads',
            'view-payments',
            'view-visits', 'create-visits', 'edit-visits',
            'view-commissions',
            'view-tickets', 'create-tickets', 'reply-tickets',
            'upload-documents',
        ]);

        // ─── 6. site_officer — manages property sites, inspections ───
        $siteOfficer = Role::firstOrCreate(['name' => 'site_officer', 'guard_name' => 'web']);
        $siteOfficer->syncPermissions([
            'view-properties', 'edit-properties',
            'view-visits', 'create-visits', 'edit-visits',
            'view-inspections', 'create-inspections', 'edit-inspections',
            'view-clients', 'create-clients',
            'view-leads', 'create-leads',
            'upload-documents',
        ]);

        // ─── 7. receptionist — front office, client intake ───
        $receptionist = Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);
        $receptionist->syncPermissions([
            'view-properties',
            'view-clients', 'create-clients',
            'view-leads', 'create-leads',
            'view-visits', 'create-visits',
            'view-tickets', 'create-tickets',
        ]);

        // ─── 8. accountant — finances ───
        $accountant = Role::firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'view-payments', 'create-payments', 'verify-payments', 'refund-payments',
            'view-expenses', 'create-expenses', 'approve-expenses',
            'view-commissions', 'pay-commissions',
            'view-payroll', 'create-payroll',
            'view-reports', 'export-reports', 'create-reports',
            'view-contracts', 'view-properties',
        ]);

        // ─── 9. marketing_manager — campaigns, lead generation ───
        $marketingManager = Role::firstOrCreate(['name' => 'marketing_manager', 'guard_name' => 'web']);
        $marketingManager->syncPermissions([
            'view-properties', 'feature-properties',
            'view-campaigns', 'create-campaigns', 'edit-campaigns', 'delete-campaigns',
            'view-leads', 'create-leads', 'edit-leads', 'assign-leads',
            'view-clients',
            'view-reports', 'export-reports', 'create-reports',
        ]);

        // ─── 10. legal_officer — contracts, compliance, documents ───
        $legalOfficer = Role::firstOrCreate(['name' => 'legal_officer', 'guard_name' => 'web']);
        $legalOfficer->syncPermissions([
            'view-contracts', 'create-contracts', 'edit-contracts', 'approve-contracts', 'terminate-contracts',
            'view-quotations', 'create-quotations', 'edit-quotations',
            'view-reservations', 'confirm-reservations', 'cancel-reservations',
            'view-documents', 'upload-documents', 'delete-documents',
            'view-clients',
            'view-properties',
            'view-reports', 'export-reports',
        ]);

        // ─── 11. property_manager — manages property listings, inspections, valuations ───
        $propertyManager = Role::firstOrCreate(['name' => 'property_manager', 'guard_name' => 'web']);
        $propertyManager->syncPermissions([
            'view-properties', 'create-properties', 'edit-properties', 'delete-properties', 'approve-properties', 'feature-properties',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'view-inspections', 'create-inspections', 'edit-inspections', 'approve-inspections',
            'view-valuations', 'create-valuations', 'edit-valuations',
            'view-visits', 'create-visits',
            'upload-documents',
            'view-reports', 'export-reports', 'create-reports',
        ]);

        // ─── 12. inspector — property inspection only ───
        $inspector = Role::firstOrCreate(['name' => 'inspector', 'guard_name' => 'web']);
        $inspector->syncPermissions([
            'view-properties',
            'view-inspections', 'create-inspections', 'edit-inspections',
            'upload-documents',
        ]);

        // ─── 13. valuer — property valuation only ───
        $valuer = Role::firstOrCreate(['name' => 'valuer', 'guard_name' => 'web']);
        $valuer->syncPermissions([
            'view-properties',
            'view-valuations', 'create-valuations', 'edit-valuations',
            'upload-documents',
        ]);

        // ─── 14. customer_support — ticket management ───
        $support = Role::firstOrCreate(['name' => 'customer_support', 'guard_name' => 'web']);
        $support->syncPermissions([
            'view-tickets', 'create-tickets', 'reply-tickets', 'close-tickets',
            'view-clients', 'view-properties', 'view-contracts',
        ]);

        // ─── 15. client — own data only ───
        $client = Role::firstOrCreate(['name' => 'client', 'guard_name' => 'web']);
        $client->syncPermissions([
            'view-contracts',
            'view-payments',
            'view-properties',
        ]);

        // ─── 16. surveyor — site plans, plot boundaries and survey drawings ───
        $surveyor = Role::firstOrCreate(['name' => 'surveyor', 'guard_name' => 'web']);
        $surveyor->syncPermissions([
            'view-projects', 'view-properties', 'view-visits',
            'upload-documents',
        ]);
    }
}
