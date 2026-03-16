<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\TrainScheduleGenerator;
use App\Services\SafeDatabaseService;
use Exception;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        $safeDb = new SafeDatabaseService();
        $generator = new TrainScheduleGenerator();

        try {

            $safeDb->run(function () use ($generator) {
                $generator->generateWeekly();
            }, 'TrainSeeder');

            $this->command->info('TrainSeeder completed successfully.');

        } catch (Exception $e) {

            $this->command->error('TrainSeeder failed. Check logs.');

        }
    }
}