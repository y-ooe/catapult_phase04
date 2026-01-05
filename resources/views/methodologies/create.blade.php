<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select PR - Debug Manual Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('repositories.dashboard') }}" class="text-xl font-bold text-slate-900 hover:text-slate-700">
                        Debug Manual Generator
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <button id="userMenuButton" class="flex items-center gap-2 text-sm text-slate-700 hover:text-slate-900 focus:outline-none" onclick="toggleUserMenu()">
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-slate-200 py-1 z-10">
                           <a href="{{ route('repositories.dashboard') }}" class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">リポジトリ一覧</a>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">プロフィール情報</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">エラーが発生しました:</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-slate-200">
            
            <h3 class="text-lg font-bold mb-6 border-b pb-2 text-slate-900">
                {{ $repo->name }} のプルリクエスト一覧
            </h3>

            @if(count($pullRequests) > 0)
                <div class="grid gap-4">
                    @foreach($pullRequests as $pr)
                        <div class="border border-slate-200 p-4 rounded-lg flex flex-col md:flex-row justify-between items-center hover:bg-slate-50 transition">
                            <div class="mb-4 md:mb-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-500 font-mono text-sm">#{{ $pr['number'] }}</span>
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Open</span>
                                </div>
                                <div class="font-bold text-xl mt-1 text-slate-800">{{ $pr['title'] }}</div>
                                <div class="text-slate-600 text-sm mt-1">
                                    作成者: <span class="font-medium">{{ $pr['user']['login'] }}</span>
                                </div>
                            </div>
                            
                            <form action="{{ route('methodologies.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="repository_id" value="{{ $repo->id }}">
                                <input type="hidden" name="pr_number" value="{{ $pr['number'] }}">
                                
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow-md transition duration-150 ease-in-out">
                                    このPRで作成する
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 bg-slate-50 rounded-lg border border-dashed border-slate-300">
                    <p class="text-slate-500 text-lg">現在オープンなプルリクエストはありません。</p>
                    <p class="text-sm text-slate-400 mt-2">GitHub上でプルリクエストを作成してから再度アクセスしてください。</p>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('repositories.show', $repo->id) }}" class="text-blue-500 hover:underline flex items-center gap-1">
                    &laquo; リポジトリ詳細に戻る
                </a>
            </div>

        </div>
    </main>

    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = document.getElementById('userMenuButton');
            
            if (!button.contains(event.target) && !menu.contains(event.target) && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>