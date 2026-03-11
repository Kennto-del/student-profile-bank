@extends('layout.app')

@section('content')

<div class="mb-4">
    <button type="button" onclick="history.back()" class="bg-gray-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition inline-block">
        ← Back
    </button>
</div>

<div class="max-w-7xl mx-auto">
    <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <strong>Please fix the following errors:</strong>
                <ul class="list-disc ml-5 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-row gap-6">
        <div class="w-1/4 bg-white p-4 shadow-md rounded-lg text-center">
            <img src="{{ asset('storage/' . $student->profile_photo) }}" class="w-48 h-48 mx-auto rounded-md object-cover border mb-4">
            <label class="block mb-2 text-sm font-medium">Change Photo</label>
            <div class="flex flex-col gap-2">
                <label class="inline-block bg-blue-600 text-white px-6 py-2 rounded font-semibold hover:bg-blue-700 transition cursor-pointer text-center">
                    📤 Choose Photo
                    <input type="file" name="profile_photo" class="hidden file-input-edit" accept="image/*">
                </label>
                <span class="text-sm text-gray-600 file-name-edit">No file chosen</span>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-bold">School Number</label>
                <input type="text" name="school_number" value="{{ $student->school_number }}" class="border w-full p-2 rounded">
            </div>
        </div>

        <div class="w-3/4 bg-white p-6 shadow-md rounded-lg">
            <h3 class="text-lg font-bold border-b pb-2 mb-4">Edit Personal Data</h3>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Last Name *</label>
                    <input type="text" name="last_name" value="{{ $student->last_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">First Name *</label>
                    <input type="text" name="first_name" value="{{ $student->first_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Middle Name</label>
                    <input type="text" name="middle_name" value="{{ $student->middle_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Birthdate *</label>
                    <input type="date" name="birthdate" value="{{ $student->birthdate }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Gender *</label>
                    <select name="gender" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                        <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ $student->gender == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Civil Status *</label>
                    <select name="civil_status" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                        <option value="Single" {{ $student->civil_status == 'Single' ? 'selected' : '' }}>Single</option>
                        <option value="Married" {{ $student->civil_status == 'Married' ? 'selected' : '' }}>Married</option>
                        <option value="Divorced" {{ $student->civil_status == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                        <option value="Widowed" {{ $student->civil_status == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Place of Birth *</label>
                    <input type="text" name="place_birth" value="{{ $student->place_birth }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nationality *</label>
                    <input type="text" name="nationality" value="{{ $student->nationality }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Religion *</label>
                    <input type="text" name="religion" value="{{ $student->religion }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Card Number</label>
                    <input type="text" name="card_number" value="{{ $student->card_number }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Current Address *</label>
                <textarea name="current_address" rows="3" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>{{ $student->current_address }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mobile Number *</label>
                    <input type="tel" name="mobile_number" value="{{ $student->mobile_number }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ $student->email }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
            </div>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4">Edit Parents Information</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Father's Name</label>
                    <input type="text" name="father_name" value="{{ $student->father_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Father's Occupation</label>
                    <input type="text" name="father_occupation" value="{{ $student->father_occupation }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mother's Name</label>
                    <input type="text" name="mother_name" value="{{ $student->mother_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mother's Occupation</label>
                    <input type="text" name="mother_occupation" value="{{ $student->mother_occupation }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Parents Address</label>
                <textarea name="parents_address" rows="3" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">{{ $student->parents_address }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Parents Telephone</label>
                    <input type="tel" name="parents_tel" value="{{ $student->parents_tel }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
            </div>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4">Guardian Information</h3>

            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Name</label>
                <input type="text" name="guardian_name" value="{{ $student->guardian_name }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Address</label>
                <textarea name="guardian_address" rows="3" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">{{ $student->guardian_address }}</textarea>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Telephone</label>
                <input type="tel" name="guardian_tel" value="{{ $student->guardian_tel }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <h3 class="text-lg font-bold border-b pb-2 mt-8 mb-4">Admission Information</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Basis of Admission *</label>
                    <input type="text" name="basis_of_admission" value="{{ $student->basis_of_admission }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Date of Admission *</label>
                    <input type="date" name="date_of_admission" value="{{ $student->date_of_admission }}" class="border w-full p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700 transition">Save Changes</button>
                <a href="{{ route('students.show', $student->id) }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500 transition">Cancel</a>
            </div>
        </div>
    </div>
    </form>
</div>

@endsection
