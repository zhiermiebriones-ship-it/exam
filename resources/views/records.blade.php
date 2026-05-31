<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .soft-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-stone-50 min-h-screen p-6 text-stone-800 selection:bg-orange-200">

    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <header class="mb-12 text-center">
            <h1 class="text-5xl font-extrabold text-stone-900 tracking-tight">
                Student Directory
            </h1>
            <p class="text-stone-500 mt-3 font-medium italic">Academic Management Portal</p>
        </header>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($records as $record)
                <div class="soft-card group rounded-[2rem] p-8 transition-all duration-500 hover:shadow-2xl hover:border-orange-200">
                    <!-- Photo Placeholder -->
                    <div class="w-24 h-24 mx-auto bg-gradient-to-tr from-orange-400 to-amber-300 rounded-full flex items-center justify-center text-white font-bold text-4xl mb-6 shadow-md transition-transform group-hover:scale-105">
                        {{ substr($record['firstname'] ?? 'S', 0, 1) }}
                    </div>

                    <h3 class="text-2xl font-bold text-stone-900 text-center mb-1">
                        {{ $record['firstname'] ?? 'N/A' }} {{ $record['lastname'] ?? '' }}
                    </h3>
                    <p class="text-orange-600 text-center text-sm font-semibold mb-8 bg-orange-50 py-1 px-3 rounded-full inline-block w-full">
                        {{ $record['course'] ?? 'No Course' }}
                    </p>

                    <!-- Action Button -->
                    <a href="/records/{{ $record['id'] }}" 
                       class="block text-center w-full bg-stone-900 hover:bg-orange-500 text-white font-bold py-4 rounded-2xl transition-colors duration-300 shadow-lg shadow-stone-200">
                        View Profile
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-stone-400 text-xl font-medium">No records found. Please check back later.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>