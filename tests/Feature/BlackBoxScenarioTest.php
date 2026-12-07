<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Skenario pengujian black-box (Bab IV skripsi) yang belum tercakup oleh test lain:
 * login sah, logout, pengelolaan master barang & kategori, ekspor Excel, dan ubah kata sandi.
 */
class BlackBoxScenarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_login_opens_dashboard(): void
    {
        $owner = User::factory()->owner()->create([
            'email' => 'owner@santaikawankopi.com',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post(route('login'), ['email' => 'owner@santaikawankopi.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($owner);
    }

    public function test_logout_ends_session(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)->post(route('logout'))->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_owner_can_add_product(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('products.store'), [
                'kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'kategori' => 'Sirup',
                'satuan' => 'Liter', 'stok' => 4, 'stok_minimal' => 2,
            ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', ['kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'stok' => 4]);
    }

    public function test_duplicate_product_code_is_rejected(): void
    {
        $owner = User::factory()->owner()->create();
        Product::create([
            'kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'kategori' => 'Sirup',
            'satuan' => 'Liter', 'stok' => 4, 'stok_minimal' => 2,
        ]);

        $this->actingAs($owner)
            ->from(route('products.create'))
            ->post(route('products.store'), [
                'kode_barang' => 'KB-010', 'nama_barang' => 'Sirup Vanila', 'kategori' => 'Sirup',
                'satuan' => 'Botol', 'stok' => 3, 'stok_minimal' => 1,
            ])
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['kode_barang' => 'Kode barang sudah digunakan, silakan gunakan kode lain.']);

        $this->assertDatabaseCount('products', 1);
    }

    public function test_owner_can_update_product(): void
    {
        $owner = User::factory()->owner()->create();
        $product = Product::create([
            'kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'kategori' => 'Sirup',
            'satuan' => 'Liter', 'stok' => 4, 'stok_minimal' => 2,
        ]);

        $this->actingAs($owner)
            ->put(route('products.update', $product), [
                'kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'kategori' => 'Sirup',
                'satuan' => 'Liter', 'stok' => 4, 'stok_minimal' => 3,
            ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success');

        $this->assertSame(3, $product->fresh()->stok_minimal);
    }

    public function test_owner_can_delete_product_without_transactions(): void
    {
        $owner = User::factory()->owner()->create();
        $product = Product::create([
            'kode_barang' => 'KB-010', 'nama_barang' => 'Gula Aren Cair', 'kategori' => 'Sirup',
            'satuan' => 'Liter', 'stok' => 4, 'stok_minimal' => 2,
        ]);

        $this->actingAs($owner)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($product);
    }

    public function test_owner_can_add_category_and_duplicates_are_rejected(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('categories.store'), ['nama_kategori' => 'Kemasan'])
            ->assertSessionHas('success');

        $this->actingAs($owner)
            ->post(route('categories.store'), ['nama_kategori' => 'Kemasan'])
            ->assertSessionHasErrorsIn('tambah', ['nama_kategori' => 'Nama kategori ini sudah ada.']);

        $this->assertSame(1, Category::where('nama_kategori', 'Kemasan')->count());
    }

    public function test_excel_report_is_downloaded(): void
    {
        $owner = User::factory()->owner()->create();

        $response = $this->actingAs($owner)->post(route('reports.excel'), [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]);

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.ms-excel');
        $this->assertStringContainsString(
            'Laporan_Stok_2026-11-01_sd_2026-11-30.xls',
            $response->headers->get('content-disposition')
        );
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $staf = User::factory()->create(['password' => Hash::make('sandiLama123')]);

        $this->actingAs($staf)
            ->from(route('profile.index'))
            ->post(route('profile.update'), [
                'name' => $staf->name, 'email' => $staf->email,
                'current_password' => 'salahSandi', 'new_password' => 'sandiBaru123', 'new_password_confirmation' => 'sandiBaru123',
            ])
            ->assertSessionHasErrors(['current_password' => 'Kata sandi saat ini salah!']);

        $this->assertTrue(Hash::check('sandiLama123', $staf->fresh()->password));

        $this->actingAs($staf)
            ->post(route('profile.update'), [
                'name' => $staf->name, 'email' => $staf->email,
                'current_password' => 'sandiLama123', 'new_password' => 'sandiBaru123', 'new_password_confirmation' => 'sandiBaru123',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('sandiBaru123', $staf->fresh()->password));
    }
}
