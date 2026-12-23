@extends('layouts.app')

@section('title', 'បន្ថែមសិស្ស')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">បន្ថែមសិស្ស</div>
    <div class="card-body">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf {{-- ការពារ Form ពីការវាយប្រហារ CSRF (ចាំបាច់គ្រប់ POST Form) --}}
            @include('students._form')
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
