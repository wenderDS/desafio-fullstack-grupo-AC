<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\ReverseTransactionRequest;
use App\Http\Requests\Wallet\StoreDepositRequest;
use App\Http\Requests\Wallet\StoreTransferRequest;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(
        private readonly WalletService $walletService
    ) {}

    public function index(): View
    {
        $user = auth()->user();
        $wallet = $user->wallet()->with(['transactions' => function ($q): void {
            $q->latest()->limit(50);
        }])->firstOrFail();

        return view('app.wallet.index', [
            'wallet' => $wallet,
            'transactions' => $wallet->transactions,
        ]);
    }

    public function deposit(StoreDepositRequest $request): RedirectResponse
    {
        $wallet = $request->user()->wallet()->firstOrFail();
        $cents = Money::toCents($request->validated('amount'));

        $this->walletService->deposit(
            $wallet,
            $cents,
            $request->user(),
            $request->validated('description')
        );

        return redirect()->route('wallet.index')->with('status', 'Depósito registrado com sucesso.');
    }

    public function transfer(StoreTransferRequest $request): RedirectResponse
    {
        $from = $request->user()->wallet()->firstOrFail();
        $recipient = User::query()->where('email', $request->validated('recipient_email'))->firstOrFail();
        $to = $recipient->wallet()->firstOrFail();
        $cents = Money::toCents($request->validated('amount'));

        $this->walletService->transfer(
            $from,
            $to,
            $cents,
            $request->user(),
            $request->validated('description')
        );

        return redirect()->route('wallet.index')->with('status', 'Transferência realizada com sucesso.');
    }

    public function reverse(ReverseTransactionRequest $request, WalletTransaction $transaction): RedirectResponse
    {
        $this->walletService->reverse(
            $transaction,
            $request->user(),
            $request->validated('reason')
        );

        return redirect()->route('wallet.index')->with('status', 'Operação estornada com sucesso.');
    }
}
