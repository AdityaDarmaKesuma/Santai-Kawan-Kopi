<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_is_redirected_to_dashboard_when_opening_owner_pages(): void
    {
        $staf = User::factory()->create();

        foreach (['users.index', 'products.index', 'categories.index', 'reports.index'] as $routeName) {
            $this->actingAs($staf)
                ->get(route($routeName))
                ->assertRedirect(route('home'))
                ->assertSessionHas('error');
        }
    }

    public function test_staff_can_open_transaction_pages(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)->get(route('inbounds.index'))->assertOk();
        $this->actingAs($staf)->get(route('outbounds.create'))->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_wrong_login_shows_indonesian_error_message(): void
    {
        User::factory()->owner()->create(['email' => 'owner@santaikawankopi.com']);

        $this->from(route('login'))
            ->post(route('login'), ['email' => 'owner@santaikawankopi.com', 'password' => 'salah-sandi'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);

        $this->assertGuest();
    }

    public function test_dashboard_lists_low_stock_items(): void
    {
        $owner = User::factory()->owner()->create();
        Product::create([
            'kode_barang' => 'KB-001', 'nama_barang' => 'Susu Full Cream', 'kategori' => 'Susu',
            'satuan' => 'Liter', 'stok' => 2, 'stok_minimal' => 5,
        ]);
        Product::create([
            'kode_barang' => 'KB-002', 'nama_barang' => 'Gula Aren', 'kategori' => 'Sirup',
            'satuan' => 'Kg', 'stok' => 20, 'stok_minimal' => 5,
        ]);

        $this->actingAs($owner)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Perlu Restok')
            ->assertSee('Susu Full Cream')
            ->assertDontSee('Gula Aren');
    }

    public function test_unused_transaction_routes_are_not_registered(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get('/inbounds/1/edit')->assertNotFound();
        $this->actingAs($owner)->delete('/outbounds/1')->assertNotFound();
    }
}
