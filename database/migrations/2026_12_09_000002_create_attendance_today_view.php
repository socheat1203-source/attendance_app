<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * បង្កើត VIEW ឈ្មោះ "attendance_today"
     *
     * បង្ហាញតែវត្តមាន "ថ្ងៃនេះ" ប៉ុណ្ណោះ (CURDATE() = ថ្ងៃបច្ចុប្បន្ន)
     * យកទិន្នន័យពី VIEW attendance_list ហើយចម្រោះតាមថ្ងៃ
     * ថ្ងៃស្អែក វានឹងបង្ហាញថ្ងៃស្អែកដោយស្វ័យប្រវត្តិ
     */
    public function up(): void
    {
        DB::statement('
            CREATE OR REPLACE VIEW attendance_today AS
            SELECT *
            FROM attendance_list
            WHERE ថ្ងៃ = CURDATE()
        ');
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS attendance_today');
    }
};
