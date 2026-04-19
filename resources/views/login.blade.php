<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, post-check=0, pre-check=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Spa Alexandria | Member Sanctuary</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@200;300;400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: { 50: '#f8faf9', 100: '#f0f4f1', 200: '#e1e9e3', 600: '#7c9684', 800: '#4a5d50' },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8faf9; }
        .serif { font-family: 'Cormorant Garamond', serif; }
        
        .fade-in {
            animation: fadeIn 1.2s ease-in-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom checkbox style */
        .custom-checkbox:checked {
            background-color: #4a5d50;
            border-color: #4a5d50;
        }
    </style>
</head>
<body class="min-h-screen flex overflow-hidden">

    <div class="hidden lg:flex w-1/2 bg-sage-200 relative items-center justify-center p-20 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-white/40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-64 h-64 bg-sage-600/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 text-center fade-in">
            <h1 class="text-7xl serif italic text-sage-800 mb-6 leading-tight">Revitalize<br>Your Essence</h1>
            <p class="text-sage-600 tracking-[0.3em] uppercase text-xs font-light">The Alexandria Experience</p>
            
            <div class="mt-12 opacity-30">
                <svg class="w-24 h-24 mx-auto text-sage-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="0.5" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                    <path stroke-width="0.5" d="M12 6v12M6 12h12M8.5 8.5l7 7M15.5 8.5l-7 7"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-24 bg-white relative">
        <div class="max-w-md w-full fade-in" style="animation-delay: 0.2s;">
            
            <header class="mb-12">
                <h2 class="text-5xl serif text-sage-800 mb-2">Welcome Back</h2>
                <p class="text-sage-500 font-light text-sm tracking-wide">Please enter your details to enter the sanctuary.</p>
            </header>

            @if($errors->any())
                <div class="mb-8 p-4 bg-sage-50 border-l border-sage-200 text-sage-600 text-xs italic">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] uppercase tracking-[0.2em] text-sage-600 font-bold">Username</label>
                    <input type="text" name="username" 
                        class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-colors duration-500 bg-transparent placeholder-sage-200 text-sage-800" 
                        placeholder="e.g. allan_mari"
                        required>
                </div>

                <div class="space-y-2 relative">
                    <label class="text-[10px] uppercase tracking-[0.2em] text-sage-600 font-bold">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" 
                            class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-colors duration-500 bg-transparent placeholder-sage-200 pr-10" 
                            placeholder="••••••••"
                            required>
                        <button type="button" onclick="togglePassword()" class="absolute right-0 top-3 text-sage-300 hover:text-sage-600 transition-colors">
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center pt-2">
                    <input type="checkbox" name="remember" id="remember" 
                           class="custom-checkbox h-4 w-4 border-sage-200 rounded text-sage-800 focus:ring-sage-600 transition duration-200 cursor-pointer">
                    <label for="remember" class="ml-2 text-[10px] uppercase tracking-widest text-sage-400 font-medium cursor-pointer select-none">
                        Remember my sanctuary
                    </label>
                </div>

                <button type="submit" 
                    class="w-full bg-sage-800 text-white py-5 rounded-sm hover:bg-sage-600 transition-all duration-700 uppercase text-[10px] font-bold tracking-[0.4em] shadow-sm hover:shadow-xl transform hover:-translate-y-1 mt-4">
                    Enter Sanctuary
                </button>
            </form>

            <footer class="mt-20 pt-8 border-t border-sage-100 flex items-center justify-between">
                <div>
                    <p class="text-sage-400 text-[10px] uppercase tracking-widest mb-1">New to Alexandria?</p>
                    <a href="{{ url('/register') }}" class="serif text-xl italic text-sage-700 hover:text-sage-500 transition-colors">
                        Create an Account
                    </a>
                </div>
                <div class="text-sage-200">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12z"/></svg>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />';
            } else {
                passwordField.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }
    </script>
</body>
</html>