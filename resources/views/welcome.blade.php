<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Manual Generator - Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Debug Manual Generator</h1>
            <p class="text-slate-600 mt-2">Automated debugging documentation for your PRs</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
            <!-- Tab Navigation -->
            <div class="flex border-b border-slate-200 mb-6">
                <button id="signinTab" class="flex-1 py-2 px-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600" onclick="switchTab('signin')">
                    Sign In
                </button>
                <button id="signupTab" class="flex-1 py-2 px-4 text-sm font-medium text-slate-600 border-b-2 border-transparent hover:text-slate-900" onclick="switchTab('signup')">
                    Sign Up
                </button>
            </div>

            <!-- Sign In Form -->
            <form id="signinForm" class="space-y-4" method="POST" action="{{ route('login') }}">
                @csrf
                <div>
                    <label for="signin-email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" id="signin-email" name="email" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="you@example.com" required>
                </div>
                <div>
                    <label for="signin-password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="signin-password" name="password" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="••••••••" required>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors font-medium">
                    Sign In
                </button>
                <a href="{{ route('password.request') }}" class="text-sm text-right text-blue-600 hover:underline cursor-pointer mt-2" onclick="alert('パスワードをリセットしますか？')">
                    Forgot your password?
                </a>
            </form>

            <!-- Sign Up Form -->
            <form id="signupForm" class="space-y-4 hidden" method="POST" action="{{ route('signup') }}">
                @csrf
                <div>
                    <label for="signup-email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" id="signup-email" name="email" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="you@example.com" required>
                </div>
                <div>
                    <label for="signup-password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="signup-password" name="password" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="••••••••" required>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors font-medium">
                    Create Account
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-slate-600 mt-4">
            By continuing, you agree to our Terms of Service and Privacy Policy.
        </p>
    </div>

    <script>
        function switchTab(tab) {
            const signinTab = document.getElementById('signinTab');
            const signupTab = document.getElementById('signupTab');
            const signinForm = document.getElementById('signinForm');
            const signupForm = document.getElementById('signupForm');

            if (tab === 'signin') {
                signinTab.className = 'flex-1 py-2 px-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600';
                signupTab.className = 'flex-1 py-2 px-4 text-sm font-medium text-slate-600 border-b-2 border-transparent hover:text-slate-900';
                signinForm.classList.remove('hidden');
                signupForm.classList.add('hidden');
            } else {
                signupTab.className = 'flex-1 py-2 px-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600';
                signinTab.className = 'flex-1 py-2 px-4 text-sm font-medium text-slate-600 border-b-2 border-transparent hover:text-slate-900';
                signupForm.classList.remove('hidden');
                signinForm.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
