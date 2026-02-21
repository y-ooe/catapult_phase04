<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ $repository->name ?? 'No Name Provided' }} - Debug Manual Generator</title>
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
                    <div class="relative">
                        <button id="userMenuButton" class="flex items-center gap-2 text-sm text-slate-700 hover:text-slate-900" onclick="toggleUserMenu()">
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

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-6">
            <a href="{{ route('repositories.dashboard') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                リポジトリ一覧に戻る
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                
                <div id="name-display-area" class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-4">
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ $repository->name ?? 'No Name Provided' }}
                            </h2>
                            <button type="button" onclick="toggleNameEdit()" class="text-sm text-blue-600 hover:text-blue-800 underline decoration-1 underline-offset-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                名称変更
                            </button>
                        </div>
                    </div>
                </div>

                <div id="name-edit-form" class="hidden">
                    <form action="{{ route('repositories.update', $repository) }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                        @csrf
                        @method('PUT')
                        <div class="flex-grow w-full sm:w-auto">
                            <label for="name" class="block text-sm font-medium text-slate-500">新しいリポジトリ名</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $repository->name) }}" 
                                class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                placeholder="リポジトリ名を入力">
                        </div>
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="submit" class="flex-1 sm:flex-none bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm font-bold shadow-sm whitespace-nowrap">
                                保存
                            </button>
                            <button type="button" onclick="toggleNameEdit()" class="flex-1 sm:flex-none bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 text-sm font-bold shadow-sm whitespace-nowrap">
                                キャンセル
                            </button>
                        </div>
                    </form>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
            
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <label class="block text-sm font-medium text-slate-500">登録日</label>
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
            </div>

            <div class="px-6 pb-6 text-right">
                <button onclick="openDeleteModal()" class="text-sm text-red-500 hover:text-red-700 underline decoration-1 underline-offset-2">
                    このリポジトリを削除する
                </button>
            </div>
                    
            <div class="pt-8 border-t border-slate-200 bg-slate-50 px-6 pb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        方法書を作成するPRを選択
                    </h3>

                    <div class="relative">
                        <select id="pr-filter" onchange="filterPullRequests()" class="block w-full rounded-md border-slate-300 py-2 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm border shadow-sm">
                            <option value="all">全て表示</option>
                            <option value="open">Openのみ</option>
                            <option value="closed">Closedのみ</option>
                        </select>
                    </div>
                </div>
                
                @if(isset($pullRequests) && count($pullRequests) > 0)
                    <div class="grid gap-4">
                        @foreach($pullRequests as $pr)
                            <div class="pr-card bg-white border border-slate-200 p-4 rounded-lg hover:shadow-md transition-shadow" 
                            data-state="{{ $pr['state'] }}"
                            >
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-100">
                                    <div class="flex-1 w-full sm:w-auto">
                                        <div class="flex items-center gap-2">
                                            <span class="text-slate-500 font-mono text-xs">#{{ $pr['number'] }}</span>
                                            @if ($pr['state'] === 'open')
                                                <span class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
                                                    Open
                                                </span>
                                            @else
                                                <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
                                                    Closed
                                                </span>
                                            @endif
                                        </div>
                                        <div class="font-bold text-base mt-1 text-slate-800 line-clamp-1">{{ $pr['title'] }}</div>
                                        <div class="text-slate-500 text-xs mt-1">
                                            作成者: <span class="font-medium text-slate-700">{{ $pr['user']['login'] }}</span>
                                        </div>
                                        <div class="text-slate-500 text-xs mt-1 flex items-center gap-1 font-mono">
                                            <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{{ $pr['base']['ref'] }}</span>
                                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                            <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{{ $pr['head']['ref'] }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- 作成ボタン -->
                                    <div class="w-full sm:w-auto">
                                        <form action="{{ route('methodologies.store') }}" method="POST" class="methodology-form" data-pr-number="{{ $pr['number'] }}">
                                            @csrf
                                            <input type="hidden" name="repository_id" value="{{ $repository->id }}">
                                            <input type="hidden" name="pr_number" value="{{ $pr['number'] }}">
                                            
                                            <button type="submit" class="create-btn w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded shadow-sm transition duration-150 ease-in-out text-sm flex items-center justify-center gap-2">
                                                <span>作成</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- ステータス表示エリア -->
                                <div class="methodology-status-area mt-4 hidden" data-pr-number="{{ $pr['number'] }}">
                                    <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                        <div class="flex-shrink-0">
                                            <svg class="methodology-spinner animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-blue-900 methodology-status-text">方法書を生成中です...</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 完了ステータス表示 -->
                                <div class="methodology-complete-area mt-4 hidden" data-pr-number="{{ $pr['number'] }}">
                                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg border border-green-200 mb-4">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-green-900">方法書が完成しました！</p>
                                    </div>
                                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 max-h-60 overflow-y-auto">
                                        <div class="methodology-content text-sm text-slate-700 prose prose-sm max-w-none">
                                            <!-- 生成された方法書がここに表示される -->
                                        </div>
                                    </div>
                                    <a href="#" class="methodology-report-link mt-3 inline-block text-sm text-blue-600 hover:text-blue-800 underline decoration-1 underline-offset-2">
                                        詳細を見る →
                                    </a>
                                </div>

                                <!-- エラー表示 -->
                                <div class="methodology-error-area mt-4 hidden" data-pr-number="{{ $pr['number'] }}">
                                    <div class="flex items-start gap-3 p-3 bg-red-50 rounded-lg border border-red-200">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-red-900">エラーが発生しました</p>
                                            <p class="methodology-error-message text-xs text-red-700 mt-1"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 bg-white rounded-lg border border-dashed border-slate-300">
                        <p class="text-slate-500 text-base font-medium">現在オープンなプルリクエストはありません</p>
                        <p class="text-xs text-slate-400 mt-1">GitHub上でPRを作成してから再読み込みしてください</p>
                    </div>
                @endif
            </div>
            </div>
    </main>

    <div id="delete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative p-8 border w-96 shadow-xl rounded-lg bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                
                <h3 class="text-lg leading-6 font-bold text-gray-900">{{ $repository->name }} を削除しますか？</h3>
                <div class="mt-2 py-2">
                    <p class="text-sm text-gray-500">
                        リポジトリを削除すると、作成した方法書も消去されます。
                    </p>
                </div>
                
                <div class="flex gap-4 mt-6 justify-center">
                    <form action="{{ route('repositories.destroy', $repository) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors">
                            はい<br><span class="text-xs font-normal opacity-80">消します</span>
                        </button>
                    </form>

                    <button onclick="closeDeleteModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors border border-gray-300">
                        いいえ<br><span class="text-xs font-normal opacity-80">消しません</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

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
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors">
                            はい
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('created_repo_name'))
    <div id="create-toast" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white px-4 py-2 rounded-lg shadow-xl flex items-center gap-6 z-50 min-w-[300px] transition-all duration-500">
        
        <div class="flex-grow text-center">
            <p class="font-bold text-base">{{ session('created_repo_name') }} を登録しました</p>
        </div>

        <button onclick="closeCreateToast()" class="text-slate-400 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <script>
        setTimeout(function() {
            closeCreateToast();
        }, 3000);

        function closeCreateToast() {
            const toast = document.getElementById('create-toast');
            if(toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%, 20px)';
                setTimeout(() => toast.remove(), 500);
            }
        }
    </script>
    @endif

    <script>
        function toggleNameEdit() {
            const displayArea = document.getElementById('name-display-area');
            const formArea = document.getElementById('name-edit-form');
            
            if (formArea.classList.contains('hidden')) {
                displayArea.classList.add('hidden');
                formArea.classList.remove('hidden');
            } else {
                formArea.classList.add('hidden');
                displayArea.classList.remove('hidden');
            }
        }

        @if($errors->has('name'))
            document.addEventListener('DOMContentLoaded', function() {
                toggleNameEdit();
            });
        @endif

        function openDeleteModal() {
            document.getElementById('delete-modal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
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
            
            if (menu && button && !button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });

        function filterPullRequests() {
            // 選択された値を取得 ('all', 'open', 'closed')
            const filterValue = document.getElementById('pr-filter').value;
            // すべてのPRカードを取得
            const cards = document.querySelectorAll('.pr-card');

            cards.forEach(card => {
                // カードのステータスを取得
                const state = card.getAttribute('data-state');

                // 'all'か、もしくはステータスが一致する場合に表示
                if (filterValue === 'all' || state === filterValue) {
                    card.classList.remove('hidden');
                    card.classList.add('flex'); // Flexレイアウトを維持するため
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('flex');
                }
            });
        }

        // ===== SQS非同期ジョブ関連 =====
        // フォーム送信を処理
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form.classList.contains('methodology-form')) return;

            e.preventDefault();

            const prNumber = form.dataset.prNumber;
            const btn = form.querySelector('.create-btn');
            const statusArea = document.querySelector(`.methodology-status-area[data-pr-number="${prNumber}"]`);
            const completeArea = document.querySelector(`.methodology-complete-area[data-pr-number="${prNumber}"]`);
            const errorArea = document.querySelector(`.methodology-error-area[data-pr-number="${prNumber}"]`);

            // ボタンを無効化
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');

            // ステータスエリアを表示
            statusArea.classList.remove('hidden');
            completeArea.classList.add('hidden');
            errorArea.classList.add('hidden');

            // フォーム送信
            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                // methodologyのIDを取得
                if (data.methodology_id) {
                    // ステータスをポーリング開始
                    pollMethodologyStatus(data.methodology_id, prNumber, btn);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
                statusArea.classList.add('hidden');
                errorArea.classList.remove('hidden');
                errorArea.querySelector('.methodology-error-message').textContent = 'リクエスト送信に失敗しました';
            });
        });

        // ステータスをポーリング
        function pollMethodologyStatus(methodologyId, prNumber, btn) {
            const statusArea = document.querySelector(`.methodology-status-area[data-pr-number="${prNumber}"]`);
            const completeArea = document.querySelector(`.methodology-complete-area[data-pr-number="${prNumber}"]`);
            const errorArea = document.querySelector(`.methodology-error-area[data-pr-number="${prNumber}"]`);
            const statusText = statusArea.querySelector('.methodology-status-text');

            const poll = setInterval(() => {
                fetch(`/api/methodologies/${methodologyId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'processing') {
                            statusText.textContent = '方法書を生成中です...';
                        } else if (data.status === 'completed') {
                            clearInterval(poll);

                            // UI更新
                            statusArea.classList.add('hidden');
                            completeArea.classList.remove('hidden');
                            errorArea.classList.add('hidden');

                            // 方法書内容を表示
                            const contentDiv = completeArea.querySelector('.methodology-content');
                            if (data.generated_text) {
                                contentDiv.innerHTML = data.generated_text;
                            }

                            // 詳細リンクを設定
                            const reportLink = completeArea.querySelector('.methodology-report-link');
                            reportLink.href = `/methodologies/${methodologyId}`;

                            // ボタン復元
                            btn.disabled = false;
                            btn.classList.remove('opacity-50', 'cursor-not-allowed');
                        } else if (data.status === 'failed') {
                            clearInterval(poll);

                            // エラー表示
                            statusArea.classList.add('hidden');
                            completeArea.classList.add('hidden');
                            errorArea.classList.remove('hidden');

                            const errorMsg = errorArea.querySelector('.methodology-error-message');
                            errorMsg.textContent = data.error_message || '方法書の生成に失敗しました';

                            // ボタン復元
                            btn.disabled = false;
                            btn.classList.remove('opacity-50', 'cursor-not-allowed');
                        }
                    })
                    .catch(error => {
                        console.error('Poll error:', error);
                    });
            }, 2000); // 2秒ごとにポーリング

            // タイムアウト設定（15分）
            setTimeout(() => {
                clearInterval(poll);
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }, 15 * 60 * 1000);
        }
    </script>
</body>
</html>