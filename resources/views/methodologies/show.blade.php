<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PR#{{ $methodology->pr_number }} {{ $prInfo['title'] }} の方法書 - Debug Manual Generator</title>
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
                            <button type="button" onclick="openLogoutModal()" class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-slate-900">
                                ログアウト
                            </button>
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
                    @if(isset($prInfo))
                        <h2 class="text-2xl font-bold text-slate-900">
                            PR#{{ $methodology->pr_number }} {{ $prInfo['title'] }} の方法書
                        </h2>
                        
                        {{-- ▼▼▼ 修正: ステータスバッジをここに移動し、ブランチ情報の左に配置 ▼▼▼ --}}
                        <div class="flex items-center gap-3 mt-1">
                            @if ($prInfo['state'] === 'open')
                                <span class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
                                    Open
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
                                    Closed
                                </span>
                            @endif

                            {{-- ブランチ情報 --}}
                            <div class="text-slate-500 text-xs flex items-center gap-1 font-mono">
                                <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{{ $prInfo['base']['ref'] }}</span>
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{{ $prInfo['head']['ref'] }}</span>
                            </div>
                        </div>
                        {{-- ▲▲▲ ここまで ▲▲▲ --}}

                    @else
                        {{-- 取得失敗時 --}}
                        <h2 class="text-2xl font-bold text-slate-900">
                            PR#{{ $methodology->pr_number }} の方法書
                        </h2>
                        <p class="text-slate-500 mt-1 text-sm">
                            (GitHubからPR情報を取得できませんでした)
                        </p>
                    @endif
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
                 
                <a href="{{ route('repositories.show', $methodology->repository_id) }}" class="bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-800 transition-colors font-medium text-sm">
                    完了
                </a>
            </div>
        </div>
    </main>
    
    {{-- ログアウト確認モーダル --}}
    <div id="logout-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative p-8 border w-96 shadow-xl rounded-lg bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-slate-100 mb-4">
                    <svg class="h-6 w-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </div>
                
                <h3 class="text-lg leading-6 font-bold text-gray-900">ログアウトしますか？</h3>
                
                <div class="flex gap-4 mt-6 justify-center">
                    <button onclick="closeLogoutModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors border border-gray-300">
                        いいえ
                    </button>

                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors">
                            はい
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        function openLogoutModal() {
            document.getElementById('logout-modal').classList.remove('hidden');
            document.getElementById('userMenu').classList.add('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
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