<?php

namespace App\Contracts;

interface PaymentProvider
{
    public function initiate(string $phone, float $amount, string $reference, string $description): array;
    public function checkStatus(string $transactionId): array;
    public function handleCallback(array $data): array;
    public function name(): string;
}
