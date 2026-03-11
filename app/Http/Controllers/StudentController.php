<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Fixed: Changed : to ;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('last_name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('school_number', 'like', "%{$search}%");
        }

        $students = $query->orderBy('last_name', 'asc')->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_number' => 'required|unique:students',
            'last_name' => 'required|string',
            'first_name' => 'required|string',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email',
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profiles', 'public');
        }

        $student = new Student();
        $student->fill($request->except('profile_photo'));
        $student->profile_photo = $photoPath;

        // Audit Fields
        $student->encoded_by = auth()->user()->name ?? 'Registrar Admin';
        $student->last_updated_by = auth()->user()->name ?? 'Registrar Admin';

        $student->save();

        return redirect()->route('students.index')->with('success', 'Student Enrolled Successfully!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        // Load documents relationship
        $student->load('documents');
        $students = Student::orderBy('last_name', 'asc')->get();
        return view('students.show', compact('student', 'students'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'school_number' => 'required|unique:students,school_number,' . $student->id,
            'last_name' => 'required|string',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'birthdate' => 'required|date',
            'gender' => 'required|string',
            'civil_status' => 'required|string',
            'card_number' => 'nullable|string',
            'place_birth' => 'required|string',
            'current_address' => 'required|string',
            'nationality' => 'required|string',
            'religion' => 'required|string',
            'mobile_number' => 'required|string',
            'email' => 'required|email',
            'profile_photo' => 'nullable|image|max:2048',
            'father_name' => 'nullable|string',
            'father_occupation' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'mother_occupation' => 'nullable|string',
            'parents_address' => 'nullable|string',
            'parents_tel' => 'nullable|string',
            'guardian_name' => 'nullable|string',
            'guardian_address' => 'nullable|string',
            'guardian_tel' => 'nullable|string',
            'basis_of_admission' => 'required|string',
            'date_of_admission' => 'required|date',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($student->profile_photo) {
                Storage::disk('public')->delete($student->profile_photo);
            }
            $student->profile_photo = $request->file('profile_photo')->store('profiles', 'public');
        }

        $student->update($request->except('profile_photo'));
        $student->last_updated_by = auth()->user()->name ?? 'Registrar Admin';
        $student->save();

        return redirect()->route('students.show', $student->id)->with('success', 'Profile updated!');
    }

    /**
     * Store documents for the student.
     */
    public function storeDocument(Request $request, Student $student)
    {
        $request->validate([
            'document_name' => 'required|string',
            'document_file' => 'required|image|max:5120',
        ]);

        $path = $request->file('document_file')->store('documents', 'public');

        $student->documents()->create([
            'document_name' => $request->document_name,
            'file_path' => $path
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    /**
     * Remove the student from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->profile_photo) {
            Storage::disk('public')->delete($student->profile_photo);
        }

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    /**
     * Download student profile as PDF.
     */
    public function downloadPDF(Student $student)
    {
        $student->load('documents');
        return view('students.profile-pdf', compact('student'));
    }
}
