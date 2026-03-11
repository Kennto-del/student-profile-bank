@extends('layout.app')

@section('content')

<div class="flex flex-row gap-6">
    <!-- Left Sidebar: Profile Card + Student Directory -->
    <div class="w-1/4 flex flex-col gap-6">
        <!-- Profile Card -->
        <div class="bg-white p-6 shadow-md rounded-lg text-center">
            @if($student->profile_photo)
                <img src="{{ asset('storage/' . $student->profile_photo) }}" class="w-48 h-48 mx-auto rounded-md object-cover border-2 border-blue-500">
            @else
                <div class="w-48 h-48 mx-auto bg-gray-200 flex items-center justify-center rounded-md border italic text-gray-400">No Photo</div>
            @endif

            <h2 class="mt-4 font-bold text-xl text-gray-700">{{ $student->school_number }}</h2>
            <p class="text-sm text-gray-600 mt-2 bg-blue-100 text-blue-900 px-3 py-2 rounded-lg font-semibold inline-block w-full">
                {{ $student->last_name }}, {{ $student->first_name }}@if($student->middle_name) {{ substr($student->middle_name, 0, 1) }}.@endif
            </p>

            <div class="mt-6 flex flex-col gap-2">
                <button onclick="showSection('personal')" id="btn-personal" class="bg-blue-600 text-white p-2 rounded shadow text-sm">Personal Data</button>
                <button onclick="showSection('education')" id="btn-education" class="bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 text-sm">Education</button>
                <button onclick="showSection('documents')" id="btn-documents" class="bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 text-sm">Documents</button>
            </div>
        </div>

        <!-- Student Directory -->
        <div class="bg-white p-4 shadow-md rounded-lg">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Student Directory</h3>
            <input type="text" id="studentSearch" placeholder="Search by name or ID..." class="w-full border p-2 rounded mb-4 text-sm focus:ring-2 focus:ring-blue-400 outline-none">
            <div class="h-80 overflow-y-auto">
                @forelse($students as $s)
                    <div class="student-item block p-3 mb-2 rounded transition {{ $s->id === $student->id ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800' }}" data-name="{{ strtolower($s->last_name . ' ' . $s->first_name) }}" data-id="{{ strtolower($s->school_number) }}">
                        <a href="{{ route('students.show', $s->id) }}" class="font-semibold text-sm hover:underline">{{ $s->last_name }}, {{ $s->first_name }}@if($s->middle_name) {{ substr($s->middle_name, 0, 1) }}.@endif</a>
                        <div class="text-xs {{ $s->id === $student->id ? 'text-blue-100' : 'text-gray-500' }}">{{ $s->school_number }}</div>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm italic">No students found</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Content Area -->
    <div class="w-3/4">
        <!-- Content Area -->
        <div class="bg-white p-6 shadow-md rounded-lg">

        <div class="flex justify-between items-center mb-6 gap-2 border-b pb-4">
            <div>
                <button type="button" onclick="history.back()" class="bg-gray-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-gray-700 transition inline-block">
                    ← Back
                </button>
            </div>
            <h3 class="text-lg font-bold text-blue-800">Student Information</h3>
            <div class="flex gap-2">
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-blue-700 transition">
                Print
            </button>
            <a href="{{ route('students.downloadPDF', $student->id) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-green-700 transition">
                Export PDF
            </a>
            <a href="{{ route('students.edit', $student->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-yellow-600 transition">
                Edit Profile
            </a>

                <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-red-700 transition">
                        Delete Student
                    </button>
                </form>
            </div>
        </div>

        <div id="personal-section">
            <h3 class="text-lg font-bold border-b pb-2 text-blue-800 mb-4">Student Personal Data</h3>
            <table class="w-full mt-4 border-separate border-spacing-y-2">
                <tr><td class="font-semibold w-1/3 text-gray-600">Full Name:</td><td>{{ $student->last_name }}, {{ $student->first_name }}@if($student->middle_name) {{ $student->middle_name }}@endif</td></tr>
                <tr><td class="font-semibold text-gray-600">School Number:</td><td>{{ $student->school_number }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Birthdate:</td><td>{{ $student->birthdate }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Place of Birth:</td><td>{{ $student->place_birth }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Gender:</td><td>{{ $student->gender }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Civil Status:</td><td>{{ $student->civil_status }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Nationality:</td><td>{{ $student->nationality }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Religion:</td><td>{{ $student->religion }}</td></tr>
                @if($student->card_number)<tr><td class="font-semibold text-gray-600">Card Number:</td><td>{{ $student->card_number }}</td></tr>@endif
                <tr><td class="font-semibold text-gray-600">Current Address:</td><td>{{ $student->current_address }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Mobile Number:</td><td>{{ $student->mobile_number }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Email:</td><td>{{ $student->email }}</td></tr>
            </table>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4 text-blue-800">Parents Information</h3>
            <table class="w-full mt-4 border-separate border-spacing-y-2">
                <tr><td class="font-semibold w-1/3 text-gray-600">Father Name:</td><td>{{ $student->father_name ?? 'N/A' }}</td></tr>
                @if($student->father_occupation)<tr><td class="font-semibold text-gray-600">Father Occupation:</td><td>{{ $student->father_occupation }}</td></tr>@endif
                <tr><td class="font-semibold text-gray-600">Mother Name:</td><td>{{ $student->mother_name ?? 'N/A' }}</td></tr>
                @if($student->mother_occupation)<tr><td class="font-semibold text-gray-600">Mother Occupation:</td><td>{{ $student->mother_occupation }}</td></tr>@endif
                @if($student->parents_address)<tr><td class="font-semibold text-gray-600">Parents Address:</td><td>{{ $student->parents_address }}</td></tr>@endif
                @if($student->parents_tel)<tr><td class="font-semibold text-gray-600">Parents Telephone:</td><td>{{ $student->parents_tel }}</td></tr>@endif
            </table>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4 text-blue-800">Guardian Information</h3>
            <table class="w-full mt-4 border-separate border-spacing-y-2">
                <tr><td class="font-semibold w-1/3 text-gray-600">Guardian Name:</td><td>{{ $student->guardian_name ?? 'N/A' }}</td></tr>
                @if($student->guardian_address)<tr><td class="font-semibold text-gray-600">Guardian Address:</td><td>{{ $student->guardian_address }}</td></tr>@endif
                @if($student->guardian_tel)<tr><td class="font-semibold text-gray-600">Guardian Telephone:</td><td>{{ $student->guardian_tel }}</td></tr>@endif
            </table>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4 text-blue-800">Admission Information</h3>
            <table class="w-full mt-4 border-separate border-spacing-y-2">
                <tr><td class="font-semibold w-1/3 text-gray-600">Basis of Admission:</td><td>{{ $student->basis_of_admission }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Date of Admission:</td><td>{{ $student->date_of_admission }}</td></tr>
                <tr><td class="font-semibold text-gray-600">Encoded By:</td><td class="italic text-gray-500">{{ $student->encoded_by }}</td></tr>
                @if($student->last_updated_by)<tr><td class="font-semibold text-gray-600">Last Updated By:</td><td class="italic text-gray-500">{{ $student->last_updated_by }}</td></tr>@endif
            </table>
        </div>

        <div id="education-section" class="hidden">
            <h3 class="text-lg font-bold border-b pb-2 mb-4 text-blue-800">Education Attainment</h3>
            <div class="bg-gray-50 p-6 rounded-lg">
                <p class="text-gray-600 mb-4">Education information will be displayed here.</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Current Year Level / Course</label>
                        <p class="text-gray-600">Information to be added</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">School Attended</label>
                        <p class="text-gray-600">Information to be added</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="documents-section" class="hidden">
            <div class="flex justify-between items-center border-b pb-2 mb-4">
                <h3 class="text-lg font-bold text-green-800">Student Documents</h3>
                <button onclick="document.getElementById('upload-form').classList.toggle('hidden')" class="bg-green-600 text-white text-xs px-3 py-1 rounded shadow">
                    + Add Document
                </button>
            </div>

            @if($student->documents && count($student->documents) > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($student->documents as $doc)
                        <div class="bg-gray-100 p-3 rounded-lg shadow hover:shadow-lg transition">
                            <img src="{{ asset('storage/' . $doc->file_path) }}" alt="{{ $doc->document_name }}" class="w-full h-40 object-cover rounded mb-2">
                            <p class="text-sm font-semibold text-gray-700">{{ $doc->document_name }}</p>
                            <p class="text-xs text-gray-500">{{ $doc->created_at->format('M d, Y') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg text-center">
                    <p class="text-gray-400 italic">No documents uploaded yet</p>
                </div>
            @endif

            <div id="upload-form" class="hidden mt-6 bg-blue-50 p-6 rounded-lg border-2 border-blue-200">
                <h4 class="font-bold text-blue-800 mb-4">Upload New Document</h4>
                <form action="{{ route('students.storeDocument', $student->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Document Name</label>
                        <input type="text" name="document_name" placeholder="e.g., Birth Certificate, Report Card" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Document Image</label>
                        <div class="flex gap-3 items-center">
                            <label class="inline-block bg-blue-600 text-white px-4 py-2 rounded font-semibold hover:bg-blue-700 transition cursor-pointer text-sm">
                                📤 Choose Document
                                <input type="file" name="document_file" accept="image/*" class="hidden file-input-show" required>
                            </label>
                            <span class="text-sm text-gray-600 file-name-show">No file chosen</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded font-semibold hover:bg-green-700 transition">
                            Upload Document
                        </button>
                        <button type="button" onclick="document.getElementById('upload-form').classList.add('hidden')" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
    function showSection(section) {
        const p = document.getElementById('personal-section');
        const e = document.getElementById('education-section');
        const d = document.getElementById('documents-section');
        const btnP = document.getElementById('btn-personal');
        const btnE = document.getElementById('btn-education');
        const btnD = document.getElementById('btn-documents');

        // Hide all sections
        p.classList.add('hidden');
        e.classList.add('hidden');
        d.classList.add('hidden');

        // Reset all button styles
        btnP.className = "bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 text-sm";
        btnE.className = "bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 text-sm";
        btnD.className = "bg-gray-200 text-gray-700 p-2 rounded hover:bg-gray-300 text-sm";

        // Show selected section
        if (section === 'personal') {
            p.classList.remove('hidden');
            btnP.className = "bg-blue-600 text-white p-2 rounded shadow text-sm";
        } else if (section === 'education') {
            e.classList.remove('hidden');
            btnE.className = "bg-blue-600 text-white p-2 rounded shadow text-sm";
        } else if (section === 'documents') {
            d.classList.remove('hidden');
            btnD.className = "bg-blue-600 text-white p-2 rounded shadow text-sm";
        }
    }

    // Student Directory Search
    document.getElementById('studentSearch').addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const studentItems = document.querySelectorAll('.student-item');

        studentItems.forEach(item => {
            const name = item.getAttribute('data-name');
            const id = item.getAttribute('data-id');

            if (name.includes(searchTerm) || id.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

<style media="print">
    /* Hide sidebar and buttons when printing */
    .flex.flex-row.gap-6 > .w-1/4 {
        display: none;
    }

    .w-3/4 {
        width: 100% !important;
    }

    /* Hide action buttons */
    .flex.justify-between.items-center.mb-6 {
        display: none;
    }

    /* Hide navigation buttons */
    .flex.flex-col.gap-2 {
        display: none;
    }

    /* Hide search input */
    #studentSearch {
        display: none;
    }

    /* Optimize for print */
    body {
        background: white;
    }

    .bg-white.p-6.shadow-md {
        border: none;
        box-shadow: none;
        page-break-inside: avoid;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 8px;
        border-bottom: 1px solid #ddd;
    }

    h3 {
        page-break-after: avoid;
    }
</style>

@endsection
