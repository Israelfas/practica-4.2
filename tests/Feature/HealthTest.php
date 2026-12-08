<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Pruebas de GET /api/health. El pipeline de GitHub Actions las ejecuta en
 * cada push y en cada pull request.
 */
class HealthTest extends TestCase
{
    public function test_health_responde_200_con_status_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_health_trae_los_campos_del_contrato(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonStructure(['status', 'instancia', 'host', 'php', 'hora']);
    }

    public function test_health_informa_la_instancia_configurada(): void
    {
        config(['app.instancia' => 'ci']);

        $this->getJson('/api/health')->assertJsonPath('instancia', 'ci');
    }
}
