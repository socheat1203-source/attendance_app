<?php

namespace App\Console\Commands;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * កំណត់គណនីពិតរបស់សាលា៖ Admin 1 នាក់ + គ្រូបន្ទុកថ្នាក់ 1 នាក់
 *
 * Run: php artisan school:accounts
 *
 * - សួរឈ្មោះ អ៊ីមែល និងពាក្យសម្ងាត់ (ពាក្យសម្ងាត់មិនបង្ហាញលើអេក្រង់ទេ)
 * - ភ្ជាប់គ្រូទៅថ្នាក់ 1 ឬ 2
 * - លុបគណនីផ្សេងទៀតទាំងអស់ (ឧ. គណនីសាកល្បង) ប្រសិនបើអ្នកយល់ព្រម
 * - សិស្ស និងវត្តមាន នៅដដែល មិនលុបទេ
 */
class SetupSchoolAccounts extends Command
{
    protected $signature = 'school:accounts';

    protected $description = 'កំណត់គណនី Admin សាលា 1 នាក់ និងគ្រូបន្ទុកថ្នាក់ 1 នាក់';

    public function handle(): int
    {
        $this->info('=== 1. គណនី Admin ខាងសាលា ===');
        $admin = $this->askAccount('admin');

        $this->newLine();
        $this->info('=== 2. គណនីគ្រូបន្ទុកថ្នាក់ ===');
        $teacher = $this->askAccount('teacher', $admin['email'], $admin['username']);

        // ជ្រើសថ្នាក់ឱ្យគ្រូ (ច្រើនបំផុត 2) ឧ. 10A,10B
        $default = Classroom::orderBy('name')->limit(User::MAX_CLASSROOMS)->pluck('name')->join(',') ?: '10A';
        while (true) {
            $className = collect(explode(',', (string) $this->ask('គ្រូនេះកាន់ថ្នាក់អ្វីខ្លះ? (ច្រើនបំផុត '.User::MAX_CLASSROOMS.' បំបែកដោយក្បៀស)', $default)))
                ->map(fn ($n) => trim($n))->filter()->unique()->values()->all();
            if (count($className) >= 1 && count($className) <= User::MAX_CLASSROOMS) {
                break;
            }
            $this->error('សូមវាយពី 1 ដល់ '.User::MAX_CLASSROOMS.' ថ្នាក់។');
        }

        $others = User::whereNotIn('email', [$admin['email'], $teacher['email']])->get(['name', 'email']);

        $this->newLine();
        $this->table(['តួនាទី', 'ឈ្មោះ', 'អ៊ីមែល'], [
            ['Admin', $admin['name'], $admin['email']],
            ['គ្រូ (ថ្នាក់ '.implode(', ', $className).')', $teacher['name'], $teacher['email']],
        ]);

        $deleteOthers = false;
        if ($others->isNotEmpty()) {
            $this->warn('គណនីផ្សេងទៀតដែលមាននៅក្នុងប្រព័ន្ធ៖');
            $others->each(fn ($u) => $this->line("  - {$u->name} ({$u->email})"));
            $deleteOthers = $this->confirm('លុបគណនីទាំងនេះ ដើម្បីឱ្យនៅសល់តែ 2 គណនីខាងលើ?', true);
        }

        if (! $this->confirm('រក្សាទុក?', true)) {
            $this->line('បានបោះបង់។ មិនមានអ្វីប្ដូរទេ។');

            return self::FAILURE;
        }

        DB::transaction(function () use ($admin, $teacher, $className, $deleteOthers) {
            if ($deleteOthers) {
                // លុបគណនីផ្សេងមុន ដើម្បីកុំឱ្យ username/email ជាន់គ្នា (ថ្នាក់របស់គេនឹងក្លាយជា "គ្មានគ្រូ")
                User::whereNotIn('email', [$admin['email'], $teacher['email']])->delete();
            }

            User::updateOrCreate(
                ['email' => $admin['email']],
                ['name' => $admin['name'], 'username' => $admin['username'], 'role' => 'admin', 'password' => $admin['password']]
            );

            $teacherUser = User::updateOrCreate(
                ['email' => $teacher['email']],
                ['name' => $teacher['name'], 'username' => $teacher['username'], 'role' => 'teacher', 'password' => $teacher['password']]
            );

            // ភ្ជាប់គ្រូទៅថ្នាក់ដែលបានជ្រើស (ច្រើនបំផុត 2) ហើយដោះចេញពីថ្នាក់ផ្សេង
            $classIds = collect($className)
                ->map(fn ($name) => Classroom::firstOrCreate(['name' => $name])->id);
            Classroom::where('teacher_id', $teacherUser->id)
                ->whereNotIn('id', $classIds)
                ->update(['teacher_id' => null]);
            Classroom::whereIn('id', $classIds)->update(['teacher_id' => $teacherUser->id]);

        });

        $this->newLine();
        $this->info('✔ រួចរាល់! ឥឡូវអាច Login ដោយគណនីថ្មីបានហើយ។');

        return self::SUCCESS;
    }

    /**
     * សួរ ឈ្មោះ / អ៊ីមែល / ពាក្យសម្ងាត់ ហើយពិនិត្យរហូតដល់ត្រឹមត្រូវ
     */
    private function askAccount(string $role, ?string $takenEmail = null, ?string $takenUsername = null): array
    {
        $current = User::where('role', $role)->orderBy('id')->first();

        $name = $this->askValid('ឈ្មោះ', ['required', 'string', 'max:255'], $current?->name);

        $userRules = ['required', 'alpha_dash', 'max:50'];
        if ($takenUsername) {
            $userRules[] = 'not_in:'.$takenUsername; // Admin និងគ្រូ ត្រូវប្រើ User name ខុសគ្នា
        }
        $username = strtolower($this->askValid('User name (សម្រាប់ Login)', $userRules, $current?->username));

        $rules = ['required', 'email', 'max:255'];
        if ($takenEmail) {
            $rules[] = 'not_in:'.$takenEmail; // Admin និងគ្រូ ត្រូវប្រើអ៊ីមែលខុសគ្នា
        }
        $email = strtolower($this->askValid('អ៊ីមែល', $rules, $current?->email));

        while (true) {
            $password = (string) $this->secret('ពាក្យសម្ងាត់ (យ៉ាងតិច 8 តួ មិនបង្ហាញពេលវាយ)');
            if (mb_strlen($password) < 8) {
                $this->error('ពាក្យសម្ងាត់ត្រូវមានយ៉ាងតិច 8 តួ។');

                continue;
            }
            if ($password !== (string) $this->secret('វាយពាក្យសម្ងាត់ម្ដងទៀត')) {
                $this->error('ពាក្យសម្ងាត់ទាំងពីរមិនដូចគ្នាទេ។ សូមវាយម្ដងទៀត។');

                continue;
            }
            break;
        }

        return compact('name', 'username', 'email', 'password');
    }

    private function askValid(string $label, array $rules, ?string $default = null): string
    {
        while (true) {
            $value = trim((string) $this->ask($label, $default));
            $validator = Validator::make(['value' => $value], ['value' => $rules]);
            if ($validator->passes()) {
                return $value;
            }
            $this->error($label.' មិនត្រឹមត្រូវ៖ '.$validator->errors()->first('value'));
        }
    }
}
