<?php

namespace Tests\Feature\Http\Controllers\Api\V1;

use Tests\TestCase;

class StatusControllerTest extends TestCase
{
    public function test_returns_connection_status_data(): void
    {
        config()->set('app.name', 'Thanh Thanh API');

        $response = $this->getJson(route('api.v1.status'));

        $response
            ->assertOk()
            ->assertExactJson([
                'data' => [
                    'application' => 'Thanh Thanh API',
                    'message' => 'Kết nối frontend và backend thành công!',
                    'status' => 'ok',
                ],
            ]);
    }
}
