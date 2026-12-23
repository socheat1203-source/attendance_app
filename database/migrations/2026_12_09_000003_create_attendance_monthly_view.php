<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * បង្កើត VIEW ឈ្មោះ "attendance_monthly"
     *
     * ស្រង់សរុប៖ សិស្សម្នាក់ៗ ក្នុងមួយខែ មក / អវត្តមាន / ច្បាប់ ប៉ុន្មានដង
     * សិស្សម្នាក់ = 1 ជួរ ក្នុង 1 ខែ
     *
     * GROUP BY = ដាក់ជាក្រុម (សិស្ស + ខែ)
     * SUM(status = 'absent') = រាប់ចំនួនដងដែល status ជា absent
     */
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW attendance_monthly AS
            SELECT
                DATE_FORMAT(attendances.date, '%Y-%m')      AS ខែ,
                classrooms.name                              AS ថ្នាក់,
                students.name                                AS ឈ្មោះសិស្ស,
                SUM(attendances.status = 'present')          AS មក,
                SUM(attendances.status = 'absent')           AS អវត្តមាន,
                SUM(attendances.status = 'permission')       AS ច្បាប់,
                COUNT(*)                                     AS ថ្ងៃសរុប,
                ROUND(SUM(attendances.status = 'present') * 100 / COUNT(*)) AS ភាគរយមក
            FROM attendances
            JOIN students        ON students.id   = attendances.student_id
            LEFT JOIN classrooms ON classrooms.id = students.classroom_id
            GROUP BY DATE_FORMAT(attendances.date, '%Y-%m'), classrooms.name, students.id, students.name
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS attendance_monthly');
    }
};
