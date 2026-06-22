<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportAll extends Command
{
    protected $signature = 'rde:import-all {--truncate : Truncate tables first}';
    protected $description = 'Import all data from FoxPro DBF files';

    public function handle()
    {
        $truncate = $this->option('truncate');

        $commands = [
            'rde:import-parts',
            'rde:import-customers',
            'rde:import-vendors',
            'rde:import-job-orders',
            'rde:import-job-details',
            'rde:import-transactions',
            'rde:import-fifo',
            'rde:import-avrg',
            'rde:import-purchase-orders',
            'rde:import-purchase-requisitions',
            'rde:import-ap',
            'rde:import-ar',
            'rde:import-tax-in',
            'rde:import-tax-out',
            'rde:import-time-records',
            'rde:import-time-in',
            'rde:import-stock-takes',
            'rde:import-employees',
            'rde:import-groups',
            'rde:import-contracts',
            'rde:import-schedules',
            'rde:import-constants',
        ];

        foreach ($commands as $cmd) {
            $this->call($cmd, ['--truncate' => $truncate]);
        }

        $this->info('All data imported successfully!');

        return 0;
    }
}
