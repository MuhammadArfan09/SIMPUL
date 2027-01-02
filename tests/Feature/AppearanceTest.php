<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tampilan_disimpan(): void
    {
        $user = User::factory()->create();
        $user->profile()->create(['username' => 'arfan']);
        $data = ['theme' => 'gelap', 'accent_color' => 'biru', 'button_style' => 'pil', 'profile_layout' => 'kiri'];

        $this->actingAs($user)->put('/dashboard/tampilan', $data)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('profiles', $data);
        $this->get('/u/arfan')->assertOk()->assertSee('#121A17');
    }

    public function test_pratinjau_hanya_untuk_pemilik_dan_tidak_menyimpan(): void
    {
        $user = User::factory()->create();
        $user->profile()->create(['username' => 'arfan']);

        $this->get('/u/arfan?theme=gelap')->assertDontSee('#121A17');
        $this->actingAs($user)->get('/u/arfan?theme=gelap')->assertSee('#121A17');
        $this->assertDatabaseHas('profiles', ['username' => 'arfan', 'theme' => 'kertas']);
    }
}
