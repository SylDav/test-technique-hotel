<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Stay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StayDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_a_customer_deletes_his_stays()
    {
        $customer = Customer::factory()->create();
        $stays = Stay::factory()->count(3)->for($customer)->create();

        $response = $this->delete(route('customers.destroy', $customer));

        $response->assertRedirect();

        $this->assertModelMissing($customer);
        foreach($stays as $stay){
            $this->assertModelMissing($stay);
        }
    }
}
