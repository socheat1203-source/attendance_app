<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * បំបែកឈ្មោះសិស្សជា នាមត្រកូល (last_name) + នាមខ្លួន (first_name)
     * ឧ. "សុខ ដារា" → last_name = "សុខ", first_name = "ដារា"
     *
     * Column "name" (ឈ្មោះពេញ) នៅដដែល ហើយ Model បំពេញវាដោយស្វ័យប្រវត្តិ
     * ដូច្នេះទំព័រចាស់ៗ និង Views ក្នុង Database នៅតែដំណើរការ
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('last_name', 100)->nullable()->after('classroom_id');
            $table->string('first_name', 100)->nullable()->after('last_name');
        });

        foreach (DB::table('students')->get(['id', 'name']) as $student) {
            $parts = preg_split('/\s+/u', trim($student->name), 2);
            DB::table('students')->where('id', $student->id)->update([
                'last_name' => $parts[0],
                'first_name' => $parts[1] ?? '',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['last_name', 'first_name']);
        });
    }
};
