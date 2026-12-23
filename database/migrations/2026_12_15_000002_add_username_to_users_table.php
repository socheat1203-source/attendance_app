<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * បន្ថែម "username" (ឈ្មោះអ្នកប្រើ) សម្រាប់ Login
     * Login ត្រូវការ៖ username + email + password ត្រូវគ្នាទាំង 3
     *
     * គណនីដែលមានស្រាប់៖ admin → "admin", គ្រូ → ផ្នែកមុខ @ នៃអ៊ីមែល (ឧ. socheat@gmail.com → socheat)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('name');
        });

        $used = [];
        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $base = $user->role === 'admin' ? 'admin' : strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', strstr($user->email, '@', true)) ?: 'user');
            $username = $base;
            for ($i = 2; in_array($username, $used, true); $i++) {
                $username = $base.$i;
            }
            $used[] = $username;
            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
