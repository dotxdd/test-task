<?php

namespace Modules\Patient\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Patient\Models\Patient;
use Modules\Patient\Models\Order;
use Modules\Patient\Models\Result;
use Tests\TestCase;

class ResultsTest extends TestCase
{
    use RefreshDatabase;


    /**
     * Test: Sprawdza, czy niezalogowany użytkownik nie ma dostępu do wyników.
     * @test
     */
    public function an_unauthenticated_user_cannot_retrieve_results(): void
    {
        $response = $this->getJson('/api/results');

        $response->assertStatus(401);
    }
}