<?php

namespace Database\Seeders;

use App\Models\PaymentChannel;
use Illuminate\Database\Seeder;

class PaymentChannelSeeder extends Seeder
{
    public function run(): void
    {
        $channels = [
            ['name' => 'M-Pesa (Vodacom)', 'channel_type' => 'mobile_money', 'provider' => 'mpesa'],
            ['name' => 'Tigo Pesa', 'channel_type' => 'mobile_money', 'provider' => 'tigo_pesa'],
            ['name' => 'Airtel Money', 'channel_type' => 'mobile_money', 'provider' => 'airtel_money'],
            ['name' => 'Halopesa', 'channel_type' => 'mobile_money', 'provider' => 'halopesa'],
            ['name' => 'CRDB Bank Transfer', 'channel_type' => 'bank_transfer', 'provider' => 'crdb'],
            ['name' => 'NMB Bank Transfer', 'channel_type' => 'bank_transfer', 'provider' => 'nmb'],
            ['name' => 'NBC Bank Transfer', 'channel_type' => 'bank_transfer', 'provider' => 'nbc'],
            ['name' => 'Stanbic Bank Transfer', 'channel_type' => 'bank_transfer', 'provider' => 'stanbic'],
            ['name' => 'Equity Bank Transfer', 'channel_type' => 'bank_transfer', 'provider' => 'equity'],
            ['name' => 'Cash', 'channel_type' => 'cash', 'provider' => 'cash'],
            ['name' => 'Bank Card (POS)', 'channel_type' => 'card', 'provider' => 'card'],
            ['name' => 'Cheque', 'channel_type' => 'cheque', 'provider' => 'cheque'],
        ];

        foreach ($channels as $channel) {
            PaymentChannel::firstOrCreate(
                ['name' => $channel['name']],
                array_merge($channel, ['created_by' => auth()->id() ?? 1])
            );
        }
    }
}
