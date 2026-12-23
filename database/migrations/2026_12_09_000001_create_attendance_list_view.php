<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * បង្កើត VIEW ឈ្មោះ "attendance_list"
     *
     * VIEW = "តារាងនិម្មិត" ដែលមិនរក្សាទុកទិន្នន័យផ្ទាល់ខ្លួនទេ
     * វាគ្រាន់តែភ្ជាប់តារាង attendances + students + classrooms + users
     * ឱ្យមើលឃើញក្នុងតារាងតែមួយ (ក្នុង phpMyAdmin → attendance_list → Browse)
     *
     * ពេលគ្រូរក្សាទុកវត្តមានថ្មី VIEW នេះនឹងបង្ហាញទិន្នន័យថ្មីភ្លាមៗ
     */
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW attendance_list AS
            SELECT
                attendances.id          AS id,
                attendances.date        AS ថ្ងៃ,
                classrooms.name         AS ថ្នាក់,
                users.name              AS គ្រូបន្ទុកថ្នាក់,
                students.name           AS ឈ្មោះសិស្ស,
                CASE students.gender WHEN 'male' THEN 'ប្រុស' ELSE 'ស្រី' END AS ភេទ,
                CASE attendances.status
                    WHEN 'present'    THEN 'មក'
                    WHEN 'absent'     THEN 'អវត្តមាន'
                    WHEN 'permission' THEN 'ច្បាប់'
                    ELSE attendances.status
                END                     AS ស្ថានភាព,
                attendances.note        AS កំណត់សម្គាល់,
                attendances.updated_at  AS រក្សាទុកនៅ
            FROM attendances
            JOIN students        ON students.id   = attendances.student_id
            LEFT JOIN classrooms ON classrooms.id = students.classroom_id
            LEFT JOIN users      ON users.id      = classrooms.teacher_id
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS attendance_list');
    }
};
