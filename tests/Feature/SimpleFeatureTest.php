<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SimpleFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_basic_feature_test(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
