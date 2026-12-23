<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * ទិន្នន័យគំរូ
     * Run: php artisan migrate:fresh --seed
     *
     * គណនីសាកល្បង (សម្រាប់តែ Development)៖ Admin 1 នាក់ + គ្រូ Sophal Socheat កាន់ថ្នាក់ 10A, 10B (មើលខាងក្រោម)
     *
     * គណនីពិតរបស់សាលា៖ កុំកែនៅទីនេះ សូមរត់ php artisan school:accounts
     */
    public function run(): void
    {
        // 1. អ្នកគ្រប់គ្រង
        User::create(['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@example.com', 'role' => 'admin', 'password' => 'password']);

        // 2. គ្រូ (កាន់ថ្នាក់ 10A និង 10B)
        $teacher1 = User::create(['name' => 'Sophal Socheat', 'username' => 'socheat', 'email' => 'socheat@gmail.com', 'role' => 'teacher', 'password' => '12345678']);


        // 3. ថ្នាក់ + គ្រូបន្ទុកថ្នាក់
        $class10A = Classroom::create(['name' => '10A', 'teacher_id' => $teacher1->id]);
        $class10B = Classroom::create(['name' => '10B', 'teacher_id' => $teacher1->id]); // គ្រូម្នាក់កាន់ 2 ថ្នាក់


        // 4. សិស្ស 6 នាក់ក្នុងមួយថ្នាក់
        $names = [
            [$class10A, 'សុខ ដារា', 'male'], [$class10A, 'ចាន់ សុភា', 'female'], [$class10A, 'លី វណ្ណៈ', 'male'],
            [$class10A, 'ហេង ស្រីនីត', 'female'], [$class10A, 'កែវ មុន្នី', 'female'], [$class10A, 'ម៉ៅ សុខា', 'male'],

        ];

        foreach ($names as [$classroom, $name, $gender]) {
            Student::create([
                'classroom_id' => $classroom->id,
                'name' => $name,
                'gender' => $gender,
                'phone' => '0'.rand(10, 99).' '.rand(100, 999).' '.rand(100, 999),
            ]);
        }

        // 5. វត្តមាន 10 ថ្ងៃធ្វើការចុងក្រោយ (រំលងថ្ងៃសៅរ៍-អាទិត្យ)
        $day = today()->subDay();
        $count = 0;
        while ($count < 10) {
            if (! $day->isWeekend()) {
                foreach (Student::all() as $student) {
                    // ភាគច្រើនមក, ខ្លះអវត្តមាន ឬសុំច្បាប់
                    $status = fake()->randomElement(array_merge(array_fill(0, 8, 'present'), ['absent', 'permission']));
                    Attendance::create([
                        'student_id' => $student->id,
                        'date' => $day->toDateString(),
                        'status' => $status,
                        'note' => $status === 'permission' ? 'ឈឺ' : null,
                    ]);
                }
                $count++;
            }
            $day->subDay();
        }
    }
}
