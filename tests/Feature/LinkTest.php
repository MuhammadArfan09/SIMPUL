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
}