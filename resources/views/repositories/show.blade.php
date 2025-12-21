<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repository Details - Debug Manual Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('repositories.dashboard') }}" class="text-xl font-bold text-slate-900 hover:text-slate-700">Debug Manual Generator</a>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">U</div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-6">
            <a href="{{ route('repositories.dashboard') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to Dashboard
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-2xl font-bold text-slate-900">Repository Details</h2>
                <p class="text-slate-600 mt-1">Manage debug manual generation for this repository</p>
            </div>
            
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-500">REPOSITORY NAME</label>
                        <div class="mt-1 text-lg font-medium text-slate-900">
                            {{ $repository->name ?? 'No Name Provided' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-500">REGISTRATION DATE</label>
                        <div class="mt-1 text-lg text-slate-900">
                            {{ $repository->created_at->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-500">URL</label>
                        <div class="mt-1 text-base text-blue-600 hover:underline break-all">
                            <a href="{{ $repository->url }}" target="_blank">{{ $repository->url }}</a>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-200">
                    <button class="w-full sm:w-auto bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-bold text-lg shadow-sm flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Create Manual
                    </button>
                    <p class="mt-2 text-sm text-slate-500 text-center sm:text-left">
                        Click to generate a new debug manual based on the repository source code.
                    </p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>