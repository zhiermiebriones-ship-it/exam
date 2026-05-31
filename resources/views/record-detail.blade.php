<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | {{ $record['firstname'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .soft-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }
    </style>
</head>
<body class="bg-stone-50 min-h-screen flex items-center justify-center p-6 text-stone-800">

    <!-- Decorative Background Glow -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-orange-100 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-amber-100 blur-[120px] rounded-full"></div>
    </div>

    <div class="max-w-md w-full soft-card rounded-[2rem] shadow-xl overflow-hidden">
        <!-- Back Link -->
        <div class="p-6 pb-0">
            <a href="/records" class="text-stone-400 hover:text-stone-900 transition flex items-center gap-2 font-medium">
                <span class="text-xl">&larr;</span> Back to Directory
            </a>
        </div>

        <!-- Profile Content -->
        <div class="p-8 text-center">
            <!-- Photo (Updated to Circle) -->
            <div class="relative inline-block">
                @if(!empty($record['photo_url']))
                    <img src="{{ $record['photo_url'] }}" alt="Profile Photo" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-stone-100 shadow-lg">
                @else
                    <div class="w-32 h-32 rounded-full bg-gradient-to-tr from-orange-400 to-amber-300 flex items-center justify-center text-4xl font-black text-white shadow-lg">
                        {{ substr($record['firstname'] ?? 'S', 0, 1) }}
                    </div>
                @endif
                <!-- Status Dot -->
                <div class="absolute bottom-2 right-2 bg-green-500 w-5 h-5 rounded-full border-4 border-white"></div>
            </div>

            <!-- Name -->
            <h1 class="mt-8 text-3xl font-extrabold text-stone-900 tracking-tight">
                {{ $record['firstname'] }} {{ $record['middlename'] ?? '' }} {{ $record['lastname'] }}
            </h1>
            <p class="text-orange-600 font-semibold mt-1">Student Profile</p>
            
            <!-- Details -->
            <div class="mt-8 grid grid-cols-2 gap-4">
                <div class="bg-stone-100 p-4 rounded-2xl border border-stone-200">
                    <p class="text-[10px] text-stone-400 uppercase tracking-widest font-bold">Course</p>
                    <p class="text-sm font-bold mt-1 text-stone-900">{{ $record['course'] ?? 'N/A' }}</p>
                </div>
                
                <div class="bg-stone-100 p-4 rounded-2xl border border-stone-200">
                    <p class="text-[10px] text-stone-400 uppercase tracking-widest font-bold">Year Level</p>
                    <p class="text-sm font-bold mt-1 text-stone-900">{{ $record['year'] ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Print Button -->
            <button onclick="window.print()" 
                    class="mt-8 w-full bg-stone-900 hover:bg-orange-500 text-white font-bold py-4 rounded-2xl transition-all duration-300 shadow-lg active:scale-95">
                Print Record
            </button>
        </div>
    </div>

</body>
</html>