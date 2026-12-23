@extends('layouts.app')

@section('title', 'បង្កើតថ្នាក់')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 560px">
    <div class="card-header fw-semibold">បង្កើតថ្នាក់</div>
    <div class="card-body">
        <form action="{{ route('classrooms.store') }}" method="POST">
            @csrf
            @include('classrooms._form', ['classroom' => null])
            <button class="btn btn-success">រក្សាទុក</button>
            <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
        </form>
    </div>
</div>
@endsection
