<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_username_disimpan_dan_harus_unik(): void
    {
        $pertama = User::factory()->create();
        $kedua = User::factory()->create();

        $this->actingAs($pertama)
            ->put('/dashboard/profil', ['username' => 'Arfan'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('profiles', ['user_id' => $pertama->id, 'username' => 'arfan']);

        $this->actingAs($kedua)
            ->put('/dashboard/profil', ['username' => 'arfan'])
            ->assertSessionHasErrors('username');
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put('/dashboard/profil', [
                'username' => 'arfan',
                'avatar' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors('avatar');
    }
}