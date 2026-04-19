@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded shadow p-6 transition-colors duration-300">
    <h1 class="text-3xl font-bold text-teal-600 dark:text-teal-400">Admin Dashboard</h1>
    <p class="mt-2 text-gray-600 dark:text-gray-300">Welcome, {{ auth()->user()->first_name }}! You have full access.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <a href="{{ route('admin.users.index') }}" class="p-4 bg-teal-50 dark:bg-gray-700/50 border border-transparent dark:border-gray-600 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition cursor-pointer">
            <h2 class="font-semibold text-teal-800 dark:text-teal-300">User Management</h2>
            <p class="text-sm text-gray-700 dark:text-gray-400">Create, edit, and delete user accounts.</p>
        </a>

        <a href="{{ route('admin.schedule.management') }}" class="p-4 bg-teal-50 dark:bg-gray-700/50 border border-transparent dark:border-gray-600 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition cursor-pointer">
            <h2 class="font-semibold text-teal-800 dark:text-teal-300">Schedule Management</h2>
            <p class="text-sm text-gray-700 dark:text-gray-400">Manage staff schedules and receptionist permissions.</p>
        </a>

        <div onclick="openSettingsModal()" class="p-4 bg-teal-50 dark:bg-gray-700/50 border border-transparent dark:border-gray-600 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition cursor-pointer">
            <h2 class="font-semibold text-teal-800 dark:text-teal-300">System Settings</h2>
            <p class="text-sm text-gray-700 dark:text-gray-400">Night mode and profile settings.</p>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div id="settingsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 dark:text-white rounded-lg p-6 w-full max-w-md shadow-xl transition-colors">
        <h2 class="text-2xl font-bold mb-4">Settings</h2>
        
        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded mb-6">
            <span class="font-medium">Night Mode</span>
            <button onclick="toggleDarkMode()" id="darkToggle" class="w-12 h-6 bg-gray-300 dark:bg-teal-600 rounded-full relative transition-colors">
                <div id="toggleCircle" class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-all duration-300 shadow"></div>
            </button>
        </div>

        <hr class="mb-6 dark:border-gray-600">

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">First Name</label>
                <input type="text" name="first_name" value="{{ auth()->user()->first_name }}" class="w-full border rounded p-2 dark:bg-gray-700 dark:border-gray-600" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Last Name</label>
                <input type="text" name="last_name" value="{{ auth()->user()->last_name }}" class="w-full border rounded p-2 dark:bg-gray-700 dark:border-gray-600" required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeSettingsModal()" class="px-4 py-2 border rounded hover:bg-gray-100 dark:hover:bg-gray-700">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Only modal-specific functions needed
    function openSettingsModal() {
        document.getElementById('settingsModal').classList.remove('hidden');
        document.getElementById('settingsModal').classList.add('flex');
        // Sync with current dark mode state
        const isDark = document.documentElement.classList.contains('dark');
        const circle = document.getElementById('toggleCircle');
        if (circle) {
            circle.style.transform = isDark ? 'translateX(24px)' : 'translateX(0px)';
        }
    }

    function closeSettingsModal() {
        document.getElementById('settingsModal').classList.add('hidden');
        document.getElementById('settingsModal').classList.remove('flex');
    }

    window.onclick = function(e) {
        if (e.target.id === 'settingsModal') closeSettingsModal();
    }
</script>
@endsection