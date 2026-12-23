<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// គ្រប់គ្រងថ្នាក់ និងកំណត់គ្រូបន្ទុកថ្នាក់ (សម្រាប់តែ admin)
class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('teacher')->withCount('students')->orderBy('name')->get();

        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('classrooms.create', ['teachers' => $this->availableTeachers()]);
    }

    public function store(Request $request)
    {
        Classroom::create($this->validateClassroom($request));

        return redirect()->route('classrooms.index')->with('success', 'បានបង្កើតថ្នាក់ដោយជោគជ័យ!');
    }

    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', [
            'classroom' => $classroom,
            'teachers' => $this->availableTeachers($classroom),
        ]);
    }

    public function update(Request $request, Classroom $classroom)
    {
        $classroom->update($this->validateClassroom($request, $classroom));

        return redirect()->route('classrooms.index')->with('success', 'បានកែប្រែថ្នាក់ដោយជោគជ័យ!');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete(); // សិស្សនៅដដែល តែគ្មានថ្នាក់ (nullOnDelete)

        return redirect()->route('classrooms.index')->with('success', 'បានលុបថ្នាក់ដោយជោគជ័យ!');
    }

    // គ្រូដែលកាន់ថ្នាក់មិនទាន់គ្រប់ 2 (+ គ្រូបច្ចុប្បន្នរបស់ថ្នាក់នេះ ពេលកែ)
    private function availableTeachers(?Classroom $classroom = null)
    {
        return User::where('role', 'teacher')
            ->withCount('classrooms')
            ->orderBy('name')
            ->get()
            ->filter(fn ($t) => $t->classrooms_count < User::MAX_CLASSROOMS || $t->id === $classroom?->teacher_id)
            ->values();
    }

    private function validateClassroom(Request $request, ?Classroom $classroom = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('classrooms', 'name')->ignore($classroom?->id)],
            'teacher_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'teacher'), // ត្រូវតែជាគ្រូ
                // គ្រូម្នាក់កាន់បានច្រើនបំផុត 2 ថ្នាក់
                function ($attribute, $value, $fail) use ($classroom) {
                    $count = Classroom::where('teacher_id', $value)
                        ->when($classroom, fn ($q) => $q->where('id', '!=', $classroom->id))
                        ->count();
                    if ($count >= User::MAX_CLASSROOMS) {
                        $fail('គ្រូនេះកាន់ថ្នាក់គ្រប់ '.User::MAX_CLASSROOMS.' ហើយ។');
                    }
                },
            ],
        ]);
    }
}
