@extends('layouts.app')

@section('title', 'កែថ្នាក់')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">កែថ្នាក់៖ {{ $classroom->name }}</div>
    <div class="card-body">
        <form action="{{ route('classrooms.update', $classroom) }}" method="POST">
            @csrf
            @method('PUT')
            @include('classrooms._form')
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
