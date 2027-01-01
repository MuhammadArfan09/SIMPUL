<?php

namespace Tests\Feature;

use Tests\TestCase;

class AksesDashboardTest extends TestCase
{
    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}