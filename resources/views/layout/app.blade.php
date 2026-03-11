<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile Data Bank | Registrar</title>

    <script src="https://cdn.tailwindcss.com"></script>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-blue-800 text-white shadow-lg mb-8">
        <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between items-center">
            <a href="{{ route('students.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="NTC Logo" class="h-10 w-10">
                <span class="text-xl font-bold tracking-tight">NTC Student Data Bank</span>
            </a>
            <div class="flex gap-4">
                <a href="{{ route('students.index') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2 rounded-lg font-semibold transition shadow-md">
                    Student List
                </a>
                <a href="{{ route('students.create') }}" class="bg-green-600 hover:bg-green-500 text-white px-6 py-2 rounded-lg font-semibold transition shadow-md">
                    + Enroll New
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 pb-12">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-900 font-bold">&times;</button>
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        // Handle file name display for all file inputs
        function setupFileNameDisplay(fileInputClass, fileNameClass) {
            const fileInputs = document.querySelectorAll(fileInputClass);
            fileInputs.forEach(input => {
                const fileNameSpan = input.closest('div')?.querySelector(fileNameClass) ||
                                     input.closest('label')?.parentElement?.querySelector(fileNameClass);
                if (input && fileNameSpan) {
                    input.addEventListener('change', function(e) {
                        if (this.files && this.files.length > 0) {
                            fileNameSpan.textContent = this.files[0].name;
                            fileNameSpan.classList.remove('text-gray-600');
                            fileNameSpan.classList.add('text-blue-600', 'font-semibold');
                        } else {
                            fileNameSpan.textContent = 'No file chosen';
                            fileNameSpan.classList.remove('text-blue-600', 'font-semibold');
                            fileNameSpan.classList.add('text-gray-600');
                        }
                    });
                }
            });
        }

        // Initialize file name display for all file inputs
        document.addEventListener('DOMContentLoaded', function() {
            setupFileNameDisplay('.file-input-create', '.file-name-create');
            setupFileNameDisplay('.file-input-edit', '.file-name-edit');
            setupFileNameDisplay('.file-input-show', '.file-name-show');
        });
    </script>

</body>
</html>
