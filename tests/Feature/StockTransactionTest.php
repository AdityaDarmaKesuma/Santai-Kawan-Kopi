<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inbound;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTransactionTest extends TestCase
{
    use RefreshDatabase;

    private Product $susu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->susu = Product::create([
            'kode_barang' => 'KB-001', 'nama_barang' => 'Susu UHT', 'kategori' => 'Susu',
            'satuan' => 'Liter', 'stok' => 10, 'stok_minimal' => 5,
        ]);
    }

    public function test_staff_dashboard_shows_quick_actions(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Catat Barang Masuk')
            ->assertSee('Catat Barang Keluar')
            ->assertSee('Catatan Saya Hari Ini');
    }

    public function test_inbound_increases_stock_and_records_supplier(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)
            ->post(route('inbounds.store'), ['product_id' => $this->susu->id, 'supplier' => 'CV Susu Segar', 'jumlah' => 5])
            ->assertRedirect(route('inbounds.index'))
            ->assertSessionHas('success');

        $this->assertSame(15, $this->susu->fresh()->stok);
        $this->assertDatabaseHas('inbounds', ['product_id' => $this->susu->id, 'user_id' => $staf->id, 'supplier' => 'CV Susu Segar', 'jumlah_masuk' => 5]);
    }

    public function test_save_and_record_again_returns_to_form(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)
            ->post(route('outbounds.store'), ['product_id' => $this->susu->id, 'jumlah' => 2, 'catat_lagi' => 1])
            ->assertRedirect(route('outbounds.create'));

        $this->assertSame(8, $this->susu->fresh()->stok);
    }

    public function test_negative_inbound_quantity_is_rejected(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)
            ->from(route('inbounds.create'))
            ->post(route('inbounds.store'), ['product_id' => $this->susu->id, 'supplier' => 'CV Susu Segar', 'jumlah' => -3])
            ->assertRedirect(route('inbounds.create'))
            ->assertSessionHasErrors(['jumlah' => 'Jumlah barang tidak valid, harus lebih dari 0.']);

        $this->assertSame(10, $this->susu->fresh()->stok);
    }

    public function test_outbound_exceeding_stock_is_rejected(): void
    {
        $staf = User::factory()->create();

        $this->actingAs($staf)
            ->from(route('outbounds.create'))
            ->post(route('outbounds.store'), ['product_id' => $this->susu->id, 'jumlah' => 11])
            ->assertRedirect(route('outbounds.create'))
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(10, $this->susu->fresh()->stok);
        $this->assertDatabaseCount('outbounds', 0);
    }

    public function test_product_without_minimum_stock_is_rejected(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->from(route('products.create'))
            ->post(route('products.store'), [
                'kode_barang' => 'KB-002', 'nama_barang' => 'Gula Aren', 'kategori' => 'Sirup', 'satuan' => 'Kg', 'stok' => 5,
            ])
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors('stok_minimal');
    }

    public function test_product_with_transaction_history_cannot_be_deleted(): void
    {
        $owner = User::factory()->owner()->create();
        Inbound::create(['user_id' => $owner->id, 'product_id' => $this->susu->id, 'jumlah_masuk' => 1, 'tanggal_masuk' => now(), 'supplier' => 'A']);

        $this->actingAs($owner)
            ->delete(route('products.destroy', $this->susu))
            ->assertSessionHas('error');

        $this->assertModelExists($this->susu);
    }

    public function test_renaming_category_updates_products(): void
    {
        $owner = User::factory()->owner()->create();
        $kategori = Category::create(['nama_kategori' => 'Susu']);

        $this->actingAs($owner)
            ->put(route('categories.update', $kategori), ['nama_kategori' => 'Susu & Krimer'])
            ->assertSessionHas('success');

        $this->assertSame('Susu & Krimer', $this->susu->fresh()->kategori);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $owner = User::factory()->owner()->create();
        $kategori = Category::create(['nama_kategori' => 'Susu']);

        $this->actingAs($owner)
            ->delete(route('categories.destroy', $kategori))
            ->assertSessionHas('error');

        $this->assertModelExists($kategori);
    }

    public function test_stock_status_has_three_levels(): void
    {
        $this->assertSame('habis', Product::statusFor(0, 5)['key']);
        $this->assertSame('menipis', Product::statusFor(5, 5)['key']);
        $this->assertSame('aman', Product::statusFor(6, 5)['key']);
    }
}
