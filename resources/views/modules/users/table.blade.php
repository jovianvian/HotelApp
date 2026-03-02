<div class="overflow-x-auto">
    <table class="table w-full">
        <thead>
            <tr>
                <th class="text-center" style="text-align: center;">Avatar</th>
                <th class="text-center" style="text-align: center;">Nama Lengkap</th>
                <th class="text-center" style="text-align: center;">Username</th>
                <th class="text-center" style="text-align: center;">Email</th>
                <th class="text-center" style="text-align: center;">Role</th>
                <th class="text-center" style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="text-center">
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="h-10 w-10 rounded-full object-cover mx-auto border border-gray-200">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center mx-auto text-gray-500 dark:text-gray-300 font-bold">
                            {{ substr($user->nama_lengkap, 0, 1) }}
                        </div>
                    @endif
                </td>
                <td class="text-center">
                    <h5 class="font-medium">{{ $user->nama_lengkap }}</h5>
                </td>
                <td class="text-center">
                    <p>{{ $user->username }}</p>
                </td>
                <td class="text-center">
                    <p>{{ $user->email }}</p>
                </td>
                <td class="text-center">
                    <span class="badge {{ $user->role->nama_level == 'Super Admin' ? 'badge-danger' : 'badge-primary' }}">
                        {{ $user->role->nama_level ?? '-' }}
                    </span>
                </td>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('user.edit')
                        <!-- Edit -->
                        <button @click="
                            editData = { 
                                id: {{ $user->id }}, 
                                name: '{{ addslashes($user->nama_lengkap) }}', 
                                username: '{{ $user->username }}', 
                                email: '{{ $user->email }}', 
                                role_id: '{{ $user->role_id }}' 
                            }; 
                            showEditModal = true;
                        " class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-primary transition-colors" title="Edit User">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>

                        <!-- Reset Password -->
                        <form action="{{ route('users.resetPassword', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset password user ini menjadi default (password123)?');" class="flex">
                            @csrf
                            @method('POST')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-yellow-500 hover:text-yellow-700 transition-colors" title="Reset Password">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </button>
                        </form>
                        @endcan

                        @can('user.delete')
                        <!-- Delete -->
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" class="flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-red-600 hover:text-red-800 transition-colors" title="Hapus User">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endcan

                        @if(Auth::user()->hasRole('Super Admin'))
                        <!-- History -->
                        <a href="{{ route('admin.history', ['type' => 'users', 'id' => $user->id]) }}" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors" title="Riwayat">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
            @if($users->isEmpty())
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">Belum ada user.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->appends(['q' => request('q')])->links() }}
</div>
