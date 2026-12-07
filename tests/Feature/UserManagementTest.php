<?php

namespace Tests\Feature;

use App\Models\Inbound;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_user_list(): void
    {
        $owner = User::factory()->owner()->create();
        $staf = User::factory()->create(['name' => 'Barista Pagi']);

        $this->actingAs($owner)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Kelola Pengguna')
            ->assertSee($staf->name);
    }

    public function test_owner_can_create_staff_account_that_can_log_in(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('users.store'), [
                'name' => 'Andi Barista',
                'email' => 'andi@santaikawankopi.com',
                'role' => 'staf',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $staf = User::where('email', 'andi@santaikawankopi.com')->firstOrFail();
        $this->assertSame('staf', $staf->role);
        $this->assertTrue(Hash::check('rahasia123', $staf->password));

        auth()->logout();

        $this->post(route('login'), [
            'email' => 'andi@santaikawankopi.com',
            'password' => 'rahasia123',
        ])->assertRedirect('/home');

        $this->assertAuthenticatedAs($staf);
    }

    public function test_creating_user_requires_matching_password_confirmation(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->from(route('users.index'))
            ->post(route('users.store'), [
                'name' => 'Andi',
                'email' => 'andi@santaikawankopi.com',
                'role' => 'staf',
                'password' => 'rahasia123',
                'password_confirmation' => 'berbeda123',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHasErrorsIn('tambah', ['password']);

        $this->assertDatabaseMissing('users', ['email' => 'andi@santaikawankopi.com']);
    }

    public function test_owner_can_update_user_without_changing_password(): void
    {
        $owner = User::factory()->owner()->create();
        $staf = User::factory()->create();
        $oldPassword = $staf->password;

        $this->actingAs($owner)
            ->put(route('users.update', $staf), [
                'name' => 'Nama Baru',
                'email' => $staf->email,
                'role' => 'staf',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('users.index'));

        $staf->refresh();
        $this->assertSame('Nama Baru', $staf->name);
        $this->assertSame($oldPassword, $staf->password);
    }

    public function test_owner_cannot_demote_or_delete_own_account(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->put(route('users.update', $owner), [
                'name' => $owner->name,
                'email' => $owner->email,
                'role' => 'staf',
            ])
            ->assertSessionHas('error');

        $this->actingAs($owner)
            ->delete(route('users.destroy', $owner))
            ->assertSessionHas('error');

        $this->assertSame('owner', $owner->fresh()->role);
    }

    public function test_owner_can_delete_user_without_transactions(): void
    {
        $owner = User::factory()->owner()->create();
        $staf = User::factory()->create();

        $this->actingAs($owner)
            ->delete(route('users.destroy', $staf))
            ->assertRedirect(route('users.index'));

        $this->assertModelMissing($staf);
    }

    public function test_user_with_transaction_history_cannot_be_deleted(): void
    {
        $owner = User::factory()->owner()->create();
        $staf = User::factory()->create();
        $product = Product::create([
            'kode_barang' => 'KB-001', 'nama_barang' => 'Susu UHT', 'kategori' => 'Susu',
            'satuan' => 'Liter', 'stok' => 10, 'stok_minimal' => 5,
        ]);
        Inbound::create([
            'user_id' => $staf->id, 'product_id' => $product->id, 'jumlah_masuk' => 5,
            'tanggal_masuk' => now(), 'supplier' => 'Supplier A',
        ]);

        $this->actingAs($owner)
            ->delete(route('users.destroy', $staf))
            ->assertSessionHas('error');

        $this->assertModelExists($staf);
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Orang Asing',
            'email' => 'asing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'asing@example.com']);
    }
}
