@extends('layouts.app')

@section('title', 'កែគណនីគ្រូ')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">កែគណនីគ្រូ៖ {{ $teacher->name }}</div>
    <div class="card-body">
        <form action="{{ route('teachers.update', $teacher) }}" method="POST">
            @csrf
            @method('PUT')
            @include('teachers._form')
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
