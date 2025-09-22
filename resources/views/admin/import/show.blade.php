@extends('layouts.adminlayout')

@section('content')
    <h2 class="mb-4">Import Products</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 shadow">
        <form action="{{ route('admin.import.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label">Choose CSV/Excel File</label>
                <input type="file" name="file" class="form-control" required>
                @error('file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <a href="{{ route('admin.products.sample') }}" class="">Download Sample CSV File</a>
            </div>

            <button type="submit" class="btn btn-primary">Import</button>
        </form>
    </div>
@endsection
