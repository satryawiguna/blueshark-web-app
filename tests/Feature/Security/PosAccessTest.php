<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('guests cannot access the pos', function () {
    $this->get('/admin/pos/create')->assertRedirect('/login');
});

test('users without order creation permission cannot access the pos', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin/pos/create')
        ->assertForbidden();
});

test('the pos route requires auth and the order creation permission', function () {
    $route = collect(Route::getRoutes())
        ->first(fn ($route) => $route->uri() === 'admin/pos/create');

    expect($route)->not->toBeNull();

    $middleware = $route->gatherMiddleware();

    expect($middleware)->toContain('auth')
        ->and(collect($middleware)->contains(fn ($m) => str_starts_with($m, 'can:create')))->toBeTrue();
});

test('a user with the order creation permission passes the policy check', function () {
    $role = Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
    $permission = Permission::create(['name' => 'create_order', 'guard_name' => 'web']);
    $role->givePermissionTo($permission);

    $user = User::factory()->create();
    $user->assignRole($role);

    expect(Gate::forUser($user)->allows('create', Order::class))->toBeTrue();
});
