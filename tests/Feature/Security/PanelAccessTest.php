<?php

use App\Models\User;
use Filament\Facades\Filament;
use Spatie\Permission\Models\Role;

test('a super admin can access the admin panel and customer panel', function () {
    $role = Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
    $user = User::factory()->create();
    $user->assignRole($role);

    expect($user->canAccessPanel(Filament::getPanel('admin')))->toBeTrue();
    expect($user->canAccessPanel(Filament::getPanel('customer')))->toBeTrue();
});

test('a regular user can access only the customer panel', function () {
    $user = User::factory()->create();

    expect($user->canAccessPanel(Filament::getPanel('admin')))->toBeFalse();
    expect($user->canAccessPanel(Filament::getPanel('customer')))->toBeTrue();
});
