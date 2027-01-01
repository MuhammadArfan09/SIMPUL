<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

use Tests\TestCase;
use App\Models\User;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_kunjungan_dan_klik_dihitung(): void
    {
        $user = User::factory()->create();
        $user->profile()->create(['username' => 'arfan']);
        $link = $user->links()->create(['title' => 'A', 'url' => 'https://example.com', 'platform' => 'website', 'position' => 1]);

        $this->get('/u/arfan')->assertOk();
        $this->get("/go/{$link->id}")->assertRedirect('https://example.com');

        $this->assertDatabaseCount('profile_visits', 1);
        $this->assertDatabaseCount('link_clicks', 1);
    }
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
