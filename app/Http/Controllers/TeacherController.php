<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// គ្រប់គ្រងគណនីគ្រូ (សម្រាប់តែ admin)
// គ្រូ = User ដែល role = 'teacher'
class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')->with('classrooms')->orderBy('name')->get();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $data['role'] = 'teacher';
        User::create($data); // password ត្រូវបាន hash ស្វ័យប្រវត្តិ

        return redirect()->route('teachers.index')->with('success', 'បានបង្កើតគណនីគ្រូដោយជោគជ័យ!');
    }

    public function edit(User $teacher)
    {
        abort_unless($teacher->role === 'teacher', 404);

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        abort_unless($teacher->role === 'teacher', 404);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($teacher->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacher->id)],
            'password' => 'nullable|string|min:8', // ទុកទទេ = មិនប្ដូរពាក្យសម្ងាត់
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'បានកែប្រែគណនីគ្រូដោយជោគជ័យ!');
    }

    public function destroy(User $teacher)
    {
        abort_unless($teacher->role === 'teacher', 404);

        $teacher->delete(); // ថ្នាក់របស់គាត់នៅដដែល តែគ្មានគ្រូ (nullOnDelete)

        return redirect()->route('teachers.index')->with('success', 'បានលុបគណនីគ្រូដោយជោគជ័យ!');
    }
}
