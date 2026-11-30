<?php

namespace Tests\Feature\Infrastructure;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_phase_1_and_infrastructure_tables_exist(): void
    {
        $expectedTables = [
            'technician',
            'category',
            'location',
            'specification',
            'equipment',
            'status_record',
            'client',
            'rental_record',
            'equipment_order',
            'order',
            'admin',
            'admin_action_history',
            'sessions',
            'cache',
            'jobs',
        ];

        foreach ($expectedTables as $table) {
            $this->assertTrue(
                Schema::hasTable($table),
                "Expected database table [{$table}] does not exist."
            );
        }
    }
}
