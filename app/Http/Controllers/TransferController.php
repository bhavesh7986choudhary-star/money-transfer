<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LedgerService;

class TransferController extends Controller
{
    public function store(Request $request, LedgerService $ledger)
    {
        $data = $request->validate([
            'customer_id'      => 'required|integer',
            'from_account_id'  => 'required|integer',
            'to_account_id'    => 'required|integer',
            'from_currency'    => 'required|string',
            'to_currency'      => 'required|string',
            'amount_from'      => 'required|numeric',
            'exchange_rate'    => 'required|numeric',
            'fee_aed'          => 'nullable|numeric',
        ]);

        $transaction = $ledger->transfer($data);

        return response()->json([
            'status' => 'success',
            'transaction_id' => $transaction->id
        ]);
    }
}
use App\Http\Controllers\TransferController;

Route::post('/transfer', [TransferController::class, 'store']);
