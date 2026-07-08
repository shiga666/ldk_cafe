@extends('layouts.dashboard')

@section('content')
<div x-data="{
    showAddModal: false,
    showEditModal: false,
    selectedUser: {},
    openEditModal(user) {
        this.selectedUser = {...user};
        this.selectedUser.password = ''; // Clear password field for security
        this.showEditModal = true;
    }
}">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
            <p class="text-gray-500">Manage cafe staff accounts (superadmin, cashiers, chefs) and customer members.</p>
        </div>
        <button @click="showAddModal = true" class="bg-orange-500 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100 flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Register User
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 rounded-xl font-bold border border-green-100 flex items-center">
        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 text-red-800 rounded-xl font-bold border border-red-100">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">User</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Joined Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="font-bold text-gray-800">{{ $user->name }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600 font-semibold">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                            {{ $user->role == 'superadmin' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $user->role == 'cashier' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $user->role == 'chef' ? 'bg-amber-100 text-amber-700' : '' }}
                            {{ $user->role == 'member' ? 'bg-gray-100 text-gray-700' : '' }}
                        ">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-400 font-semibold">
                        {{ $user->created_at ? $user->created_at->format('d M Y') : 'Google Auth' }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <button @click="openEditModal({{ $user->toJson() }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition">
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                            @if($user->id !== auth()->id())
                            <form action="/dashboard/users/{{ $user->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400 px-2 font-semibold">Active Self</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-12 text-center text-gray-400">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Add User Modal -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.away="showAddModal = false">
        <div class="bg-white rounded-[2rem] w-full max-w-md p-8 shadow-2xl overflow-y-auto max-h-[90vh] border border-gray-100" @click.stop>
            <div class="flex justify-between items-center pb-4 border-b">
                <h3 class="text-2xl font-bold text-gray-800">Register New User</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            
            <form action="/dashboard/users" method="POST" class="space-y-6 pt-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required minlength="6" placeholder="Min 6 characters" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Role</label>
                    <select name="role" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition bg-white">
                        <option value="member">Member (Customer)</option>
                        <option value="cashier">Cashier</option>
                        <option value="chef">Chef</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-3 border-t pt-6">
                    <button type="button" @click="showAddModal = false" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" class="px-6 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">Create User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.away="showEditModal = false">
        <div class="bg-white rounded-[2rem] w-full max-w-md p-8 shadow-2xl overflow-y-auto max-h-[90vh] border border-gray-100" @click.stop>
            <div class="flex justify-between items-center pb-4 border-b">
                <h3 class="text-2xl font-bold text-gray-800">Edit User Profile</h3>
                <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            
            <form :action="'/dashboard/users/' + selectedUser.id + '/update'" method="POST" class="space-y-6 pt-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" x-model="selectedUser.name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" x-model="selectedUser.email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password (Leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="New password (optional)" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Role</label>
                    <select name="role" x-model="selectedUser.role" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 outline-none transition bg-white">
                        <option value="member">Member (Customer)</option>
                        <option value="cashier">Cashier</option>
                        <option value="chef">Chef</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-3 border-t pt-6">
                    <button type="button" @click="showEditModal = false" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" class="px-6 py-3 bg-orange-500 text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-100">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
