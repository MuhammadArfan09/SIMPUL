<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_url_berbahaya_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/dashboard/tautan', ['title' => 'X', 'url' => 'javascript:alert(1)', 'platform' => 'website'])
            ->assertSessionHasErrors('url');
    }

    public function test_tidak_bisa_menghapus_tautan_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $link = $pemilik->links()->create(['title' => 'A', 'url' => 'https://example.com', 'platform' => 'website', 'position' => 1]);

        $this->actingAs(User::factory()->create())
            ->delete("/dashboard/tautan/{$link->id}")
            ->assertNotFound();

        $this->assertModelExists($link);
    }
    public function test_pemilik_bisa_mengubah_status_dan_urutan(): void
    {
        $user = User::factory()->create();
        $a = $user->links()->create(['title' => 'A', 'url' => 'https://example.com', 'platform' => 'website', 'position' => 1]);
        $b = $user->links()->create(['title' => 'B', 'url' => 'https://example.org', 'platform' => 'website', 'position' => 2]);

        $this->actingAs($user)->put("/dashboard/tautan/{$a->id}", [
            'title' => 'Baru', 'url' => 'https://example.net', 'platform' => 'github',
        ])->assertSessionHasNoErrors();

        $this->patch("/dashboard/tautan/{$a->id}/status");
        $this->patch("/dashboard/tautan/{$b->id}/urutan", ['arah' => 'naik']);

        $this->assertSame('Baru', $a->fresh()->title);
        $this->assertEquals(0, $a->fresh()->is_active);
        $this->assertEquals(1, $b->fresh()->position);
        $this->assertEquals(2, $a->fresh()->position);
    }

    public function test_tidak_bisa_mengubah_tautan_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $link = $pemilik->links()->create(['title' => 'A', 'url' => 'https://example.com', 'platform' => 'website', 'position' => 1]);

        $this->actingAs(User::factory()->create());

        $this->put("/dashboard/tautan/{$link->id}", ['title' => 'X', 'url' => 'https://example.org', 'platform' => 'website'])->assertNotFound();
        $this->patch("/dashboard/tautan/{$link->id}/status")->assertNotFound();
        $this->patch("/dashboard/tautan/{$link->id}/urutan", ['arah' => 'naik'])->assertNotFound();
    }
}