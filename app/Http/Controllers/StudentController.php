<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// គ្រប់គ្រងសិស្ស (បន្ថែម / កែ / លុប)
//  - admin → គ្រប់ថ្នាក់
//  - គ្រូ  → តែសិស្សក្នុងថ្នាក់ដែលខ្លួនកាន់ប៉ុណ្ណោះ
class StudentController extends Controller
{
    // 1. បង្ហាញបញ្ជីសិស្ស (អាចចម្រោះតាមថ្នាក់៖ ?classroom_id=1)
    public function index(Request $request)
    {
        $classrooms = $request->user()->allowedClassrooms();

        $students = Student::with('classroom')
            // គ្រូ៖ ឃើញតែសិស្សក្នុងថ្នាក់ខ្លួន
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->whereIn('classroom_id', $classrooms->pluck('id')))
            ->when($request->classroom_id, fn ($q, $id) => $q->where('classroom_id', $id))
            // ស្វែងរក៖ ?q=ដារា (រកក្នុង នាមខ្លួន នាមត្រកូល ឈ្មោះពេញ ឬទូរស័ព្ទ)
            ->when(trim((string) $request->q), fn ($q, $term) => $q->where(function ($w) use ($term) {
                $w->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            }))
            ->orderBy('classroom_id')
            ->orderBy('name')
            ->get();

        return view('students.index', compact('students', 'classrooms'));
    }

    // 2. បង្ហាញ Form បន្ថែមសិស្ស
    public function create(Request $request)
    {
        $classrooms = $request->user()->allowedClassrooms();

        return view('students.create', compact('classrooms'));
    }

    // 3. រក្សាទុកសិស្សថ្មីចូល Database
    public function store(Request $request)
    {
        Student::create($this->validateStudent($request));

        return redirect()
            ->route('students.index', ['classroom_id' => $request->classroom_id])
            ->with('success', 'បានបន្ថែមសិស្សដោយជោគជ័យ!');
    }

    // 4. បង្ហាញ Form កែសិស្ស
    public function edit(Request $request, Student $student)
    {
        $this->authorizeStudent($request, $student);
        $classrooms = $request->user()->allowedClassrooms();

        return view('students.edit', compact('student', 'classrooms'));
    }

    // 5. រក្សាទុកការកែប្រែ
    public function update(Request $request, Student $student)
    {
        $this->authorizeStudent($request, $student);
        $student->update($this->validateStudent($request));

        return redirect()
            ->route('students.index', ['classroom_id' => $student->classroom_id])
            ->with('success', 'បានកែប្រែសិស្សដោយជោគជ័យ!');
    }

    // 6. លុបសិស្ស (វត្តមានរបស់សិស្សនោះក៏ត្រូវលុបដែរ ដោយ cascade)
    public function destroy(Request $request, Student $student)
    {
        $this->authorizeStudent($request, $student);
        $student->delete();

        return back()->with('success', 'បានលុបសិស្ស '.$student->name.' ដោយជោគជ័យ!');
    }

    // សុវត្ថិភាព៖ គ្រូមិនអាចកែ ឬលុបសិស្សថ្នាក់ផ្សេងបានទេ (ទោះបីវាយ URL ផ្ទាល់ក៏ដោយ)
    private function authorizeStudent(Request $request, Student $student): void
    {
        if ($request->user()->isAdmin()) {
            return;
        }

        $myClassIds = $request->user()->classrooms->pluck('id');
        abort_unless($myClassIds->contains($student->classroom_id), 403, 'សិស្សនេះមិនមែនជាសិស្សក្នុងថ្នាក់របស់អ្នកទេ។');
    }

    // Validation ប្រើរួមគ្នាសម្រាប់ store និង update
    private function validateStudent(Request $request): array
    {
        // ថ្នាក់ដែលអាចជ្រើសបាន៖ គ្រូ = តែថ្នាក់ខ្លួន, admin = គ្រប់ថ្នាក់
        $allowedIds = $request->user()->allowedClassrooms()->pluck('id')->all();

        return $request->validate([
            'classroom_id' => ['required', Rule::in($allowedIds)],
            'last_name' => 'required|string|max:100',  // នាមត្រកូល ឧ. សុខ
            'first_name' => 'required|string|max:100', // នាមខ្លួន ឧ. ដារា
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
        ]);
    }
}
