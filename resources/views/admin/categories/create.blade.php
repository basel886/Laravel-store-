@extends('layouts.admin')

@section('title', 'إضافة صنف')

@section('content')
    <div class="py-3">
        <form action="{{ url('categories/store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">اسم الصنف</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="اسم الصنف" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <input type="submit" value="احفظ" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
