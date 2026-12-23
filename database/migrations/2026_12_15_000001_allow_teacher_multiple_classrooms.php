<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ពីមុន៖ គ្រូម្នាក់កាន់បានតែ 1 ថ្នាក់ (teacher_id ជា unique)
     * ឥឡូវ៖ គ្រូម្នាក់កាន់បានច្រើនថ្នាក់ (ចំនួនកំណត់ក្នុង User::MAX_CLASSROOMS = 2)
     *
     * ត្រូវបង្កើត index ធម្មតាមុន ព្រោះ Foreign key ត្រូវការ index ជានិច្ច
     * បន្ទាប់មកទើបលុប unique ចេញ
     */
    public function up(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->index('teacher_id');
            $table->dropUnique(['teacher_id']);
        });
    }

    public function down(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->unique('teacher_id');
            $table->dropIndex(['teacher_id']);
        });
    }
};
