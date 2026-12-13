<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\PaymentOrder;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sintren: Tembang Asmara Muarareja');
        $response->assertSee('/images/logo.svg', false);
    }

    public function test_login_page_renders_split_auth_layout(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Mlebu Akun Sinema Tegal');
        $response->assertSee('auth-split-left', false);
        $response->assertSee('auth-split-right', false);
    }

    public function test_authenticated_user_sees_home_dashboard_on_root(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sintren: Tembang Asmara Muarareja');
        $response->assertDontSee('auth-split-shell', false);
    }

    public function test_serverless_sqlite_fallback_recovers_when_primary_db_is_unreachable(): void
    {
        $fallbackPath = AppServiceProvider::fallbackSqlitePath();
        @unlink($fallbackPath);

        Config::set('database.default', 'pgsql');
        Config::set('database.connections.pgsql.host', 'invalid-unreachable-host.local');
        DB::purge('pgsql');

        $provider = new AppServiceProvider($this->app);
        $provider->boot();

        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame($fallbackPath, config('database.connections.sqlite.database'));

        $user = User::firstOrFail();
        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Sintren: Tembang Asmara Muarareja');
    }

    public function test_user_can_order_via_dummy_qris_and_bank_transfer(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $ticketMovie = Movie::where('access_type', 'ticket')->whereDoesntHave('tickets', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->first() ?? Movie::where('access_type', 'ticket')->firstOrFail();

        // 1. Order ticket via Bank Transfer BCA (tf_bca) -> checkout -> sandbox confirm
        $ticketResponse = $this->actingAs($user)->post(route('movies.buy-ticket', $ticketMovie->id), [
            'payment_method' => 'tf_bca',
        ]);
        $ticketOrder = PaymentOrder::latest('id')->firstOrFail();
        $ticketResponse->assertRedirect(route('payments.checkout', $ticketOrder->order_id));
        $this->actingAs($user)->post(route('payments.simulate-paid', $ticketOrder->order_id))
            ->assertRedirect(route('movies.watch', $ticketMovie->slug));
        $this->assertDatabaseHas('tickets', [
            'user_id' => $user->id,
            'movie_id' => $ticketMovie->id,
            'payment_method' => 'tf_bca',
        ]);

        // 2. Order VIP subscription via QRIS (qris) -> checkout -> sandbox confirm
        $subResponse = $this->actingAs($user)->post(route('subscriptions.subscribe'), [
            'plan_code' => 'cilik_1m',
            'payment_method' => 'qris',
        ]);
        $subOrder = PaymentOrder::latest('id')->firstOrFail();
        $subResponse->assertRedirect(route('payments.checkout', $subOrder->order_id));
        $this->actingAs($user)->post(route('payments.simulate-paid', $subOrder->order_id))
            ->assertRedirect(route('subscriptions.index'));
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'plan_code' => 'cilik_1m',
            'payment_method' => 'qris',
        ]);

        // 3. Top-up wallet via Bank Transfer Mandiri -> checkout -> sandbox confirm
        $topupResponse = $this->actingAs($user)->post(route('wallet.topup'), [
            'amount' => 50000,
            'method' => 'Virtual Account Mandiri',
        ]);
        $topupOrder = PaymentOrder::latest('id')->firstOrFail();
        $topupResponse->assertRedirect(route('payments.checkout', $topupOrder->order_id));
        $this->actingAs($user)->post(route('payments.simulate-paid', $topupOrder->order_id))
            ->assertRedirect(route('wallet.index'));
    }

    public function test_local_host_does_not_force_https_links_even_in_production_env(): void
    {
        $originalHost = $_SERVER['HTTP_HOST'] ?? null;
        $originalEnv = $this->app['env'];

        try {
            $this->app['env'] = 'production';
            $_SERVER['HTTP_HOST'] = '127.0.0.1:8000';
            Config::set('app.url', 'http://127.0.0.1:8000');

            URL::forceScheme('http');
            (new AppServiceProvider($this->app))->boot();

            $response = $this->get('http://127.0.0.1:8000/movies');
            $response->assertStatus(200);
            $response->assertSee('http://127.0.0.1:8000/movies', false);
            $response->assertDontSee('https://127.0.0.1:8000/movies', false);
        } finally {
            if ($originalHost === null) {
                unset($_SERVER['HTTP_HOST']);
            } else {
                $_SERVER['HTTP_HOST'] = $originalHost;
            }
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_presentation_mode_page_renders_slides_and_demo_guide(): void
    {
        $response = $this->get(route('presentation'));

        $response->assertStatus(200);
        $response->assertSee('MODE PRESENTASI');
        $response->assertSee('Sinema Tegal');
        $response->assertSee('Ora Lagu Jowo Yo Ora Kepenak');
        $response->assertSee('admin@sinemategal.id');
        $response->assertSee('https://sinemategal-steel.vercel.app');

        $catalogResponse = $this->get(route('movies.index'));
        $catalogResponse->assertStatus(200);
        $catalogResponse->assertSee(route('presentation'), false);
    }
}
