<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * 測試路由：GET /up（Laravel 內建健康檢查）
 */
class HealthCheckTest extends TestCase
{
    public function test_health_check_endpoint_is_up(): void
    {
        $this->get('/up')->assertOk();
    }
}
