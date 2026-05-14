<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Verify your ADSSU voting receipt">
    <title>Verify Voting Receipt - ADSSU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 300: '#6EE7B7', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' },
                        gold: { 50: '#FFFBEB', 100: '#FEF3C7', 200: '#FDE68A', 300: '#FCD34D', 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        dark: { 50: '#F9FAFB', 100: '#F3F4F6', 200: '#E5E7EB', 300: '#D1D5DB', 400: '#9CA3AF', 500: '#6B7280', 600: '#4B5563', 700: '#374151', 800: '#1F2937', 900: '#111827', 950: '#030712' },
                    },
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.5s ease-out both; }
        ::selection { background: #D1FAE5; color: #064E3B; }
    </style>
</head>
<body class="bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 min-h-screen antialiased flex items-center justify-center p-4">

    <div class="max-w-xl w-full fade-up">
        <div class="bg-white rounded-2xl border border-dark-200/60 shadow-2xl overflow-hidden">

            {{-- Header --}}
            <div class="bg-brand-900 px-6 py-6 text-center border-b-4 border-brand-500">
                <img src="/images/addsu.webp" alt="ADSSU Logo" class="w-16 h-16 mx-auto mb-3 rounded-full border-2 border-gold-400/50 bg-white object-cover">
                <h2 class="font-bold text-white text-xl">Voting Verification</h2>
                <p class="text-brand-200 text-sm mt-1">Official ADSSU Election Record</p>
            </div>

            <div class="p-8">
                {{-- Status Badge --}}
                <div class="flex items-center justify-center gap-3 text-green-600 mb-8 bg-green-50 py-3 rounded-lg border border-green-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-bold text-lg">Valid Voting Record Found</span>
                </div>

                {{-- Details --}}
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Voter Name</span>
                        <span class="font-bold text-gray-900 text-lg">{{ $user->full_name }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Student ID</span>
                        <span class="font-medium text-gray-800">{{ $user->id_number }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Election Name</span>
                        <span class="font-medium text-gray-800 text-right">{{ $election->title }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Date and Time</span>
                        <span class="font-medium text-gray-800">{{ $vote->created_at->format('F d, Y — h:i A') }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Status</span>
                        <span class="font-bold text-brand-600 bg-brand-50 px-3 py-1 rounded-md">Vote Submitted</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pt-2">
                        <span class="text-sm text-gray-500 font-semibold uppercase">Reference Code</span>
                        <span class="font-mono font-bold text-gray-900 bg-gray-100 px-3 py-1 rounded">{{ $referenceCode }}</span>
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <p class="text-xs text-gray-400 italic">This record does not contain the candidate choices to protect ballot secrecy.</p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-dark-900/60 text-white text-center py-4 border-t border-gray-200">
                <p class="text-xs font-bold tracking-wide">AGUSAN DEL SUR STATE UNIVERSITY</p>
                <p class="text-white/40 text-[10px] mt-1">Online Voting System &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>

</body>
</html>
