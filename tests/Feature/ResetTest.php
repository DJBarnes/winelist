<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

/** winelist:reset rebuilds the database, so it can't run inside a test transaction. */
class ResetTest extends TestCase
{
    use DatabaseMigrations;

    protected $seed = true;

    public function test_the_reset_command_restores_the_starting_data(): void
    {
        Item::query()->delete();
        $this->artisan('winelist:reset --force')->assertSuccessful();
        $this->assertSame(80, Item::count());
    }
}
