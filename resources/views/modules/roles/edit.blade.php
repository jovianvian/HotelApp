<x-app-layout>
    <div class="card">
        <div class="card-header border-b border-[#E4E7EC] dark:border-strokedark pb-4 flex items-center justify-between sticky top-0 bg-white dark:bg-boxdark z-30">
            <div>
                <h2 class="page-title text-lg flex items-center gap-2">
                    <span class="p-2 rounded-lg bg-primary/10 text-primary">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 4C16.42 4 20 7.58 20 12C20 16.42 16.42 20 12 20C7.58 20 4 16.42 4 12C4 7.58 7.58 4 12 4ZM15 11H13V8C13 7.45 12.55 7 12 7C11.45 7 11 7.45 11 8V11H9C8.45 11 8 11.45 8 12C8 12.55 8.45 13 9 13H11V16C11 16.55 11.45 17 12 17C12.55 17 13 16.55 13 16V13H15C15.55 13 16 12.55 16 12C16 11.45 15.55 11 15 11Z"/>
                        </svg>
                    </span>
                    Atur Hak Akses: <span class="text-primary font-bold">{{ $role->nama_level }}</span>
                </h2>
                <p class="text-sm text-body dark:text-bodydark mt-1 ml-11">
                    Kelola permission yang diizinkan untuk role ini.
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.access-control.index') }}" class="btn-outline">
                    Kembali
                </a>
                <button type="submit" form="permission-form" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </div>

        <div class="p-6 bg-gray-50/50 dark:bg-boxdark-2/50">
            <form id="permission-form" action="{{ route('admin.access-control.update', ['access_control' => $role->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    @foreach($groupedPermissions as $category => $permissions)
                        @if($permissions->count() > 0)
                        <div class="bg-white dark:bg-boxdark rounded-lg border border-stroke dark:border-strokedark shadow-sm overflow-hidden group hover:border-primary/30 dark:hover:border-primary/30 transition-colors" x-data="{ allSelected: false }">
                            <div class="px-6 py-4 border-b border-stroke dark:border-strokedark bg-gray-50/50 dark:bg-meta-4/10 flex items-center justify-between">
                                <h3 class="text-md font-bold text-black dark:text-white flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    {{ $category }}
                                </h3>
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-primary hover:text-primary/80 font-medium select-none">
                                    <input type="checkbox" class="sr-only" @change="
                                        allSelected = $el.checked;
                                        $el.closest('.group').querySelectorAll('input[name=\'permissions[]\']').forEach(el => {
                                            el.checked = allSelected;
                                            el.dispatchEvent(new Event('change'));
                                        });
                                    ">
                                    <span x-text="allSelected ? 'Batal Pilih Semua' : 'Pilih Semua'">Pilih Semua</span>
                                </label>
                            </div>
                            
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($permissions as $permission)
                                <label class="relative flex items-center gap-6 p-4 rounded-lg border border-stroke dark:border-strokedark cursor-pointer hover:bg-gray-50 dark:hover:bg-meta-4 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/5 dark:has-[:checked]:bg-primary/10 group/item h-full">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                            class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out"
                                            {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                                    </div>
                                    <div class="text-sm">
                                        <span class="font-semibold text-black dark:text-white group-has-[:checked]/item:text-primary transition-colors">
                                            {{ $permission->deskripsi ?? ucwords(str_replace('_', ' ', $permission->nama_permission)) }}
                                        </span>
                                    </div>
                                    <div class="absolute inset-0 rounded-lg ring-1 ring-transparent group-has-[:checked]/item:ring-primary/20 pointer-events-none"></div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </form>
        </div>
        
        <div class="card-footer border-t border-[#E4E7EC] dark:border-strokedark px-6 py-4 bg-gray-50 dark:bg-meta-4/20 flex justify-end gap-3 rounded-b-sm">
            <a href="{{ route('admin.access-control.index') }}" class="btn-outline">
                Batal
            </a>
            <button type="submit" form="permission-form" class="btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </div>
</x-app-layout>
