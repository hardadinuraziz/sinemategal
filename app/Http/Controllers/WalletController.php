<?php

namespace App\Http\Controllers;

use App\Http\Requests\TopupWalletRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $transactions = $user->walletTransactions()->paginate(15);

        return view('wallet.index', compact('user', 'transactions'));
    }

    public function topup(TopupWalletRequest $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $validated = $request->validated();

        $amount = (int) $validated['amount'];
        $method = $validated['method'];
        $methodMap = [
            'QRIS' => 'qris',
            'BCA' => 'tf_bca',
            'BRI' => 'tf_bri',
            'Mandiri' => 'tf_mandiri',
            'BNI' => 'tf_bni',
        ];
        $paymentMethod = $methodMap[$method] ?? (str_starts_with($method, 'tf_') || $method === 'qris' ? $method : 'qris');

        $order = app(PaymentController::class)->createOrder(
            user: $user,
            purpose: 'topup',
            amount: $amount,
            paymentMethod: $paymentMethod,
            itemName: 'Top-up Saldo Dompet Bahari',
        );

        return redirect()->route('payments.checkout', $order->order_id);
    }
}
