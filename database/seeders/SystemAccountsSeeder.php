<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class SystemAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'Cash / Bank'],
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'Fee Income'],
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'INR Settlement'],
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'USDT Settlement'],
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'FX Gain'],
            ['currency' => 'AED', 'type' => 'system', 'balance' => 0, 'name' => 'FX Loss'],
        ];

        foreach ($accounts as $acc) {
            Account::firstOrCreate(
                [
                    'currency' => $acc['currency'],
                    'type'     => 'system',
                    'balance'  => 0
                ]
            );
        }
    }
}
