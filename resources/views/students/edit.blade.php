@extends('layouts.app')

@section('title', 'កែសិស្ស')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">កែសិស្ស៖ {{ $student->name }}</div>
    <div class="card-body">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT') {{-- HTML Form ស្គាល់តែ GET/POST ដូច្នេះប្រើ @method ដើម្បីប្រាប់ថាជា PUT --}}
            @include('students._form')
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
