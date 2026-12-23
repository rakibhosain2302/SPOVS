<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    private const PUBLIC_ROUTES = ['POST api/register', 'POST api/login', 'GET api/products-list'];

    public function test_every_api_route_except_the_public_ones_rejects_guests(): void
    {
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $method = $route->methods()[0];

            if (! str_starts_with($route->uri(), 'api/') || in_array("$method {$route->uri()}", self::PUBLIC_ROUTES, true)) {
                continue;
            }

            $uri = preg_replace('/\{[^}]+\}/', '1', $route->uri());

            // Without an Accept header too: the answer must be 401, not a redirect
            $this->call($method, $uri)->assertUnauthorized();
            $this->json($method, $uri)->assertUnauthorized();
            $checked++;
        }

        $this->assertGreaterThan(0, $checked);
    }

    public function test_public_routes_do_not_ask_for_a_token(): void
    {
        $this->postJson('/api/login')->assertUnprocessable();
        $this->postJson('/api/register')->assertUnprocessable();

        $productList = Route::getRoutes()->match(request()->create('/api/products-list'));
        $this->assertNotContains('auth:sanctum', $productList->gatherMiddleware());
    }

    public function test_a_signed_in_user_passes_the_login_check(): void
    {
        Sanctum::actingAs(new User(['name' => 'Staff', 'email' => 'staff@example.com']));

        $this->getJson('/api/user')->assertOk()->assertJsonPath('name', 'Staff');
        $this->postJson('/api/orders')->assertUnprocessable();
        $this->getJson('/api/verify-order/not-a-qr-code')->assertBadRequest();
    }
}
