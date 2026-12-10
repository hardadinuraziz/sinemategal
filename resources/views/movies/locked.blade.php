@extends('layouts.app')

@section('title', 'Akses Dikunci: ' . $movie->title . ' - Sinema Tegal')

@section('content')
<div class="container" style="padding-top: 3rem;">
    <div class="paywall-card">
        <div class="paywall-icon">
            <x-icon name="lock" :size="28" />
        </div>

        <h1 style="font-size: 2rem; color: var(--text-main); margin-bottom: 0.5rem;">
            Akses Film Dikunci
        </h1>
        <div style="font-size: 1.1rem; color: var(--gold-500); font-weight: 700; margin-bottom: 1rem;">
            "{{ $movie->title }}"
        </div>

        <p style="color: var(--text-body); font-size: 1rem; line-height: 1.6; margin-bottom: 2rem;">
            {{ $accessCheck['message'] ?? 'Film kiye butuh hak akses kusus nggo nonton.' }}
        </p>

        @if($movie->access_type === 'ticket')
            <!-- Ticket Paywall Option -->
            <div style="background: rgba(200, 30, 30, 0.08); border: 1px solid rgba(220, 38, 38, 0.35); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 2rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; gap: 1rem; flex-wrap: wrap;">
                    <div>
                        <div style="font-weight: 800; color: var(--text-main); font-size: 1.1rem;">Tiket Premiere Bioskop Rakyat</div>
                        <div style="font-size: 0.82rem; color: var(--text-muted);">Aktif 7 dina, bisa diputer bola-bali sak karepe</div>
                    </div>
                    <div class="tabular-nums" style="font-size: 1.55rem; font-weight: 800; color: var(--text-main);">
                        {{ $movie->formatted_price }}
                    </div>
                </div>

                <div style="font-size: 0.85rem; color: var(--text-body); margin-bottom: 1.25rem;">
                    Saldo Dompet Bahari Sampeyan: <strong class="tabular-nums" style="color: var(--gold-500);">Rp {{ number_format(Auth::user()->wallet_balance ?? 0, 0, ',', '.') }}</strong>
                </div>

                <form method="POST" action="{{ route('movies.buy-ticket', $movie->id) }}">
                    @csrf
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="lockedPaymentMethod" class="form-label" style="font-size: 0.82rem; font-weight: 700;">Pilih Metode Pembayaran:</label>
                        <select id="lockedPaymentMethod" name="payment_method" class="form-control">
                            <option value="dompet_bahari">Dompet Bahari (Potong Saldo Akun)</option>
                            <option value="qris">QRIS Instan (GoPay / OVO / DANA / ShopeePay)</option>
                            <option value="tf_bca">Transfer Bank &mdash; Virtual Account BCA</option>
                            <option value="tf_bri">Transfer Bank &mdash; BRIVA BRI</option>
                            <option value="tf_mandiri">Transfer Bank &mdash; Mandiri VA</option>
                            <option value="tf_bni">Transfer Bank &mdash; Virtual Account BNI</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-crimson" data-loading-text="Memproses tiket..." style="width: 100%; padding: 0.85rem; font-size: 0.95rem;">
                        <x-icon name="ticket" :size="17" />
                        <span>Bayar &amp; Aktifkan Tiket Sekarang</span>
                    </button>
                </form>
            </div>
        @else
            <!-- VIP Subscription Option -->
            <div style="background: rgba(217, 119, 6, 0.08); border: 1px solid rgba(217, 119, 6, 0.35); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 2rem; text-align: left;">
                <div style="font-weight: 800; color: var(--gold-500); font-size: 1.1rem; margin-bottom: 0.4rem;">
                    Langganan VIP Sebayu
                </div>
                <div style="font-size: 0.88rem; color: var(--text-body); margin-bottom: 1.25rem;">
                    Kanthi langganan VIP, sampeyan bisa nonton kabeh film arsip wayang lan tembang audio kualitas dhuwur tanpa wates.
                </div>
                <a href="{{ route('subscriptions.index') }}" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 0.95rem;">
                    <x-icon name="crown" :size="17" />
                    <span>Deleng Pilihan Paket VIP (Mulai Rp 29.000)</span>
                </a>
            </div>
        @endif

        <div style="display: flex; gap: 0.85rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('movies.show', $movie->slug) }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="15" />
                <span>Bali menyang Detail Film</span>
            </a>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary">
                Deleng Film Liyane
            </a>
        </div>
    </div>
</div>
@endsection
