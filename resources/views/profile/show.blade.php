<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>プロフィール情報 - Debug Manual Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('repositories.dashboard') }}"
                        class="text-xl font-bold text-slate-900 hover:text-slate-700">
                        Debug Manual Generator
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <button id="userMenuButton"
                            class="flex items-center gap-2 text-sm text-slate-700 hover:text-slate-900 focus:outline-none"
                            onclick="toggleUserMenu()">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="userMenu"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-slate-200 py-1 z-10">
                            <a href="{{ route('repositories.dashboard') }}"
                                class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">リポジトリ一覧</a>
                            <a href="{{ route('profile.show') }}"
                                class="block px-4 py-2 text-sm text-slate-700 ">プロフィール情報</a>
                            <div class="border-t border-slate-200 my-1"></div>
                            <button type="button" onclick="document.getElementById('logout-form').submit();"
                                class="block w-full text-left px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">
                                ログアウト
                            </button>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative"
                role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">プロフィール情報</h2>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">メールアドレス</label>
                        <div class="text-slate-900">{{ $user->email }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">パスワード</label>
                        <div>
                            <button type="button" onclick="openPasswordModal()"
                                class="text-slate-600 hover:text-slate-900 border border-slate-900 bg-white px-4 py-2 rounded-md hover:bg-slate-50 transition-colors text-sm font-medium shadow-sm">
                                パスワード変更
                            </button>

                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">アカウント作成日</label>
                        <div class="text-slate-900">
                            {{ $user->created_at->format('Y年m月d日') }}
                        </div>
                    </div>


                </div>

                <hr class="border-slate-200">

                <div>
                    <h3 class="text-lg font-medium text-slate-900 mb-4">GitHub連携</h3>

                    @if ($user->github_token)
                        <div class="bg-white border border-slate-200 rounded-lg p-5 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="bg-slate-100 p-2 rounded-full">
                                    <svg class="w-8 h-8 text-slate-900" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm text-slate-500 mb-0.5">連携中のアカウント</div>
                                    <div class="text-lg font-bold text-slate-900 leading-none">
                                        {{ $user->github_username ?? 'Unknown User' }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                    連携済み
                                </span>
                                <button onclick="openTokenModal()"
                                    class="text-sm text-slate-600 hover:text-slate-900 border border-slate-300 bg-white px-3 py-1.5 rounded-md hover:bg-slate-50 transition-colors">
                                    設定変更
                                </button>
                            </div>
                        </div>
                    @else
                        <div
                            class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                            <div class="text-sm text-slate-600">
                                GitHubの機能を利用するにはGitHubトークンの登録が必要です。
                            </div>
                            <button onclick="openTokenModal()"
                                class="bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-800 transition-colors font-medium flex items-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                                </svg>
                                GitHubアカウント登録
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <div id="tokenModal"
        class="hidden fixed inset-0 bg-slate-900 bg-opacity-50 flex items-center justify-center p-4 z-50 transition-opacity">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-900">GitHub アカウント設定</h3>
                <button onclick="closeTokenModal()" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('profile.github.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="github_token" class="block text-sm font-medium text-slate-700 mb-1">GitHub Personal
                        access tokens (classic)</label>
                    <input type="password" name="github_token" id="github_token"
                        class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('github_token') border-red-500 ring-red-100 @enderror"
                        placeholder="ghp_..." value="{{ old('github_token') }}" required>

                    @error('github_token')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-slate-500">repoスコープの権限が必要です。</p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeTokenModal()"
                        class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-md hover:bg-slate-50 transition-colors font-medium">
                        キャンセル
                    </button>
                    <button type="submit"
                        class="flex-1 bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-800 transition-colors font-medium">
                        {{ $user->github_token ? '更新' : '登録' }}
                    </button>
                </div>
            </form>

            @if ($user->github_token)
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <form action="{{ route('profile.github.destroy') }}" method="POST"
                        onsubmit="return confirm('本当に連携を解除しますか？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full text-sm text-red-600 hover:text-red-700 hover:bg-red-50 py-2 rounded-md transition-colors">
                            連携を解除する
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    {{-- ログアウト確認モーダル --}}
    <div id="logout-modal"
        class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative p-8 border w-96 shadow-xl rounded-lg bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-slate-100 mb-4">
                    <svg class="h-6 w-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                </div>

                <h3 class="text-lg leading-6 font-bold text-gray-900">ログアウトしますか？</h3>

                <div class="flex gap-4 mt-6 justify-center">
                    <button onclick="closeLogoutModal()"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors border border-gray-300">
                        いいえ
                    </button>

                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg text-center leading-tight shadow-sm transition-colors">
                            はい
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- パスワード変更モーダル -->
    <div id="password-modal"
        class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">パスワード変更</h2>

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">現在のパスワード</label>
                    <input type="password" name="current_password" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">新しいパスワード</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">新しいパスワード（確認）</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2"
                        required>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closePasswordModal()" class="px-4 py-2 bg-gray-200 rounded">
                        キャンセル
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                        更新
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        // Modal functions
        function openTokenModal() {
            document.getElementById('tokenModal').classList.remove('hidden');
        }

        function closeTokenModal() {
            document.getElementById('tokenModal').classList.add('hidden');
        }

        function openLogoutModal() {
            document.getElementById('logout-modal').classList.remove('hidden');
            document.getElementById('userMenu').classList.add('hidden');
        }

        function closeLogoutModal() {
            document.getElementById('logout-modal').classList.add('hidden');
        }

        function openPasswordModal() {
            document.getElementById('password-modal').classList.remove('hidden');
        }

        function closePasswordModal() {
            document.getElementById('password-modal').classList.add('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = document.getElementById('userMenuButton');

            // Close user menu
            if (!button.contains(event.target) && !menu.contains(event.target) && !menu.classList.contains(
                    'hidden')) {
                menu.classList.add('hidden');
            }

            // Close modal on background click
            const modal = document.getElementById('tokenModal');
            if (event.target === modal) {
                closeTokenModal();
            }
        });

        @if ($errors->any())
            openTokenModal();
        @endif
    </script>
</body>

</html>
