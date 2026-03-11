@extends('layout.app')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Student Directory</h1>
        <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition">
            + Enroll New Student
        </a>
    </div>

    <form action="{{ route('students.index') }}" method="GET" class="mb-6 flex gap-2">
        <input type="text" name="search" placeholder="Search by name or School ID..."
               value="{{ request('search') }}"
               class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900">Search</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm uppercase">
                    <th class="p-4 border-b">ID Number</th>
                    <th class="p-4 border-b">Full Name</th>
                    <th class="p-4 border-b">Gender</th>
                    <th class="p-4 border-b text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr class="hover:bg-blue-50 transition border-b">
                    <td class="p-4 font-mono font-bold text-blue-700">{{ $student->school_number }}</td>
                    <td class="p-4">
                        <a href="{{ route('students.show', $student->id) }}" class="font-semibold text-gray-800 hover:text-blue-600">
                            {{ $student->last_name }}, {{ $student->first_name }}@if($student->middle_name) {{ substr($student->middle_name, 0, 1) }}.@endif
                        </a>
                    </td>
                    <td class="p-4 text-gray-600">{{ $student->gender }}</td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-4">
                            <a href="{{ route('students.edit', $student->id) }}" class="text-yellow-600 hover:scale-110 transition">Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Delete this student?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:scale-110 transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-gray-400 italic">No records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
