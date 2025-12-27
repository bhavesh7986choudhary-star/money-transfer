<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\LedgerEntry;
use Illuminate\Support\Facades\DB;
use Exception;

class LedgerService
{
    public function transfer(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {

            $amountTo = $data['amount_from'] * $data['exchange_rate'];
            $feeAed   = $data['fee_aed'] ?? 0;

            // Base AED (ledger base)
            $baseAed = $data['amount_from'];

            // Create transaction
            $transaction = Transaction::create([
                'customer_id'     => $data['customer_id'],
                'from_currency'   => $data['from_currency'],
                'to_currency'     => $data['to_currency'],
                'amount_from'     => $data['amount_from'],
                'exchange_rate'   => $data['exchange_rate'],
                'amount_to'       => $amountTo,
                'base_amount_aed' => $baseAed,
                'fee_aed'         => $feeAed,
                'reference'       => $data['reference'] ?? null,
            ]);

            // Lock accounts
            $fromAccount = Account::lockForUpdate()->findOrFail($data['from_account_id']);
            $toAccount   = Account::lockForUpdate()->findOrFail($data['to_account_id']);

            if ($fromAccount->balance < $data['amount_from']) {
                throw new Exception('Insufficient balance');
            }

            // Update balances
            $fromAccount->balance -= $data['amount_from'];
            $toAccount->balance   += $amountTo;

            $fromAccount->save();
            $toAccount->save();

            // Ledger — Debit sender
            LedgerEntry::create([
                'transaction_id' => $transaction->id,
                'account_id'     => $fromAccount->id,
                'debit_aed'      => $baseAed + $feeAed,
                'credit_aed'     => 0,
            ]);

            // Ledger — Credit receiver
            LedgerEntry::create([
                'transaction_id' => $transaction->id,
                'account_id'     => $toAccount->id,
                'debit_aed'      => 0,
                'credit_aed'     => $baseAed,
            ]);

            // Fee income
            if ($feeAed > 0) {
                LedgerEntry::create([
                    'transaction_id' => $transaction->id,
                    'account_id'     => $this->systemAccount('Fee Income'),
                    'debit_aed'      => 0,
                    'credit_aed'     => $feeAed,
                ]);
            }

            return $transaction;
        });
    }

    private function systemAccount(string $name): int
    {
        return Account::where('type', 'system')
            ->where('name', $name)
            ->firstOrFail()
            ->id;
    }
}
