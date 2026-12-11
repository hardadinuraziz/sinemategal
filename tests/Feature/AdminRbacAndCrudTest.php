<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Movie;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRbacAndCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_user_and_admin_write_routes(): void
    {
        $movie = Movie::factory()->create();
        $user = User::factory()->create();

        $this->get(route('wallet.index'))->assertRedirect(route('login'));
        $this->get(route('tickets.mine'))->assertRedirect(route('login'));
        $this->post(route('movies.buy-ticket', $movie))->assertRedirect(route('login'));
        $this->post(route('admin.movies.store'), ['title' => 'Film Ilegal'])->assertRedirect(route('login'));
        $this->delete(route('admin.movies.destroy', $movie))->assertRedirect(route('login'));
        $this->post(route('admin.users.change-role', $user), ['role' => 'admin'])->assertRedirect(route('login'));
    }

    public function test_regular_user_receives_forbidden_on_admin_write_routes(): void
    {
        $regularUser = User::factory()->create(['role' => 'user']);
        $category = Category::factory()->create();
        $movie = Movie::factory()->create(['category_id' => $category->id]);
        $track = Track::factory()->create(['category_id' => $category->id]);

        $this->actingAs($regularUser)
            ->post(route('admin.movies.store'), [
                'title' => 'Unauthorized Film',
                'category_id' => $category->id,
                'synopsis' => 'Sinopsis singkat.',
                'director' => 'Sutradara',
                'release_year' => 2026,
                'duration_minutes' => 90,
                'access_type' => 'free',
            ])
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->delete(route('admin.movies.destroy', $movie))
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->delete(route('admin.tracks.destroy', $track))
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->post(route('admin.users.add-balance', $regularUser), ['amount' => 50000])
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->post(route('admin.users.change-role', $regularUser), ['role' => 'admin'])
            ->assertForbidden();
    }

    public function test_admin_dashboard_shows_login_gate_for_guest_and_panel_for_admin(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Masuk Panel Admin');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pusat Kendali Sinema Tegal');
    }

    public function test_admin_can_create_update_and_delete_movie_with_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        // Validation error on empty payload
        $this->actingAs($admin)
            ->post(route('admin.movies.store'), [])
            ->assertSessionHasErrors(['title', 'category_id', 'synopsis', 'director', 'release_year', 'duration_minutes', 'access_type']);

        // Create movie
        $this->actingAs($admin)
            ->post(route('admin.movies.store'), [
                'title' => 'Legenda Guci Tegal',
                'category_id' => $category->id,
                'synopsis' => 'Kisah legenda pemandian air panas Guci di lereng Slamet.',
                'director' => 'Budi Santoso',
                'release_year' => 2026,
                'duration_minutes' => 95,
                'access_type' => 'ticket',
                'ticket_price' => 25000,
            ])
            ->assertRedirect();

        $movie = Movie::where('title', 'Legenda Guci Tegal')->firstOrFail();
        $this->assertSame(25000, (int) $movie->ticket_price);

        // Update movie via Route Model Binding
        $this->actingAs($admin)
            ->put(route('admin.movies.update', $movie), [
                'title' => 'Legenda Guci Tegal (Remastered)',
                'category_id' => $category->id,
                'synopsis' => 'Versi remastered.',
                'director' => 'Budi Santoso',
                'release_year' => 2026,
                'duration_minutes' => 100,
                'access_type' => 'vip',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('movies', [
            'id' => $movie->id,
            'title' => 'Legenda Guci Tegal (Remastered)',
            'access_type' => 'vip',
        ]);

        // Delete movie via Route Model Binding
        $this->actingAs($admin)
            ->delete(route('admin.movies.destroy', $movie))
            ->assertRedirect();

        $this->assertDatabaseMissing('movies', ['id' => $movie->id]);
    }

    public function test_admin_can_manage_tracks_and_users_safely(): void
    {
        $admin = User::factory()->admin()->create();
        $targetUser = User::factory()->create([
            'role' => 'user',
            'is_vip' => false,
            'wallet_balance' => 10000,
        ]);
        $category = Category::factory()->create();

        // Store track
        $this->actingAs($admin)
            ->post(route('admin.tracks.store'), [
                'title' => 'Lir Ilir Pantura',
                'category_id' => $category->id,
                'artist' => 'Grup Gamelan Tegal',
                'release_year' => 2025,
                'duration_seconds' => 210,
                'access_type' => 'free',
                'audio_url' => '/audio/lir-ilir.mp3',
                'cover_url' => '/images/covers/lir-ilir.jpg',
            ])
            ->assertRedirect();

        $track = Track::where('title', 'Lir Ilir Pantura')->firstOrFail();

        // Delete track
        $this->actingAs($admin)
            ->delete(route('admin.tracks.destroy', $track))
            ->assertRedirect();

        $this->assertDatabaseMissing('tracks', ['id' => $track->id]);

        // Add balance rejects invalid negative amount
        $this->actingAs($admin)
            ->post(route('admin.users.add-balance', $targetUser), ['amount' => -5000])
            ->assertSessionHasErrors(['amount']);

        // Add balance succeeds atomically
        $this->actingAs($admin)
            ->post(route('admin.users.add-balance', $targetUser), ['amount' => 50000])
            ->assertRedirect();

        $this->assertSame(60000, (int) $targetUser->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $targetUser->id,
            'type' => 'topup',
            'amount' => 50000,
        ]);

        // Change role validates allowed roles
        $this->actingAs($admin)
            ->post(route('admin.users.change-role', $targetUser), ['role' => 'super_hacker'])
            ->assertSessionHasErrors(['role']);

        $this->actingAs($admin)
            ->post(route('admin.users.change-role', $targetUser), ['role' => 'creator'])
            ->assertRedirect();

        $this->assertSame('creator', $targetUser->fresh()->role);

        // Toggle VIP
        $this->actingAs($admin)
            ->post(route('admin.users.toggle-vip', $targetUser))
            ->assertRedirect();

        $this->assertTrue($targetUser->fresh()->is_vip);
    }

    public function test_demo_switch_is_disabled_in_production_environment(): void
    {
        $user = User::factory()->create();
        $originalEnv = $this->app['env'];

        try {
            $this->app['env'] = 'production';

            $this->get(route('demo.switch', $user))
                ->assertNotFound();
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_admin_login_redirect_verifies_admin_role(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'kurator@sinemategal.id',
        ]);
        $regularUser = User::factory()->create([
            'email' => 'penonton@sinemategal.id',
            'role' => 'user',
        ]);

        // Admin logging in via /admin gate succeeds
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'redirect_to' => '/admin',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->post(route('logout'));

        // Regular user trying /admin gate gets error on email
        $this->post('/login', [
            'email' => $regularUser->email,
            'password' => 'password',
            'redirect_to' => '/admin',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors(['email']);
    }
}
