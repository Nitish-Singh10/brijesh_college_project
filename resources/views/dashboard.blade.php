<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Left: Welcome Message -->
            <div>
                <h1 class="text-xl md:text-2xl font-semibold text-gray-800">
                    Welcome, {{ auth()->user()->name }}
                </h1>
            </div>

            <!-- Right: Buttons -->
            <div class="flex gap-4">
                <a href={{ url('/createresume') }}>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        Create New Resume
                    </button>
                </a>
                <a href={{ url('/logout') }}>
                    <button class="px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-600 transition">
                        Log Out
                    </button>
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-10">
        <div class="bg-white p-8 rounded-xl shadow-md mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Dashboard</h2>
            <p class="text-gray-600">Here you can manage your resumes and account settings.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($resumes as $resume)
                <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        {{ $resume->fname }} {{ $resume->lname }}
                    </h3>
                    <p class="text-gray-600 mb-4">{{ $resume->email }}</p>

                    <div class="flex gap-3">
                        <!-- Edit Button -->
                        <a href="" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                            Edit
                        </a>

                        <!-- Print Button -->
                        <a href="{{ route('resume.print', $resume->id) }}"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
                            Print
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

</body>

</html>