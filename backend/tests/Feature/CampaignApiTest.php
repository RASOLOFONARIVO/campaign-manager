<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class CampaignApiTest extends TestCase
{
    public function test_campaign_list_requires_auth()
    {
        $response = $this->getJson('/api/campaigns');
        $response->assertStatus(401);
    }

    public function test_can_list_campaigns_authenticated()
    {
        Sanctum::actingAs(User::first());
        $response = $this->getJson('/api/campaigns');
        $response->assertStatus(200);
    }

    // ...autres tests...
}
