<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegacyDatabaseSeeder extends Seeder
{
    /**
     * Seed exact records preserved from pashupatihr.sql without duplicates.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedCandidates();
        $this->seedCandidateStageHistories();
        $this->seedContactMessages();
        $this->seedOfficeRentDues();
        $this->seedStaffPayrollDues();
        $this->resetAutoIncrements();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Ayush Neupane',
                'email' => 'cao.ayushneupane@gmail.com',
                'phone' => '9841946102',
                'password' => '$2y$10$R.UNh.SQKF9HjkdTJqIDuud.OitZlLr/M1AiWVuVwQaqgfcDr2/Q6',
                'role' => 'admin',
                'is_owner' => true,
                'must_change_password' => false,
                'status' => 'active',
                'photo' => '1765972924_810A4381.JPG',
                'salary' => 0.00,
                'last_login' => '2025-12-18 18:24:57',
                'last_verified_at' => '2025-12-18 18:24:57',
                'created_at' => '2025-12-17 10:40:00',
                'updated_at' => '2025-12-17 10:40:00',
            ],
        ];

        DB::table('users')->where('email', '!=', 'cao.ayushneupane@gmail.com')->delete();

        foreach ($users as $row) {
            DB::table('users')->updateOrInsert(['email' => $row['email']], $row);
        }
    }

    private function seedCandidates(): void
    {
        $ownerId = (int) DB::table('users')->where('email', 'cao.ayushneupane@gmail.com')->value('id');

        $candidates = [
            [
                'id' => 1,
                'user_id' => $ownerId,
                'full_name' => 'test',
                'passport_no' => '12345',
                'mofa_no' => null,
                'visa_date' => null,
                'deployment_date' => null,
                'country' => 'india',
                'stage' => 'Interview',
                'shram_ready' => 'No',
                'job_title' => 'tet1',
                'company_name' => 'testing',
                'photo' => '1765969739_ppl.png',
                'created_at' => '2025-12-17 11:08:59',
                'updated_at' => '2025-12-17 14:16:41',
            ],
            [
                'id' => 2,
                'user_id' => $ownerId,
                'full_name' => 'test2',
                'passport_no' => '89898',
                'mofa_no' => 'E-saan',
                'visa_date' => null,
                'deployment_date' => null,
                'country' => 'pakistan',
                'stage' => 'Approved',
                'shram_ready' => 'No',
                'job_title' => 'test2',
                'company_name' => 'testiing',
                'photo' => '1766045631_810A4269.JPG',
                'created_at' => '2025-12-17 12:49:06',
                'updated_at' => '2025-12-18 08:22:08',
            ],
            [
                'id' => 3,
                'user_id' => $ownerId,
                'full_name' => 'jagdish',
                'passport_no' => '1234',
                'mofa_no' => 'E-2923820323',
                'visa_date' => null,
                'deployment_date' => null,
                'country' => 'saudi',
                'stage' => 'Final Approval',
                'shram_ready' => 'Yes',
                'job_title' => 'cook',
                'company_name' => 'mehan',
                'photo' => '1766040382_810A4294.JPG',
                'created_at' => '2025-12-18 06:46:22',
                'updated_at' => '2025-12-18 07:26:09',
            ],
        ];

        foreach ($candidates as $row) {
            DB::table('candidates')->updateOrInsert(['id' => $row['id']], $row);
        }
    }

    private function seedCandidateStageHistories(): void
    {
        $ownerId = (int) DB::table('users')->where('email', 'cao.ayushneupane@gmail.com')->value('id');

        $histories = [
            ['id' => 1, 'candidate_id' => 1, 'stage' => 'Interview', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:32:25'],
            ['id' => 2, 'candidate_id' => 1, 'stage' => 'Approved', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:32:35'],
            ['id' => 3, 'candidate_id' => 1, 'stage' => 'Approved', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:32:39'],
            ['id' => 4, 'candidate_id' => 2, 'stage' => 'Interview', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:34:12'],
            ['id' => 5, 'candidate_id' => 2, 'stage' => 'Approved', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:42:32'],
            ['id' => 6, 'candidate_id' => 2, 'stage' => 'Final Approval', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:47:07'],
            ['id' => 7, 'candidate_id' => 1, 'stage' => 'Approved', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:50:25'],
            ['id' => 8, 'candidate_id' => 2, 'stage' => 'Interview', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:50:34'],
            ['id' => 9, 'candidate_id' => 2, 'stage' => 'Ticketed', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:50:44'],
            ['id' => 10, 'candidate_id' => 2, 'stage' => 'Deployed', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:51:11'],
            ['id' => 11, 'candidate_id' => 2, 'stage' => 'Final Approval', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 18:51:19'],
            ['id' => 12, 'candidate_id' => 1, 'stage' => 'Interview', 'changed_by' => $ownerId, 'changed_at' => '2025-12-17 20:01:41'],
            ['id' => 13, 'candidate_id' => 2, 'stage' => 'Ticketed', 'changed_by' => $ownerId, 'changed_at' => '2025-12-18 12:28:32'],
            ['id' => 14, 'candidate_id' => 3, 'stage' => 'Interview', 'changed_by' => $ownerId, 'changed_at' => '2025-12-18 12:31:33'],
            ['id' => 15, 'candidate_id' => 3, 'stage' => 'Final Approval', 'changed_by' => $ownerId, 'changed_at' => '2025-12-18 13:10:42'],
            ['id' => 16, 'candidate_id' => 2, 'stage' => 'Final Approval', 'changed_by' => $ownerId, 'changed_at' => '2025-12-18 14:06:46'],
            ['id' => 17, 'candidate_id' => 2, 'stage' => 'Approved', 'changed_by' => $ownerId, 'changed_at' => '2025-12-18 14:07:08'],
        ];

        foreach ($histories as $row) {
            DB::table('candidate_stage_histories')->updateOrInsert(['id' => $row['id']], $row);
        }
    }

    private function seedContactMessages(): void
    {
        DB::table('contact_messages')->updateOrInsert(
            ['id' => 1],
            [
                'id' => 1,
                'name' => 'ayush neupane',
                'email' => 'neupaneayush01@gmail.com',
                'phone' => '9841946102',
                'subject' => 'testig',
                'message' => 'this is test message',
                'status' => 'new',
                'created_at' => '2025-12-18 18:08:36',
                'updated_at' => '2025-12-18 18:08:36',
            ]
        );
    }

    private function seedOfficeRentDues(): void
    {
        $rents = [
            [
                'id' => 1,
                'rent_month' => 6,
                'rent_year' => 2025,
                'due_amount' => 44000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-17 20:16:02',
                'updated_at' => '2025-12-17 20:16:02',
            ],
            [
                'id' => 2,
                'rent_month' => 7,
                'rent_year' => 2025,
                'due_amount' => 69000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-17 20:16:15',
                'updated_at' => '2025-12-17 20:16:15',
            ],
            [
                'id' => 3,
                'rent_month' => 8,
                'rent_year' => 2025,
                'due_amount' => 69000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-18 14:14:28',
                'updated_at' => '2025-12-18 14:14:28',
            ],
        ];

        foreach ($rents as $row) {
            DB::table('office_rent_dues')->updateOrInsert(['id' => $row['id']], $row);
        }
    }

    private function seedStaffPayrollDues(): void
    {
        $ownerId = (int) DB::table('users')->where('email', 'cao.ayushneupane@gmail.com')->value('id');

        $payrolls = [
            [
                'id' => 1,
                'staff_id' => $ownerId,
                'salary_month' => 7,
                'salary_year' => 2025,
                'due_amount' => 20000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-17 19:19:31',
                'updated_at' => '2025-12-17 19:19:31',
            ],
            [
                'id' => 2,
                'staff_id' => $ownerId,
                'salary_month' => 8,
                'salary_year' => 2025,
                'due_amount' => 20000.00,
                'status' => 'paid',
                'paid_at' => '2025-12-17 19:22:04',
                'created_at' => '2025-12-17 19:19:47',
                'updated_at' => '2025-12-17 19:19:47',
            ],
            [
                'id' => 3,
                'staff_id' => $ownerId,
                'salary_month' => 6,
                'salary_year' => 2025,
                'due_amount' => 20000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-17 19:20:47',
                'updated_at' => '2025-12-17 19:20:47',
            ],
            [
                'id' => 4,
                'staff_id' => $ownerId,
                'salary_month' => 8,
                'salary_year' => 2025,
                'due_amount' => 20000.00,
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => '2025-12-17 19:22:23',
                'updated_at' => '2025-12-17 19:22:23',
            ],
        ];

        foreach ($payrolls as $row) {
            DB::table('staff_payroll_dues')->updateOrInsert(['id' => $row['id']], $row);
        }
    }

    private function resetAutoIncrements(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE users AUTO_INCREMENT = 6');
            DB::statement('ALTER TABLE candidates AUTO_INCREMENT = 4');
            DB::statement('ALTER TABLE candidate_stage_histories AUTO_INCREMENT = 18');
            DB::statement('ALTER TABLE contact_messages AUTO_INCREMENT = 2');
            DB::statement('ALTER TABLE office_rent_dues AUTO_INCREMENT = 4');
            DB::statement('ALTER TABLE staff_payroll_dues AUTO_INCREMENT = 5');
        }
    }
}
