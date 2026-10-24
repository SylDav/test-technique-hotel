<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Stay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CustomerDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_a_stay_does_not_delete_customers()
    {
        $customer = Customer::factory()->create();
        $stay = Stay::factory()->for($customer)->create();

        $response = $this->delete(route('stays.destroy', $stay));

        $response->assertRedirect();

        $this->assertModelMissing($stay);
        $this->assertModelExists($customer);
    }
}
