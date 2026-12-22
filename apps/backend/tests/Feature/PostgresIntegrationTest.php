<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class PostgresIntegrationTest extends TestCase
{
    public function test_postgresql_connectivity_and_assertions(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->markTestSkipped('PostgreSQL integration test runs in Docker/CI only.');
        }
        $version = DB::selectOne('select version() as v')->v;
        $this->assertStringContainsString('PostgreSQL 18', $version);
        DB::statement('create table if not exists m11_probe (id serial primary key, marker text)');
        DB::table('m11_probe')->insert(['marker' => env('CI_MARKER', 'ci-persistence-probe')]);
        $this->assertSame(env('CI_MARKER', 'ci-persistence-probe'), DB::table('m11_probe')->latest('id')->value('marker'));
    }
}
