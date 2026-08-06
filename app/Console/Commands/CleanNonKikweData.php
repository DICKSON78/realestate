<?php

namespace App\Console\Commands;

use App\Models\Branch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanNonKikweData extends Command
{
    protected $signature = 'rems:clean-non-kikwe';

    protected $description = 'Delete all business data that does not belong to the Kikwe project, keeping staff accounts and the org structure.';

    public function handle(): int
    {
        $branch = Branch::withoutGlobalScopes()->where('name', 'Kikwe Site Office')->first();

        if (!$branch) {
            $this->error('Kikwe Site Office branch not found. Aborting.');

            return self::FAILURE;
        }

        $kikweBranchId = $branch->id;
        $projectIds = DB::table('projects')->where('branch_id', $kikweBranchId)->pluck('id');
        $propertyIds = DB::table('properties')->whereIn('project_id', $projectIds)->pluck('id');
        $clientIds = DB::table('clients')->where('branch_id', $kikweBranchId)->pluck('id');
        $kikweContractIds = DB::table('contracts')->whereIn('client_id', $clientIds)->pluck('id');

        $keptContractIds = DB::table('contracts')
            ->whereIn('id', $kikweContractIds)
            ->groupBy('property_id')
            ->selectRaw('MIN(id) as keep_id')
            ->pluck('keep_id');
        $duplicateContractIds = $kikweContractIds->diff($keptContractIds);

        $this->info("Kikwe scope -> branch: {$kikweBranchId}, projects: {$projectIds->count()}, properties: {$propertyIds->count()}, clients: {$clientIds->count()}, contracts: {$keptContractIds->count()} (duplicates to remove: {$duplicateContractIds->count()})");

        if ($this->confirm("Delete all non-Kikwe business data? Kikwe records are kept. This cannot be undone.")) {
            DB::transaction(function () use ($projectIds, $propertyIds, $clientIds, $keptContractIds, $duplicateContractIds) {
                $report = [];

                $report['contract_payments'] = DB::table('contract_payments')->whereIn('contract_id', $duplicateContractIds)->delete();
                $report['contract_property'] = DB::table('contract_property')->whereIn('contract_id', $duplicateContractIds)->delete();
                $report['installment_plans'] = DB::table('installment_plans')->whereIn('contract_id', $duplicateContractIds)->delete();
                $report['duplicate_contracts'] = DB::table('contracts')->whereIn('id', $duplicateContractIds)->delete();

                $report['ticket_replies'] = DB::table('ticket_replies')->count();
                DB::table('ticket_replies')->delete();

                $report['support_tickets'] = DB::table('support_tickets')->count();
                DB::table('support_tickets')->delete();

                $report['mobile_money_transactions'] = DB::table('mobile_money_transactions')->count();
                DB::table('mobile_money_transactions')->delete();

                $report['journal_entry_items'] = DB::table('journal_entry_items')->count();
                DB::table('journal_entry_items')->delete();

                $report['journal_entries'] = DB::table('journal_entries')->count();
                DB::table('journal_entries')->delete();

                $report['commissions'] = DB::table('commissions')->count();
                DB::table('commissions')->delete();

                $report['expenses'] = DB::table('expenses')->count();
                DB::table('expenses')->delete();

                $nonKikwePlanIds = DB::table('installment_plans')->whereNotIn('contract_id', $keptContractIds)->pluck('id');
                $report['installments'] = DB::table('installments')->whereIn('installment_plan_id', $nonKikwePlanIds)->delete();
                $report['installment_plans'] += DB::table('installment_plans')->whereNotIn('contract_id', $keptContractIds)->delete();

                $report['contract_payments'] += DB::table('contract_payments')->whereNotIn('contract_id', $keptContractIds)->delete();
                $report['contract_property'] += DB::table('contract_property')->whereNotIn('contract_id', $keptContractIds)->delete();

                $report['contracts'] = DB::table('contracts')->whereNotIn('id', $keptContractIds)->count();
                DB::table('contracts')->whereNotIn('id', $keptContractIds)->delete();

                $report['route_bookings'] = DB::table('route_bookings')->count();
                DB::table('route_bookings')->delete();

                $report['visit_routes'] = DB::table('visit_routes')->count();
                DB::table('visit_routes')->delete();

                $report['saved_properties'] = DB::table('saved_properties')->count();
                DB::table('saved_properties')->delete();

                $report['reservations'] = DB::table('reservations')->count();
                DB::table('reservations')->delete();

                $report['quotations'] = DB::table('quotations')->count();
                DB::table('quotations')->delete();

                $report['offers'] = DB::table('offers')->count();
                DB::table('offers')->delete();

                $report['inquiries'] = DB::table('inquiries')->count();
                DB::table('inquiries')->delete();

                $report['site_visits'] = DB::table('site_visits')->count();
                DB::table('site_visits')->delete();

                $report['leads'] = DB::table('leads')->count();
                DB::table('leads')->delete();

                $report['payrolls'] = DB::table('payrolls')->count();
                DB::table('payrolls')->delete();

                $report['leave_requests'] = DB::table('leave_requests')->count();
                DB::table('leave_requests')->delete();

                $report['attendance_records'] = DB::table('attendance_records')->count();
                DB::table('attendance_records')->delete();

                $report['employees'] = DB::table('employees')->count();
                DB::table('employees')->delete();

                $report['property_activity_logs'] = DB::table('property_activity_logs')->whereNotIn('property_id', $propertyIds)->delete();
                $report['property_price_history'] = DB::table('property_price_history')->whereNotIn('property_id', $propertyIds)->delete();
                $report['property_boundaries'] = DB::table('property_boundaries')->whereNotIn('property_id', $propertyIds)->delete();
                $report['property_documents'] = DB::table('property_documents')->whereNotIn('property_id', $propertyIds)->delete();
                $report['property_images'] = DB::table('property_images')->whereNotIn('property_id', $propertyIds)->delete();
                $report['property_assignments'] = DB::table('property_assignments')->whereNotIn('property_id', $propertyIds)->delete();
                $report['project_assignments'] = DB::table('project_assignments')->whereNotIn('project_id', $projectIds)->delete();

                $report['documents'] = DB::table('documents')->count();
                DB::table('documents')->delete();

                $report['properties'] = DB::table('properties')->whereNotIn('id', $propertyIds)->delete();
                $report['clients'] = DB::table('clients')->whereNotIn('id', $clientIds)->delete();
                $report['projects'] = DB::table('projects')->whereNotIn('id', $projectIds)->delete();

                $report['blog_posts'] = DB::table('blog_posts')->count();
                DB::table('blog_posts')->delete();

                $clientUserIds = DB::table('users')->where('role', 'client')->pluck('id');
                $report['personal_access_tokens'] = DB::table('personal_access_tokens')->whereIn('tokenable_id', $clientUserIds)->delete();
                $report['model_has_roles'] = DB::table('model_has_roles')->whereIn('model_id', $clientUserIds)->where('model_type', 'App\\Models\\User')->delete();
                $report['client_users'] = DB::table('users')->where('role', 'client')->delete();

                $this->table(['table', 'deleted'], collect($report)->map(fn ($n, $table) => [$table, $n])->values());
            });
        } else {
            $this->warn('Aborted.');

            return self::FAILURE;
        }

        $this->info('Cleanup complete.');

        return self::SUCCESS;
    }
}
