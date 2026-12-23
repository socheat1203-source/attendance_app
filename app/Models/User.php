<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Password ត្រូវបាន hash ស្វ័យប្រវត្តិ
        ];
    }

    // គ្រូម្នាក់ កាន់បានច្រើនបំផុត 2 ថ្នាក់
    public const MAX_CLASSROOMS = 2;

    // គ្រូម្នាក់ កាន់ច្រើនថ្នាក់ (classrooms.teacher_id = users.id)
    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'teacher_id')->orderBy('name');
    }

    // ថ្នាក់ដែលអ្នកប្រើនេះមានសិទ្ធិ៖ admin = គ្រប់ថ្នាក់, គ្រូ = តែថ្នាក់ខ្លួន
    public function allowedClassrooms(): Collection
    {
        return $this->isAdmin()
            ? Classroom::orderBy('name')->get()
            : $this->classrooms;
    }

    // ពិនិត្យថាជា admin ឬទេ៖ auth()->user()->isAdmin()
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
