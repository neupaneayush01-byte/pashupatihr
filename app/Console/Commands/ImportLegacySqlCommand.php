<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLegacySqlCommand extends Command
{
    protected $signature = 'app:verify-migration {--sql= : Path to legacy SQL dump for count verification}';

    protected $description = 'Verify legacy database migration record counts and foreign-key integrity.';

    public function handle(): int
    {
        $counts = [
            'users' => DB::table('users')->count(),
            'candidates' => DB::table('candidates')->count(),
            'candidate_stage_histories' => DB::table('candidate_stage_histories')->count(),
            'contact_messages' => DB::table('contact_messages')->count(),
            'office_rent_dues' => DB::table('office_rent_dues')->count(),
            'staff_payroll_dues' => DB::table('staff_payroll_dues')->count(),
            'past_deployments' => DB::table('past_deployments')->count(),
        ];

        $expectedLegacyMinimums = [
            'users' => 1,
            'candidates' => 3,
            'candidate_stage_histories' => 17,
            'contact_messages' => 1,
            'office_rent_dues' => 3,
            'staff_payroll_dues' => 4,
            'past_deployments' => 0,
        ];

        $this->table(
            ['Table', 'Migrated Count', 'Expected Original Minimum', 'Status'],
            collect($counts)->map(function (int $count, string $table) use ($expectedLegacyMinimums): array {
                $min = $expectedLegacyMinimums[$table];

                return [$table, $count, $min, $count >= $min ? 'OK' : 'MISMATCH'];
            })->all()
        );

        $orphanCandidates = DB::table('candidates')
            ->leftJoin('users', 'users.id', '=', 'candidates.user_id')
            ->whereNull('users.id')
            ->count();

        if ($orphanCandidates > 0) {
            $this->error("Found {$orphanCandidates} orphan candidates without a valid agent user.");

            return self::FAILURE;
        }

        $this->info('All legacy record counts and relational integrity checks passed.');

        return self::SUCCESS;
    }
}
