<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_can_register_and_is_automatically_logged_in(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Akun Baru',
            'email' => 'akunbaru@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'akunbaru@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(password_verify('rahasia123', $user->password));
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->create(['email' => 'sudahada@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Akun Ganda',
                'email' => 'sudahada@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'berbedasandi',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
        $this->assertSame(1, User::where('email', 'sudahada@example.com')->count());
    }

    public function test_stock_movements_update_stock_and_reject_insufficient_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Keripik Original',
            'sku' => 'KPF-001',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 12000,
        ]);

        $this->actingAs($user)
            ->post(route('movements.store'), [
                'product_id' => $product->id,
                'type' => 'masuk',
                'quantity' => 5,
                'description' => 'Stok tambahan',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(15, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'quantity' => 5,
        ]);

        $this->post(route('movements.store'), [
            'product_id' => $product->id,
            'type' => 'keluar',
            'quantity' => 16,
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(15, $product->fresh()->stock);
        $this->assertSame(1, StockMovement::count());
    }

    public function test_product_creation_records_initial_stock(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('products.store'), [
                'name' => 'Keripik Cokelat',
                'sku' => 'KPF-002',
                'stock' => 12,
                'min_stock' => 3,
                'price' => 15000,
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $product = Product::where('sku', 'KPF-002')->firstOrFail();
        $this->assertSame(12, $product->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'quantity' => 12,
            'description' => 'Stok awal produk',
        ]);
    }

    public function test_user_can_update_account_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.update'), [
                'name' => 'Admin Baru',
                'email' => $user->email,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('Admin Baru', $user->fresh()->name);
    }

    public function test_authenticated_user_can_open_operational_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->get(route('movements.create', 'masuk'))->assertOk();
        $this->get(route('movements.create', 'keluar'))->assertOk();
        $this->get(route('movements.index'))->assertOk();
        $this->get(route('reports.index'))->assertOk();
        $this->get(route('settings.edit'))->assertOk();
    }
}
