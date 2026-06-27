<?php

namespace App\Services;

use Illuminate\Support\Str;

class NumberGeneratorService
{
    public function generate(string $modelClass, string $prefix, string $field = 'number', int $padLength = 5): string
    {
        $year = date('Y');
        $fullPrefix = "{$prefix}-{$year}-";
        $last = $modelClass::where($field, 'like', "{$fullPrefix}%")
            ->orderBy('id', 'desc')->first();

        $num = $last ? ((int) Str::after($last->{$field}, $fullPrefix)) + 1 : 1;
        return $fullPrefix . str_pad($num, $padLength, '0', STR_PAD_LEFT);
    }

    public function propertyId(): string
    {
        return 'PROP-' . strtoupper(Str::random(8));
    }

    public function contractNumber(): string
    {
        return $this->generate(\App\Models\Contract::class, 'CNT', 'contract_number');
    }

    public function reservationNumber(): string
    {
        return $this->generate(\App\Models\Reservation::class, 'RES', 'reservation_number');
    }

    public function quotationNumber(): string
    {
        return $this->generate(\App\Models\Quotation::class, 'QTN', 'quotation_number');
    }

    public function visitNumber(): string
    {
        return $this->generate(\App\Models\SiteVisit::class, 'VISIT', 'visit_number');
    }

    public function ticketNumber(): string
    {
        return $this->generate(\App\Models\SupportTicket::class, 'TKT', 'ticket_number');
    }
}
