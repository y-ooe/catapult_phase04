<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>リポジトリ詳細 - Debug Manual Generator</title>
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
                    {{-- 修正箇所: ユーザーメニュー（ドロップダウン）を追加 --}}
                    <div class="relative">
                        <button id="userMenuButton" class="flex items-center gap-2 text-sm text-slate-700 hover:text-slate-900" onclick="toggleUserMenu()">
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        {{-- ドロップダウンメニュー --}}
                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-slate-200 py-1 z-10">
                            <a href="{{ route('repositories.dashboard') }}" class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">リポジトリ一覧</a>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-blue-700 hover:bg-slate-50 font-bold">プロフィール情報</a>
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
                    
                <div class="pt-6 border-t border-slate-200">
                    <p class="mt-2 text-sm text-slate-500 text-center sm:text-left">
                        このリポジトリの方法書を作成する場合は下のボタンを押してください。
                    </p>
                    <button class="w-full sm:w-auto bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-bold text-lg shadow-sm flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <a href="{{ route('methodologies.create', $repository->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            方法書作成
                        </a>
                    </button>
                    
                </div>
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
        // 3秒後に自動で消える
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
        // 名称変更フォームの切り替え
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

        // 削除モーダルの制御
        function openDeleteModal() {
            document.getElementById('delete-modal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        // 修正箇所: ユーザーメニューの制御を追加
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            const button = document.getElementById('userMenuButton');
            
            if (menu && button && !button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>