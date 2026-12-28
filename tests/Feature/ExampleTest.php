<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        if (config('database.default') !== 'sqlite') {
            throw new RuntimeException('Jalankan php artisan config:clear terlebih dahulu.');
        }
    }

    public function test_homepage_terbuka(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_mahasiswa_tidak_bisa_melanggar_akses(): void
    {
        $pemilik = User::factory()->create(['role' => 'mahasiswa']);
        $lain = User::factory()->create(['role' => 'mahasiswa']);
        $produk = Product::create([
            'user_id' => $pemilik->id,
            'category_id' => Category::create(['nama_kategori' => 'Buku'])->id,
            'nama_produk' => 'Kalkulus',
            'harga' => 50000,
        ]);

        $this->actingAs($lain)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($lain)->delete("/mahasiswa/produk/{$produk->id}")->assertForbidden();
    }
}