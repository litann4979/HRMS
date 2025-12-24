@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Generate Payroll</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('payroll.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="month">Select Month:</label>
            <input type="month" name="month" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Generate</button>
    </form>
</div>
@endsection
