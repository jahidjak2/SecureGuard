<?php
namespace App\Console\Commands;
use App\Services\{DataIntegrity,FileIntegrity};
use Illuminate\Console\Command;
class Scan extends Command {
    protected $signature = 'secureguard:scan';
    protected $description = 'Run file integrity, cross-checking, consistency and validation checks';
    public function handle(): void {
        $files = FileIntegrity::scan(); $issues = DataIntegrity::raiseAlerts();
        $this->info("File problems: $files, data issues: $issues");
    }
}
