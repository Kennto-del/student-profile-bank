@extends('layout.app')

@section('content')
<div class="mb-4">
    <button type="button" onclick="history.back()" class="bg-gray-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition inline-block">
        ← Back
    </button>
</div>

<div class="max-w-4xl mx-auto bg-white shadow-xl rounded-lg overflow-hidden border-t-4 border-blue-600">
    <div class="p-6 bg-gray-50 border-b">
        <h2 class="text-xl font-bold text-gray-800 uppercase">Enroll New Student</h2>
        <p class="text-sm text-gray-500">Please fill out all required information for the registrar records.</p>
    </div>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
        @csrf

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

        <!-- School Info -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">School Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">School Number *</label>
                    <input type="text" name="school_number" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('school_number') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Profile Photo</label>
                    <div class="flex gap-3 items-center">
                        <label class="inline-block bg-blue-600 text-white px-4 py-2 rounded font-semibold hover:bg-blue-700 transition cursor-pointer text-sm">
                            📤 Choose Photo
                            <input type="file" name="profile_photo" class="hidden file-input-create" accept="image/jpeg,image/png,image/jpg">
                        </label>
                        <span class="text-sm text-gray-600 file-name-create">No file chosen</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Data -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Last Name *</label>
                    <input type="text" name="last_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('last_name') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">First Name *</label>
                    <input type="text" name="first_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('first_name') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Middle Name</label>
                    <input type="text" name="middle_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('middle_name') }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Birthdate *</label>
                    <input type="date" name="birthdate" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('birthdate') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Gender *</label>
                    <select name="gender" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                        <option value="">Select Gender</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Civil Status *</label>
                    <select name="civil_status" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>
                        <option value="">Select Status</option>
                        <option value="Single" {{ old('civil_status') == 'Single' ? 'selected' : '' }}>Single</option>
                        <option value="Married" {{ old('civil_status') == 'Married' ? 'selected' : '' }}>Married</option>
                        <option value="Divorced" {{ old('civil_status') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                        <option value="Widowed" {{ old('civil_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Place of Birth *</label>
                    <input type="text" name="place_birth" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('place_birth') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nationality *</label>
                    <input type="text" name="nationality" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('nationality') }}" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Religion *</label>
                    <input type="text" name="religion" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('religion') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Card Number</label>
                    <input type="text" name="card_number" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('card_number') }}">
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Current Address *</label>
                <textarea name="current_address" rows="3" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" required>{{ old('current_address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mobile Number *</label>
                    <input type="tel" name="mobile_number" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('mobile_number') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('email') }}" required>
                </div>
            </div>
        </div>

        <!-- Parents Information -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Parents Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Father's Name</label>
                    <input type="text" name="father_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('father_name') }}">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Father's Occupation</label>
                    <input type="text" name="father_occupation" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('father_occupation') }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mother's Name</label>
                    <input type="text" name="mother_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('mother_name') }}">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Mother's Occupation</label>
                    <input type="text" name="mother_occupation" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('mother_occupation') }}">
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Parents Address</label>
                <textarea name="parents_address" rows="3" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">{{ old('parents_address') }}</textarea>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Parents Telephone</label>
                <input type="tel" name="parents_tel" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('parents_tel') }}">
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Guardian Information</h3>
            <div class="mt-4">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Name</label>
                <input type="text" name="guardian_name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('guardian_name') }}">
            </div>

            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Address</label>
                <textarea name="guardian_address" rows="3" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">{{ old('guardian_address') }}</textarea>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-1">Guardian Telephone</label>
                <input type="tel" name="guardian_tel" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('guardian_tel') }}">
            </div>
        </div>

        <!-- Admission Info -->
        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b">Admission Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Basis of Admission *</label>
                    <input type="text" name="basis_of_admission" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('basis_of_admission') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Date of Admission *</label>
                    <input type="date" name="date_of_admission" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none" value="{{ old('date_of_admission', now()->toDateString()) }}" required>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-3 border-t pt-6">
            <a href="{{ route('students.index') }}" class="px-6 py-2 text-gray-600 hover:underline">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg font-bold shadow-md hover:bg-blue-700 transition">
                Save to Data Bank
            </button>
        </div>
    </form>
</div>
@endsection
