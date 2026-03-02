<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    /**
     * Active le seeding après chaque rafraîchissement de base.
     */
    protected $seed = true;
    protected $seeder = RolePermissionSeeder::class;

    /**
     * Seme automatiquement les rôles/permissions avant chaque test.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Nettoie le cache des permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
