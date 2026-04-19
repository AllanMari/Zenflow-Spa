<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, post-check=0, pre-check=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Spa Alexandria | Begin Your Journey</title>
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
        
        /* Smooth scrolling for the whole page */
        html { scroll-behavior: smooth; }

        .fade-in {
            animation: fadeIn 1.2s ease-in-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom scrollbar for a cleaner look on PC */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f8faf9; }
        ::-webkit-scrollbar-thumb { background: #e1e9e3; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #7c9684; }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">

    <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 bg-sage-200 sticky top-0 h-screen items-center justify-center p-20 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-white/40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-64 h-64 bg-sage-600/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 text-center fade-in">
            <h1 class="text-6xl xl:text-7xl serif italic text-sage-800 mb-6 leading-tight">Embrace<br>Stillness</h1>
            <p class="text-sage-600 tracking-[0.3em] uppercase text-xs font-light">Join the Alexandria Community</p>
            
            <div class="mt-12 opacity-30">
                <svg class="w-20 h-20 mx-auto text-sage-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="0.5" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                    <path stroke-width="0.5" d="M12 6v12M6 12h12M8.5 8.5l7 7M15.5 8.5l-7 7"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-7/12 xl:w-1/2 flex items-center justify-center p-8 md:p-16 lg:p-24 bg-white min-h-screen">
        <div class="max-w-md w-full py-12">
            
            <header class="mb-12 fade-in">
                <h2 class="text-5xl serif text-sage-800 mb-4">Create Account</h2>
                <p class="text-sage-500 font-light text-sm tracking-wide leading-relaxed">Fill in the details below to secure your place in our sanctuary.</p>
            </header>

            @if($errors->any())
                <div class="mb-8 p-5 bg-sage-50 border-l-2 border-sage-200 text-sage-600 text-xs italic fade-in">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST" class="space-y-8 fade-in" style="animation-delay: 0.3s;">
                @csrf
                
                <div class="group">
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-sage-400 group-focus-within:text-sage-800 transition-colors font-bold mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}"
                        class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-all duration-500 bg-transparent placeholder-sage-100 text-sage-800" 
                        placeholder="Choose a unique username" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="group">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-sage-400 group-focus-within:text-sage-800 transition-colors font-bold mb-1">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                            class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-all duration-500 bg-transparent placeholder-sage-100 text-sage-800" 
                            placeholder="John" required>
                    </div>
                    <div class="group">
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-sage-400 group-focus-within:text-sage-800 transition-colors font-bold mb-1">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                            class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-all duration-500 bg-transparent placeholder-sage-100 text-sage-800" 
                            placeholder="Doe" required>
                    </div>
                </div>

                <div class="group">
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-sage-400 group-focus-within:text-sage-800 transition-colors font-bold mb-1">Password</label>
                    <input type="password" name="password" 
                        class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-all duration-500 bg-transparent placeholder-sage-100 text-sage-800" 
                        placeholder="••••••••" required>
                </div>

                <div class="group">
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-sage-400 group-focus-within:text-sage-800 transition-colors font-bold mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" 
                        class="w-full border-b border-sage-200 py-3 focus:outline-none focus:border-sage-800 transition-all duration-500 bg-transparent placeholder-sage-100 text-sage-800" 
                        placeholder="••••••••" required>
                </div>

                <button type="submit" 
                    class="w-full bg-sage-800 text-white py-6 rounded-sm hover:bg-sage-600 transition-all duration-700 uppercase text-[10px] font-bold tracking-[0.4em] shadow-sm hover:shadow-xl transform hover:-translate-y-1 mt-4">
                    Create Account
                </button>
            </form>

            <footer class="mt-20 pt-10 border-t border-sage-100 flex flex-col sm:flex-row items-center justify-between gap-6 fade-in" style="animation-delay: 0.5s;">
                <div class="text-center sm:text-left">
                    @auth
                        <a href="#" onclick="event.preventDefault(); document.getElementById('secure-logout-form').submit();" 
                        class="serif text-2xl italic text-sage-700 hover:text-sage-500 transition-colors">
                            Return to Sanctuary
                        </a>
                        <form id="secure-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                            <input type="hidden" name="secure" value="1">
                        </form>
                    @else
                        <p class="text-sage-400 text-[10px] uppercase tracking-widest mb-2">Already a member?</p>
                        <a href="{{ route('login', ['secure' => 1]) }}" class="serif text-2xl italic text-sage-700 hover:text-sage-500 transition-colors">
                            Return to Sanctuary
                        </a>
                    @endauth
                </div>
                <div class="text-sage-200 hidden sm:block">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12z"/>
                    </svg>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>