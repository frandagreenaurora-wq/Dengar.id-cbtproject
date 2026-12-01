<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guest_sees_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }
}
