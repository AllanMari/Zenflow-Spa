
        <div class="p-4 border-t border-teal-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left hover:bg-teal-700 text-red-300 transition">Logout</button>
            </form>
        </div>
    </div>
