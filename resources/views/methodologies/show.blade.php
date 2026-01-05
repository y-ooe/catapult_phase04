<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method Manual - Debug Manual Generator</title>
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

        <div class="mb-6">
            <a href="{{ route('repositories.show', $methodology->repository_id) }}" class="text-sm text-slate-500 hover:text-slate-900 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                リポジトリ詳細に戻る
            </a>
            <div class="flex items-center justify-between mt-2">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">生成された方法書</h2>
                    <p class="text-slate-600 mt-1">PR #{{ $methodology->pr_number }} の変更内容に基づく手順書です。</p>
                </div>
                <div class="text-right">
                    <span class="text-sm text-slate-500">作成日: {{ $methodology->created_at->format('Y/m/d H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-3 border-b border-slate-200 flex justify-between items-center">
                <span class="font-medium text-slate-700 text-sm">Output Result</span>
                
                <button onclick="copyToClipboard()" id="copyButton" class="flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-3 py-1.5 rounded text-sm font-medium transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path>
                    </svg>
                    <span id="copyButtonText">クリップボードにコピー</span>
                </button>
            </div>

            <div class="p-8">
                <div id="methodologyContent" class="prose max-w-none text-slate-800 leading-relaxed whitespace-pre-wrap font-mono text-sm bg-slate-50 p-6 rounded border border-slate-100">
{{ $methodology->generated_text }}
                </div>
            </div>
            
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end gap-3">
                 <button onclick="alert('Slack共有機能は開発中です')" class="text-slate-600 hover:text-slate-900 font-medium text-sm px-4 py-2">
                    Slackで共有
                </button>
                <a href="{{ route('repositories.show', $methodology->repository_id) }}" class="bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-800 transition-colors font-medium text-sm">
                    完了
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

        // コピー機能
        function copyToClipboard() {
            const content = document.getElementById('methodologyContent').innerText;
            navigator.clipboard.writeText(content).then(() => {
                const btnText = document.getElementById('copyButtonText');
                const originalText = btnText.innerText;
                
                // ボタンのテキストを変更
                btnText.innerText = 'コピーしました！';
                document.getElementById('copyButton').classList.add('text-green-600', 'border-green-300');
                
                setTimeout(() => {
                    btnText.innerText = originalText;
                    document.getElementById('copyButton').classList.remove('text-green-600', 'border-green-300');
                }, 2000);
            }).catch(err => {
                console.error('コピーに失敗しました:', err);
                alert('コピーに失敗しました');
            });
        }
    </script>
</body>
</html>