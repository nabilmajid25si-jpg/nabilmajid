<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadFilesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'Admin']);
    }

    private function productPayload(array $extra = []): array
    {
        return array_merge([
            'name' => 'Kopi', 'sku' => 'SKU-1', 'category' => 'Minuman',
            'price' => 10000, 'stock' => 5, 'status' => 'Active',
        ], $extra);
    }

    public function test_user_bisa_upload_foto_profil_dan_foto_lama_terhapus(): void
    {
        Storage::fake('public');
        $user = $this->admin();

        $this->actingAs($user)->put(route('profile.update'), [
            'photo' => UploadedFile::fake()->image('a.jpg'),
        ])->assertSessionHasNoErrors();

        $first = $user->fresh()->photo;
        $this->assertNotNull($first);
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->put(route('profile.update'), [
            'photo' => UploadedFile::fake()->image('b.png'),
        ]);

        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($user->fresh()->photo);
    }

    public function test_foto_profil_menolak_file_bukan_gambar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->put(route('profile.update'), [
            'photo' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('photo');
    }

    public function test_admin_bisa_upload_banyak_gambar_produk(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('product.store'), $this->productPayload([
            'images' => [
                UploadedFile::fake()->image('1.jpg'),
                UploadedFile::fake()->image('2.png'),
                UploadedFile::fake()->image('3.webp'),
            ],
        ]))->assertSessionHasNoErrors();

        $product = Product::with('images')->firstOrFail();
        $this->assertCount(3, $product->images);
        foreach ($product->images as $image) {
            Storage::disk('public')->assertExists($image->path);
        }
    }

    public function test_edit_produk_bisa_hapus_dan_tambah_gambar_lalu_destroy_hapus_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('product.store'), $this->productPayload([
            'images' => [UploadedFile::fake()->image('1.jpg'), UploadedFile::fake()->image('2.jpg')],
        ]));
        $product = Product::with('images')->firstOrFail();
        [$a, $b] = $product->images->all();

        $this->actingAs($admin)->put(route('product.update', $product->product_id), $this->productPayload([
            'remove_images' => [$a->id],
            'images' => [UploadedFile::fake()->image('3.jpg')],
        ]))->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($a->path);
        $this->assertCount(2, $product->fresh()->images);

        $paths = $product->fresh()->images->pluck('path');
        $this->actingAs($admin)->delete(route('product.destroy', $product->product_id));

        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertDatabaseCount('product_images', 0);
    }

    public function test_halaman_guest_produk_menampilkan_gambar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('product.store'), $this->productPayload([
            'images' => [UploadedFile::fake()->image('1.jpg'), UploadedFile::fake()->image('2.jpg')],
        ]));
        auth()->logout();

        $response = $this->get(route('produk.index'))->assertOk()->assertSee('Kopi');
        $this->assertSame(2, substr_count($response->getContent(), 'carousel-item'));
    }

    public function test_halaman_admin_profile_dan_produk_bisa_dibuka(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('profile.edit'))->assertOk();
        $this->actingAs($admin)->get(route('product.create'))->assertOk()->assertSee('enctype="multipart/form-data"', false);
        $this->actingAs($admin)->get(route('product.index'))->assertOk();
        $this->get(route('pasokan.index'))->assertOk();
    }
}
