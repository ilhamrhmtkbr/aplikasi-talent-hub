<?php

namespace ilhamrhmtkbr\App\Domain\HR;

class FinancialTransactions
{
    public int $id;
    public string $type;
    public float $amount;
    public string $description;
    public string $transaction_date;
    public string $created_at;
    public string $updated_at;
}
