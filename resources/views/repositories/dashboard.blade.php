<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>リポジトリ一覧- Debug Manual Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
  
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-slate-900">Debug Manual Generator</h1>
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
                            <a href="{{ route('repositories.dashboard') }}" class="block px-4 py-2 text-sm text-slate-700 ">リポジトリ一覧</a>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">プロフィール情報</a>
                            <div class="border-t border-slate-200 my-1"></div>
                            {{-- ▼ 修正箇所: フォーム削除＆クリックイベント追加 ▼ --}}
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
        
       
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">リポジトリ一覧</h2>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @if(Auth::user()->github_token)
                    <div class="flex items-center gap-2 px-3 py-2 bg-white rounded-md border border-slate-200 text-sm shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span class="text-slate-600">GitHub: <span class="font-bold text-slate-900">{{ Auth::user()->github_username }}</span></span>
                    </div>
                @else
                    <div class="flex items-center gap-2 px-3 py-2 bg-red-50 rounded-md border border-red-200 text-sm text-red-800 shadow-sm">
                        <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="font-medium">GitHubトークン未登録</span>
                        <span class="text-slate-300">|</span>
                        <button onclick="toggleGithubForm()" class="text-red-600 font-bold hover:underline hover:text-red-800">
                            登録する
                        </button>
                    </div>
                @endif
                <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors font-medium flex items-center gap-2 shadow-sm whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    リポジトリ新規登録
                </button>
                <a href="{{ route('reports.index') }}" class="bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-700 transition-colors font-medium flex items-center gap-2 shadow-sm whitespace-nowrap">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                   </svg>
                    方法書一覧
                </a>
            </div>
        </div>

        @if(!Auth::user()->github_token)
            <div id="github-token-form-container" class="{{ $errors->has('github_token') ? '' : 'hidden' }} mb-6 bg-blue-50 border border-blue-200 rounded-lg p-5 shadow-inner transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-blue-900 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            GitHubアクセストークン登録
                        </h3>
                        <p class="text-sm text-blue-700 mt-1">方法書作成機能を利用するには、repoスコープ権限を持つトークンが必要です。</p>
                    </div>
                    <button onclick="toggleGithubForm()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form action="{{ route('profile.github.store') }}" method="POST" class="bg-white p-4 rounded-md border border-blue-100 shadow-sm">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-3 items-end">
                        <div class="w-full flex-grow">
                            <label for="dashboard_github_token" class="block text-sm font-medium text-slate-700 mb-1">GitHub Personal access tokens (classic)</label>
                            <input type="password" name="github_token" id="dashboard_github_token" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="ghp_..." required>
                        </div>
                        <button type="submit" class="bg-slate-900 text-white px-6 py-2 rounded-md hover:bg-slate-800 transition-colors font-medium h-10 whitespace-nowrap">
                            登録
                        </button>
                    </div>
                    @error('github_token')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </form>
            </div>
        @endif

        {{-- テーブルセクション --}}
       <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
      <thead class="bg-slate-50">
            <tr>
                {{-- ▼▼▼ リポジトリ名 ▼▼▼ --}}
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                    <a href="{{ route('repositories.dashboard', ['sort' => 'name', 'direction' => ($sort == 'name' && $direction == 'asc') ? 'desc' : 'asc']) }}" 
                       class="group flex items-center gap-1 cursor-pointer hover:text-blue-700 transition-colors select-none">
                        リポジトリ名
                        <span class="font-bold text-slate-400 group-hover:text-blue-600 transition-colors">
                            {{ ($sort == 'name' && $direction == 'desc') ? '▼' : '▲' }}
                        </span>
                    </a>
                </th>
                
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">URL</th>
                
                {{-- ▼▼▼ 登録日時 ▼▼▼ --}}
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                    <a href="{{ route('repositories.dashboard', ['sort' => 'created_at', 'direction' => ($sort == 'created_at' && $direction == 'desc') ? 'asc' : 'desc']) }}" 
                       class="group flex items-center gap-1 cursor-pointer hover:text-blue-700 transition-colors select-none">
                        登録日時
                        <span class="font-bold text-slate-400 group-hover:text-blue-600 transition-colors">
                            {{ ($sort == 'created_at' && $direction == 'asc') ? '▲' : '▼' }}
                        </span>
                    </a>
                </th>

                <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider"></th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-200">
            @forelse ($repositories as $repository)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-slate-900">
                            <a href="{{ route('repositories.show', $repository) }}" class="hover:underline hover:text-blue-600">
                                {{ $repository->name ?? 'No Name' }}
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-600">
                            <a href="{{ $repository->url }}" target="_blank" class="hover:underline text-blue-600">
                                {{ Str::limit($repository->url, 40) }}
                            </a>
                        </div>
                    </td>
                    {{-- 登録日時の表示 --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-slate-500">
                            {{ $repository->created_at->format('Y/m/d H:i') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                        <button type="button" 
                            class="text-red-600 hover:text-red-900 font-medium" 
                            data-url="{{ route('repositories.destroy', $repository) }}"
                            data-name="{{ $repository->name }}"
                            onclick="openDeleteModal(this)">
                            削除
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                        <p class="text-lg mb-2">リポジトリが未登録です</p>
                        <p class="text-sm">右上のボタンからリポジトリを登録してください</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
    </main>

    {{-- ▼▼▼ 新規登録モーダル (修正箇所) ▼▼▼ --}}
    <div id="addRepoModal" class="hidden fixed inset-0 bg-slate-900 bg-opacity-60 flex items-center justify-center p-4 z-50 transition-opacity">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-8 transform transition-all">
            
            {{-- ヘッダー: タイトル中央配置・大きく目立たせる --}}
            <div class="relative mb-8 text-center">
                <h3 class="text-2xl font-bold text-slate-800 tracking-wide">リポジトリ新規登録</h3>
                <button onclick="closeModal()" class="absolute right-0 top-0 text-slate-400 hover:text-slate-600 transition-colors p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('repositories.store') }}" method="POST" class="space-y-8"> {{-- space-y-8 で間隔を大きく --}}
                @csrf
                
                {{-- URL入力ブロック --}}
                <div>
                    <div class="mb-3 p-4 bg-blue-50 rounded-lg border border-blue-100 text-sm leading-relaxed">
                        <label for="repo-url" class="block text-base font-bold text-slate-700 mb-2">リポジトリURL</label>
                        <p class="text-red-700 text-xs">
                            <span class="font-bold">補足:</span> クローン用URL（.git付き）ではなく、ブラウザのURLを使用してください。
                        </p>
                    

                    <input type="url" name="url" id="repo-url" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-slate-400 text-slate-800" 
                        placeholder="https://github.com/username/repository" required>
                

                {{-- 名前入力ブロック --}}
                <br><br> 
                    <label for="repo-name" class="block text-base font-bold text-slate-700 mb-2">リポジトリ名</label>
                    <input type="text" name="name" id="repo-name" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-slate-400 text-slate-800" 
                        placeholder="My Project">
                        </div>
                </div>

                {{-- ボタン --}}
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 px-4 py-3 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors font-bold">
                        キャンセル
                    </button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors font-bold shadow-md">
                        登録する
                    </button>
                </div>
            </form>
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

    {{-- 削除確認モーダル --}}
    <div id="delete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative p-8 border w-96 shadow-xl rounded-lg bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                
                
                <h3 id="delete-modal-title" class="text-lg leading-6 font-bold text-gray-900">本当に削除しますか？</h3>
                
                <div class="mt-2 py-2">
                    <p class="text-sm text-gray-500">
                        リポジトリを削除すると、作成した方法書も消去されます。
                    </p>
                </div>
                
                <div class="flex gap-4 mt-6 justify-center">
                    {{-- 1. いいえ（キャンセル）ボタン --}}
                    <button onclick="closeDeleteModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors border border-gray-300">
                        いいえ<br><span class="text-xs font-normal opacity-80">消しません</span>
                    </button>

                    {{-- 2. はい（削除実行）ボタン --}}
                    <form id="delete-form" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors">
                            はい<br><span class="text-xs font-normal opacity-80">消します</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div id="success-toast" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white px-6 py-4 rounded-lg shadow-xl flex items-center gap-6 z-50 min-w-[320px] transition-all duration-500">
        <div class="flex-grow flex items-center gap-3">
            <div class="bg-green-500 rounded-full p-1">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <p class="font-bold text-sm">{{ session('success') }}</p>
        </div>
        <button onclick="closeSuccessToast()" class="text-slate-400 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    <script>
        setTimeout(function() { closeSuccessToast(); }, 5000);
        function closeSuccessToast() {
            const toast = document.getElementById('success-toast');
            if(toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%, 20px)';
                setTimeout(() => toast.remove(), 500);
            }
        }
    </script>
    @endif

    @if(session('deleted_repo_id'))
    <div id="undo-toast" class="fixed bottom-5 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white px-6 py-4 rounded-lg shadow-xl flex items-center gap-6 z-50 min-w-[320px] transition-all duration-500">
        <div class="flex-grow">
            <p class="font-bold text-sm">{{ session('deleted_repo_name') }} が消去されました</p>
        </div>
        <form action="{{ route('repositories.restore', session('deleted_repo_id')) }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-blue-300 px-3 py-1.5 rounded text-xs font-bold transition-colors border border-slate-600">
                前の動作を取り消す
            </button>
        </form>
        <button onclick="closeToast()" class="text-slate-400 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    <script>
        setTimeout(function() { closeToast(); }, 5000);
        function closeToast() {
            const toast = document.getElementById('undo-toast');
            if(toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%, 20px)';
                setTimeout(() => toast.remove(), 500);
            }
        }
    </script>
    @endif

    <script>
        function toggleUserMenu() {
            document.getElementById('userMenu').classList.toggle('hidden');
        }

        function openModal() {
            document.getElementById('addRepoModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('addRepoModal').classList.add('hidden');
        }

        function toggleGithubForm() {
            const container = document.getElementById('github-token-form-container');
            if (container) {
                container.classList.toggle('hidden');
            }
        }

        function openDeleteModal(button) {
            const form = document.getElementById('delete-form');
            const title = document.getElementById('delete-modal-title');
            
            const actionUrl = button.getAttribute('data-url');
            const repoName = button.getAttribute('data-name');
            
            form.action = actionUrl;
            title.textContent = repoName + ' を削除しますか？';
            
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function openLogoutModal() {
            document.getElementById('logout-modal').classList.remove('hidden');
            document.getElementById('userMenu').classList.add('hidden'); // メニューを閉じる
        }

        function closeLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
        }
        
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = document.getElementById('userMenuButton');
            if (!button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>