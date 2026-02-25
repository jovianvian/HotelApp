<x-app-layout>
    <div class="card">
        <div class="card-header border-b-0 pb-0 flex items-center justify-between">
            <h2 class="page-title text-lg">
                Hak Akses (Role & Permissions)
            </h2>
        </div>

        <div class="p-6">
            @if(session('success'))
            <div class="mb-4 rounded-[7px] border border-green-500 bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
            @endif

            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead>
                        <tr>
                            <th class="text-center" style="text-align: center;">Nama Role</th>
                            <th class="text-center" style="text-align: center;">Deskripsi</th>
                            <th class="text-center" style="text-align: center;">Jumlah User</th>
                            <th class="text-center" style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                        <tr>
                            <td class="font-medium text-black dark:text-white text-center">
                                {{ $role->nama_level }}
                            </td>
                            <td class="text-center">
                                {{ $role->deskripsi ?? '-' }}
                            </td>
                            <td class="text-center">
                                <span class="inline-flex rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                                    {{ $role->users_count }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.access-control.edit', $role->id) }}" class="btn-primary py-2 px-4 text-sm inline-flex items-center gap-2">
                                    <svg class="fill-current" width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.7071 10L15.3536 5.35355C15.5488 5.15829 15.5488 4.84171 15.3536 4.64645C15.1583 4.45118 14.8417 4.45118 14.6464 4.64645L10 9.29289L5.35355 4.64645C5.15829 4.45118 4.84171 4.45118 4.64645 4.64645C4.45118 4.84171 4.45118 5.15829 4.64645 5.35355L9.29289 10L4.64645 14.6464C4.45118 14.8417 4.45118 15.1583 4.64645 15.3536C4.84171 15.5488 5.15829 15.5488 5.35355 15.3536L10 10.7071L14.6464 15.3536C14.8417 15.5488 15.1583 15.5488 15.3536 14.6464L10.7071 10Z" fill="" transform="rotate(45 10 10)"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2 10C2 5.58172 5.58172 2 10 2C14.4183 2 18 5.58172 18 10C18 14.4183 14.4183 18 10 18C5.58172 18 2 14.4183 2 10ZM4 10C4 13.3137 6.68629 16 10 16C13.3137 16 16 13.3137 16 10C16 6.68629 13.3137 4 10 4C6.68629 4 4 6.68629 4 10Z" fill=""/>
                                    </svg>
                                    Atur Permission
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
