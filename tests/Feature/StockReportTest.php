<?php

namespace Tests\Feature;

use App\Models\Inbound;
use App\Models\Outbound;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockReportTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Product $susu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->owner()->create();

        // Stok saat ini 30 = stok awal 1 Okt (20) + masuk (5 + 10) - keluar (3 + 2)
        $this->susu = Product::create([
            'kode_barang' => 'KB-001', 'nama_barang' => 'Susu UHT', 'kategori' => 'Susu',
            'satuan' => 'Liter', 'stok' => 30, 'stok_minimal' => 5,
        ]);

        Inbound::create(['user_id' => $this->owner->id, 'product_id' => $this->susu->id, 'jumlah_masuk' => 5, 'tanggal_masuk' => '2026-10-10', 'supplier' => 'Supplier Oktober']);
        Outbound::create(['user_id' => $this->owner->id, 'product_id' => $this->susu->id, 'jumlah_keluar' => 3, 'tanggal_keluar' => '2026-10-15']);
        Inbound::create(['user_id' => $this->owner->id, 'product_id' => $this->susu->id, 'jumlah_masuk' => 10, 'tanggal_masuk' => '2026-11-10', 'supplier' => 'Supplier November']);
        Outbound::create(['user_id' => $this->owner->id, 'product_id' => $this->susu->id, 'jumlah_keluar' => 2, 'tanggal_keluar' => '2026-11-20']);
    }

    public function test_pdf_report_is_downloaded_for_selected_period(): void
    {
        $response = $this->actingAs($this->owner)->post(route('reports.print'), [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]);

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'attachment; filename=Laporan_Stok_2026-11-01_sd_2026-11-30.pdf',
            $response->headers->get('content-disposition')
        );
    }

    public function test_report_mutation_only_counts_transactions_inside_period(): void
    {
        // Periode November: stok awal = 30 - 10 + 2 = 22, masuk 10, keluar 2, stok akhir 30
        $response = $this->actingAs($this->owner)->post(route('reports.excel'), [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]);

        $response->assertOk()
            ->assertSee('Supplier November')
            ->assertDontSee('Supplier Oktober');

        $product = $response->viewData('products')->firstWhere('id', $this->susu->id);
        $this->assertSame(22, $product->stok_awal);
        $this->assertSame(10, $product->total_masuk);
        $this->assertSame(2, $product->total_keluar);
        $this->assertSame(30, $product->stok_akhir);
    }

    public function test_report_for_past_period_reconstructs_closing_stock(): void
    {
        // Periode Oktober: stok awal = 30 - (5+10) + (3+2) = 20, masuk 5, keluar 3, stok akhir 22
        $response = $this->actingAs($this->owner)->post(route('reports.excel'), [
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-31',
        ]);

        $product = $response->viewData('products')->firstWhere('id', $this->susu->id);
        $this->assertSame(20, $product->stok_awal);
        $this->assertSame(5, $product->total_masuk);
        $this->assertSame(3, $product->total_keluar);
        $this->assertSame(22, $product->stok_akhir);
    }

    public function test_end_date_before_start_date_is_rejected(): void
    {
        $this->actingAs($this->owner)
            ->from(route('reports.index'))
            ->post(route('reports.print'), [
                'start_date' => '2026-11-30',
                'end_date' => '2026-11-01',
            ])
            ->assertRedirect(route('reports.index'))
            ->assertSessionHasErrors(['end_date']);
    }
}
