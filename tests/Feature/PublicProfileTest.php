<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_hanya_tautan_aktif_yang_tampil(): void
    {
        $user = User::factory()->create();
        $user->profile()->save(new \App\Models\Profile(['username' => 'arfan']));
        $user->links()->create(['title' => 'Tampil', 'url' => 'https://example.com', 'platform' => 'website', 'position' => 1]);
        $user->links()->create(['title' => 'Rahasia', 'url' => 'https://example.org', 'platform' => 'website', 'position' => 2])
            ->forceFill(['is_active' => false])->save();

        $this->get('/u/arfan')->assertOk()->assertSee('Tampil')->assertDontSee('Rahasia');
        $this->get('/u/tidakada')->assertNotFound();
    }
}