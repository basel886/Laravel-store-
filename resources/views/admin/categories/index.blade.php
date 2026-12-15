@extends('layouts.admin')

@section('title', 'الأصناف')

@section('content')
    <div class="py-5">
        <a class="btn btn-secondary" href="{{ url('categories/create') }}">أضف صنف جديد</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">اسم الصنف</th>
                    <th scope="col">الأحداث</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $category->name }}</td>
                        <td>
                            <a href="{{ url('categories/delete/' . $category->id) }}" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الصنف؟')">حذف</a>
                            <a href="{{ url('categories/edit/' . $category->id) }}" class="btn btn-info">تعديل</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">لا توجد أصناف.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
