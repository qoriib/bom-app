<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MaterialSeeder::class,
            SapBomSnapshotSeeder::class,
            SapBomSnapshotItemSeeder::class,
            BomChangeProposalSeeder::class,
            BomProposalItemSeeder::class,
            BomComparisonLogSeeder::class,
            BomWorkflowHistorySeeder::class,
        ]);
    }
}
