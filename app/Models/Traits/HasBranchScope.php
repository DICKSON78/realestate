<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasBranchScope
{
    public static function bootHasBranchScope()
    {
        static::addGlobalScope('branch', function (Builder $builder) {
            $branchId = request()->attributes->get('branch_id');
            if (!$branchId) return;

            $strategy = (new static)->branchScopeStrategy ?? 'direct';

            match ($strategy) {
                'project' => $builder->whereHas('project', fn($q) => $q->where('branch_id', $branchId)),
                'property.project' => $builder->whereHas('property.project', fn($q) => $q->where('branch_id', $branchId)),
                'contract.property.project' => $builder->whereHas('contract.property.project', fn($q) => $q->where('branch_id', $branchId)),
                'installmentPlan.contract.property.project' => $builder->whereHas('installmentPlan.contract.property.project', fn($q) => $q->where('branch_id', $branchId)),
                'installmentPlan.contract' => $builder->whereHas('installmentPlan.contract.property.project', fn($q) => $q->where('branch_id', $branchId)),
                'employee' => $builder->whereHas('employee', fn($q) => $q->where('branch_id', $branchId)),
                'assignedTo' => $builder->whereHas('assignedTo', fn($q) => $q->where('branch_id', $branchId)),
                'client' => $builder->whereHas('client', fn($q) => $q->where('branch_id', $branchId)),
                'ticket.client' => $builder->whereHas('ticket.client', fn($q) => $q->where('branch_id', $branchId)),
                'visitRoute.property.project' => $builder->whereHas('visitRoute.property.project', fn($q) => $q->where('branch_id', $branchId)),
                default => $builder->where('branch_id', $branchId),
            };
        });

        static::creating(function ($model) {
            $strategy = $model->branchScopeStrategy ?? 'direct';
            if ($strategy !== 'direct') return;
            $branchId = request()->attributes->get('branch_id');
            if ($branchId && !$model->branch_id) {
                $model->branch_id = $branchId;
            }
        });
    }
}
