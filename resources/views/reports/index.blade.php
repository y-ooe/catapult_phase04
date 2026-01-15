<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>作成済み方法書 - Debug Manual Generator</title>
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
                            <div class="border-t border-slate-200 my-1"></div>
                            <button type="button" onclick="openLogoutModal()" class="block w-full text-left px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">
                                ログアウト
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
         <div class="mb-6">
            <a href="{{ route('repositories.dashboard') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                リポジトリ一覧に戻る
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-slate-900">作成済み方法書</h2>
          
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6">
                @if($reports->count())
                    <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-slate-600">
                            <tr>
                                <th class="py-2">作成日</th>
                                <th class="py-2">リポジトリ / PR</th>
                                <th class="py-2">プレビュー</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-700">
                        @foreach($reports as $report)
                            <tr class="border-t">
                                <td class="py-3 align-top">{{ $report->created_at->format('Y-m-d H:i') }}</td>
                                <td class="py-3 align-top">
                                    @if($report->methodology && $report->methodology->repository)
                                        {{ $report->methodology->repository->name ?? 'リポジトリ' }}
                                        (PR#{{ $report->methodology->pr_number }})
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 align-top">{{ \Illuminate\Support\Str::limit($report->content, 120) }}</td>
                                <td class="py-3 align-top">
                                    <a href="{{ route('methodologies.show', $report->methodology_id) }}" class="inline-block bg-slate-900 text-white px-3 py-1.5 rounded-md hover:bg-slate-700 text-sm">詳細</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>

                    <div class="mt-4">
                        {{ $reports->links() }}
                    </div>

                @else
                    <p class="text-slate-600">まだ報告書がありません。</p>
                @endif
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
