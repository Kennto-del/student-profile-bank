<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Profile - {{ $student->school_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0066cc;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #0066cc;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 14px;
            color: #666;
        }
        .profile-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #0066cc;
            color: white;
            padding: 10px 15px;
            margin-bottom: 15px;
            font-weight: bold;
            border-radius: 4px;
        }
        .profile-info {
            margin-left: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            width: 35%;
            color: #0066cc;
        }
        .info-value {
            width: 65%;
            word-break: break-word;
        }
        .profile-photo {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-photo img {
            max-width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #0066cc;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #999;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .print-note {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        @media print {
            .print-note {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Profile Report</h1>
            <p>Generated: {{ date('F j, Y \a\t g:i A') }}</p>
        </div>

        <div class="profile-section">
            <div class="section-title">Profile Information</div>
            <div class="profile-info">
                <div class="profile-photo">
                    @if($student->profile_photo)
                        <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $student->profile_photo))) }}" alt="Profile Photo">
                    @else
                        <div style="width: 150px; height: 150px; background-color: #e0e0e0; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin: 0 auto;">
                            <span style="color: #999;">No Photo</span>
                        </div>
                    @endif
                </div>

                <div class="info-row">
                    <span class="info-label">School Number:</span>
                    <span class="info-value">{{ $student->school_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $student->last_name }}, {{ $student->first_name }}@if($student->middle_name) {{ $student->middle_name }}@endif</span>
                </div>
            </div>
        </div>

        <div class="profile-section">
            <div class="section-title">Personal Information</div>
            <div class="profile-info">
                <div class="info-row">
                    <span class="info-label">Birthdate:</span>
                    <span class="info-value">{{ $student->birthdate }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Place of Birth:</span>
                    <span class="info-value">{{ $student->place_birth }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span class="info-value">{{ $student->gender }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Civil Status:</span>
                    <span class="info-value">{{ $student->civil_status }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nationality:</span>
                    <span class="info-value">{{ $student->nationality }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Religion:</span>
                    <span class="info-value">{{ $student->religion }}</span>
                </div>
                @if($student->card_number)
                <div class="info-row">
                    <span class="info-label">Card Number:</span>
                    <span class="info-value">{{ $student->card_number }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Current Address:</span>
                    <span class="info-value">{{ $student->current_address }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Mobile Number:</span>
                    <span class="info-value">{{ $student->mobile_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $student->email }}</span>
                </div>
            </div>
        </div>

        <div class="profile-section">
            <div class="section-title">Parents Information</div>
            <div class="profile-info">
                <div class="info-row">
                    <span class="info-label">Father Name:</span>
                    <span class="info-value">{{ $student->father_name ?? 'N/A' }}</span>
                </div>
                @if($student->father_occupation)
                <div class="info-row">
                    <span class="info-label">Father Occupation:</span>
                    <span class="info-value">{{ $student->father_occupation }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Mother Name:</span>
                    <span class="info-value">{{ $student->mother_name ?? 'N/A' }}</span>
                </div>
                @if($student->mother_occupation)
                <div class="info-row">
                    <span class="info-label">Mother Occupation:</span>
                    <span class="info-value">{{ $student->mother_occupation }}</span>
                </div>
                @endif
                @if($student->parents_address)
                <div class="info-row">
                    <span class="info-label">Parents Address:</span>
                    <span class="info-value">{{ $student->parents_address }}</span>
                </div>
                @endif
                @if($student->parents_tel)
                <div class="info-row">
                    <span class="info-label">Parents Telephone:</span>
                    <span class="info-value">{{ $student->parents_tel }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="profile-section">
            <div class="section-title">Guardian Information</div>
            <div class="profile-info">
                <div class="info-row">
                    <span class="info-label">Guardian Name:</span>
                    <span class="info-value">{{ $student->guardian_name ?? 'N/A' }}</span>
                </div>
                @if($student->guardian_address)
                <div class="info-row">
                    <span class="info-label">Guardian Address:</span>
                    <span class="info-value">{{ $student->guardian_address }}</span>
                </div>
                @endif
                @if($student->guardian_tel)
                <div class="info-row">
                    <span class="info-label">Guardian Telephone:</span>
                    <span class="info-value">{{ $student->guardian_tel }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="profile-section">
            <div class="section-title">Admission Information</div>
            <div class="profile-info">
                <div class="info-row">
                    <span class="info-label">Basis of Admission:</span>
                    <span class="info-value">{{ $student->basis_of_admission }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date of Admission:</span>
                    <span class="info-value">{{ $student->date_of_admission }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Encoded By:</span>
                    <span class="info-value">{{ $student->encoded_by }}</span>
                </div>
                @if($student->last_updated_by)
                <div class="info-row">
                    <span class="info-label">Last Updated By:</span>
                    <span class="info-value">{{ $student->last_updated_by }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="footer">
            <p>This is an official student profile report. Please keep this document in a safe place.</p>
            <p style="margin-top: 10px;">Student Profile Bank System - {{ date('Y') }}</p>
        </div>

        <div class="print-note">
            <p><strong>Instructions:</strong> Use your browser's Print function (Ctrl+P or Cmd+P) and select "Save as PDF" from the printer dropdown to save this document as a PDF file.</p>
        </div>
    </div>
</body>
</html>
