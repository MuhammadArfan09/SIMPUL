<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    private array $pilihan = ['theme' => 'gelap', 'accent_color' => 'biru', 'button_style' => 'kaca', 'profile_layout' => 'kiri'];

    private function pemilik(): User
    {
        $user = User::factory()->create();
        $user->profile()->create(['username' => 'arfan']);

        return $user;
    }

    public function test_tampilan_disimpan(): void
    {
        $this->actingAs($this->pemilik())->put('/dashboard/tampilan', $this->pilihan)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('profiles', $this->pilihan);
    }

    public function test_pratinjau_hanya_untuk_pemilik_dan_tidak_menyimpan(): void
    {
        $user = $this->pemilik();

        $this->get('/u/arfan?theme=gelap')->assertDontSee('#121A17');
        $this->actingAs($user)->get('/u/arfan?theme=gelap')->assertSee('#121A17');
        $this->assertDatabaseHas('profiles', ['username' => 'arfan', 'theme' => 'kertas']);
    }

    public function test_wallpaper_bisa_diunggah_dan_dihapus(): void
    {
        Storage::fake('public');
        $user = $this->pemilik();

        $this->actingAs($user)->put('/dashboard/tampilan', $this->pilihan + [
            'wallpaper' => UploadedFile::fake()->create('a.jpg', 10, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        $path = $user->profile()->first()->wallpaper;
        Storage::disk('public')->assertExists($path);

        $this->put('/dashboard/tampilan', $this->pilihan + ['hapus_wallpaper' => '1']);
        Storage::disk('public')->assertMissing($path);
    }
}
