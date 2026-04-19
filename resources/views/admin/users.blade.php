<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Apply dark mode immediately to prevent "flash"
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
        tailwind.config = { darkMode: 'class' }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex transition-colors duration-300">
    
    <!-- Left Sidebar -->
    <div class="w-64 bg-teal-800 dark:bg-teal-950 min-h-screen text-white flex flex-col transition-colors">
        <div class="p-4 font-bold text-xl border-b border-teal-700">Spa Admin</div>
        
        <nav class="mt-4">
            <a href="{{route('admin-dashboard')}}" class="block p-4 hover:bg-teal-700">Dashboard</a>
            <a href="{{route('admin.users.index')}}" class="block p-4 bg-teal-700">User Management</a>
            <a href="#" class="block p-4 hover:bg-teal-700">Appointments</a>
            <a href="{{ route('admin.services.index') }}" class="block p-4 hover:bg-teal-700">Services</a>
            <button onclick="openSettingsModal()" class="w-full text-left block p-4 hover:bg-teal-700 transition">Settings</button>
        </nav>

        <div class="absolute bottom-0 w-64 border-t border-teal-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full p-4 text-left hover:bg-teal-700 text-red-300">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">
        <div class="bg-white dark:bg-gray-800 dark:text-white rounded shadow p-6 transition-colors duration-300">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-teal-600">User Management</h1>
                <button onclick="openModal()" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700 transition">+ Create New User</button>
            </div>

            @if(session('success'))
               <div id="success-notification" 
                    class="fixed top-5 right-5 z-[100] transform transition-all duration-700 ease-out translate-x-full opacity-0
                            bg-white text-gray-800 border-gray-200 
                            dark:bg-gray-900 dark:text-white dark:border-teal-900
                            p-4 rounded-lg shadow-2xl border-l-4 border-l-teal-500 flex items-center gap-3">
                    
                    <div class="bg-teal-100 dark:bg-teal-900/50 p-1 rounded-full">
                        <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="mb-4 relative">
                <input type="text" id="searchInput" placeholder="Search users..." 
                    class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400"
                    autocomplete="off">
                <div id="searchSuggestions" class="absolute bg-white dark:bg-gray-700 border dark:border-gray-600 rounded shadow-lg w-full hidden z-10 dark:text-white"></div>
            </div>
            <!-- Users Table -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700">
                            <th class="border dark:border-gray-600 p-3 text-left">ID</th>
                            <th class="border dark:border-gray-600 p-3 text-left">Username</th>
                            <th class="border dark:border-gray-600 p-3 text-left">Name</th>
                            <th class="border dark:border-gray-600 p-3 text-left">Role</th>
                            <th class="border dark:border-gray-600 p-3 text-left">Created At</th>
                            <th class="border dark:border-gray-600 p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 user-row transition-colors">
                            <td class="border dark:border-gray-700 p-3">{{ $user->id }}</td>
                            
                            <td class="border dark:border-gray-700 p-3 font-medium">{{ $user->username }}</td>
                            
                            <td class="border dark:border-gray-700 p-3">{{ $user->first_name }} {{ $user->last_name }}</td>
                            
                            <td class="border dark:border-gray-700 p-3">
                                @foreach($user->roles as $role)
                                    <span class="bg-teal-100 dark:bg-teal-900 text-teal-800 dark:text-teal-200 px-2 py-1 rounded text-xs font-bold uppercase">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            
                            <td class="border dark:border-gray-700 p-3 text-sm">
                                {{ $user->created_at->format('Y-m-d') }}
                            </td>
                            
                            <td class="border dark:border-gray-700 p-3">
                                <div class="flex gap-2">
                                    <button onclick="openEditModal({{ $user->id }}, '{{ $user->username }}', '{{ $user->first_name }}', '{{ $user->last_name }}', '{{ $user->roles->first()->name ?? '' }}')" 
                                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm">
                                        Edit
                                    </button>
                                    <button onclick="confirmDelete({{ $user->id }}, '{{ $user->username }}')" 
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    <div id="createModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 dark:text-white rounded-lg p-6 w-full max-w-md shadow-xl transition-colors">
            <h2 class="text-2xl font-bold mb-4">Create New User</h2>
            
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                
                @if($errors->any())
                  <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                     </ul>
                  </div>
              @endif


                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Username</label>
                    <input type="text" name="username" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">First Name</label>
                    <input type="text" name="first_name" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Last Name</label>
                    <input type="text" name="last_name" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Password</label>
                    <input type="password" name="password" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Role</label>
                    <select name="role" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="receptionist">Receptionist</option>
                        <option value="staff">Staff</option>
                        <option value="customer">Customer</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded transition-colors
               hover:bg-gray-100 
               dark:border-gray-600 dark:hover:bg-gray-700 dark:text-white">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700">Create User</button>
                </div>
                
            </form>
        </div>
    </div>


    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 dark:text-white rounded-lg p-6 w-full max-w-sm text-center shadow-xl">
            <h2 class="text-xl font-bold mb-2">Are you sure?</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Delete user <span id="deleteUsername" class="font-semibold"></span>?</p>
            <p class="text-red-500 text-sm mb-4">This action cannot be undone.</p>
            
            <form id="deleteForm" action="" method="POST" class="flex justify-center gap-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 border rounded transition-colors
               hover:bg-gray-100 
               dark:border-gray-600 dark:hover:bg-gray-700 dark:text-white">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Yes, Delete</button>
            </form>
        </div>
    </div>

        <!-- Edit User Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 dark:text-white rounded-lg p-6 w-full max-w-md shadow-xl transition-colors">
            <h2 class="text-2xl font-bold mb-4">Edit User</h2>
            
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Username</label>
                    <input type="text" id="editUsername" name="username" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">First Name</label>
                    <input type="text" id="editFirstName" name="first_name" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Last Name</label>
                    <input type="text" id="editLastName" name="last_name" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Role</label>
                    <select id="editRole" name="role" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" required>
                        <option value="admin">Admin</option>
                        <option value="receptionist">Receptionist</option>
                        <option value="staff">Staff</option>
                        <option value="customer">Customer</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded transition-colors
               hover:bg-gray-100 
               dark:border-gray-600 dark:hover:bg-gray-700 dark:text-white">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update User</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('createModal').classList.remove('hidden');
            document.getElementById('createModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('createModal').classList.add('hidden');
            document.getElementById('createModal').classList.remove('flex');
        }

        function confirmDelete(userId, username) {
            document.getElementById('deleteUsername').textContent = username;
            document.getElementById('deleteForm').action = '/admin/users/' + userId;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        function openEditModal(id, username, firstName, lastName, role) {
            document.getElementById('editForm').action = '/admin/users/' + id;
            document.getElementById('editUsername').value = username;
            document.getElementById('editFirstName').value = firstName;
            document.getElementById('editLastName').value = lastName;
            document.getElementById('editRole').value = role; // pre-select role
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }


        // Close modals when clicking outside
        window.onclick = function(event) {
            const createModal = document.getElementById('createModal');
            const deleteModal = document.getElementById('deleteModal');
            const editModal = document.getElementById('editModal');
            const settingsModal = document.getElementById('settingsModal');

            if (event.target === createModal) closeModal();
            if (event.target === deleteModal) closeDeleteModal();
            if (event.target === editModal) closeEditModal();
            if (event.target === settingsModal) closeSettingsModal();
        modalIds.forEach(id => {
            const modal = document.getElementById(id);
            // If user clicks the dark background (the modal wrapper), close it
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
        }
        const searchInput = document.getElementById('searchInput');
        const suggestions = document.getElementById('searchSuggestions');
        const tableBody = document.querySelector('tbody'); 
        const allRows = tableBody.querySelectorAll('tr.user-row');

        const noResultsRow = document.createElement('tr');
        noResultsRow.id = 'noResults';
        noResultsRow.innerHTML = '<td colspan="6" class="border p-3 text-center text-gray-500">No users found</td>';
        noResultsRow.style.display = 'none';
        tableBody.appendChild(noResultsRow);

        // Build user data from existing table rows
        function getUsersFromTable() {
            const users = [];
            allRows.forEach(row => {
                users.push({
                    id: row.cells[0].textContent.trim(),
                    username: row.cells[1].textContent.trim(),
                    name: row.cells[2].textContent.trim()
                });
            });
            return users;
        }

        // Search on input - filter from existing table data
        searchInput.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            
            if (query.length < 1) {
                suggestions.classList.add('hidden');
                resetTable();
                return;
            }
            
            const users = getUsersFromTable();
            const matches = users.filter(u => 
                u.username.toLowerCase().includes(query) || 
                u.name.toLowerCase().includes(query)
            );
            
            // Show suggestions
            suggestions.innerHTML = '';
            if (matches.length === 0) {
                const div = document.createElement('div');
                div.className = 'p-2 text-gray-500';
                div.textContent = 'No users found';
                suggestions.appendChild(div);
            } else {
                matches.forEach(user => {
                    const div = document.createElement('div');
                    div.className = 'p-2 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer border-b last:border-b-0 dark:border-gray-600';
                    div.textContent = `${user.username} - ${user.name}`;
                    div.onclick = function() {
                        searchInput.value = user.username;
                        suggestions.classList.add('hidden');
                        filterTable(user.username);
                    };
                    suggestions.appendChild(div);
                });
            }
            suggestions.classList.remove('hidden');
            
            // Also filter table in real-time
            filterTable(query);
        });

        // Handle Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                suggestions.classList.add('hidden');
                filterTable(this.value);
            }
        });

        function filterTable(searchTerm) {
            const term = searchTerm.toLowerCase().trim();
            let visibleCount = 0;
            allRows.forEach(row => {
                const username = row.cells[1].textContent.toLowerCase().trim();
                const name = row.cells[2].textContent.toLowerCase().trim();
                const match = username.includes(term) || name.includes(term);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });
            document.getElementById('noResults').style.display = visibleCount === 0 ? '' : 'none';
        }

        function resetTable() {
            allRows.forEach(row => {
                row.style.display = '';
            });
        }

        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
                suggestions.classList.add('hidden');
            }
        });

        let snapshot = localStorage.getItem('darkMode') || 'disabled';

        function openSettingsModal() {
            // Take a snapshot of the CURRENT state before the user starts toggling
            snapshot = document.documentElement.classList.contains('dark') ? 'enabled' : 'disabled';
            
            const modal = document.getElementById('settingsModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            updateToggleUI();
        }

        let originalDarkModeState = 'disabled';

        function closeSettingsModal() {
            // If they cancel, revert the UI to the snapshot we took at the start
            if (snapshot === 'enabled') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            const modal = document.getElementById('settingsModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            updateToggleUI();
        }

        // Night Mode logic
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            updateToggleUI();
        }

        function saveSettings() {
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
        // Your form will then submit to the server
        }

        function updateToggleUI() {
            const isDark = document.documentElement.classList.contains('dark');
            const circle = document.getElementById('toggleCircle');
            if (circle) {
                circle.style.transform = isDark ? 'translateX(24px)' : 'translateX(0px)';
            }
        }

        // Ensure the toggle UI is correct on load
        window.addEventListener('DOMContentLoaded', updateToggleUI);

        // Update window.onclick to also close the settings modal
        const originalOnClick = window.onclick;
        window.onclick = function(event) {
            if (originalOnClick) originalOnClick(event);
            if (event.target.id === 'settingsModal') closeSettingsModal();
        }

        window.addEventListener('load', function() {
        const notification = document.getElementById('success-notification');
            
            if (notification) {
                // Step 1: Small delay to let the browser breathe, then SLIDE IN
                setTimeout(() => {
                    notification.classList.remove('translate-x-full', 'opacity-0');
                    notification.classList.add('translate-x-0', 'opacity-100');
                }, 100);

                // Step 2: Wait 3 seconds, then SLIDE OUT
                setTimeout(() => {
                    notification.classList.remove('translate-x-0', 'opacity-100');
                    notification.classList.add('translate-x-full', 'opacity-0');
                    
                    // Step 3: Remove from the page entirely after it finishes sliding
                    setTimeout(() => {
                        notification.remove();
                    }, 700); 
                }, 3100); // 3 seconds + the initial 100ms delay
            }
        });

        function saveSettingsState() {
            // Check if the 'dark' class is currently on the HTML tag
            const isDarkNow = document.documentElement.classList.contains('dark');
            
            // Update localStorage so the setting persists after the page reloads
            localStorage.setItem('darkMode', isDarkNow ? 'enabled' : 'disabled');
        }
    </script>

    <div id="settingsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 dark:text-white rounded-lg p-6 w-full max-w-md shadow-xl">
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
                    <label class="block mb-1 font-semibold dark:text-gray-200">First Name</label>
                    <input type="text" name="first_name" value="{{ auth()->user()->first_name }}" class="w-full border rounded p-2 dark:bg-gray-700 dark:border-gray-600" required>
                </div>
                <div class="mb-6">
                    <label class="block mb-1 font-semibold dark:text-gray-200">Last Name</label>
                    <input type="text" name="last_name" value="{{ auth()->user()->last_name }}" class="w-full border rounded p-2 dark:bg-gray-700 dark:border-gray-600" required>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeSettingsModal()" class="px-4 py-2 border rounded hover:bg-gray-100 dark:hover:bg-gray-700">Cancel</button>
                    <button type="submit" onclick="saveSettingsState()" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>