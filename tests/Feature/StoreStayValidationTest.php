<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoreStayValidationTest extends TestCase
{

    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'customer' => [
                'email' => 'test@example.com',
                'firstname' => 'John',
                'lastname' => 'Doe',
            ],
            'stay' => [
                'room_number' => '101',
                'start_date' => now()->addDays(1)->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
                'price' => 100.00,
            ],
        ], $overrides);
    }

    public function test_store_stay_validation(): void
    {
        $response = $this->post(route('stays.store'), $this->payload());

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('stays.index'));

        $this->assertDatabaseHas('customers', [
            'email' => 'test@example.com',
            'firstname' => 'John',
            'lastname' => 'Doe',
        ]);
        $this->assertDatabaseHas('stays', [
            'room_number' => '101',
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'price' => 100.00,
        ]);
    }

    public function test_end_date_cannot_be_before_start_date(): void
    {
        $response = $this->post(route('stays.store'), $this->payload([
            'stay' => [
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(1)->toDateString(),
            ],
        ]));

        $response->assertSessionHasErrors(['stay.end_date']);
    }

    public function test_price_cannot_be_negative(): void
    {
        $response = $this->post(route('stays.store'), $this->payload([
            'stay' => [
                'price' => -100.00,
            ],
        ]));

        $response->assertSessionHasErrors(['stay.price']);
    }

}
