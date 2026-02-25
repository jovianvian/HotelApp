@extends('layouts.app')

@section('title', 'Inbox Notifikasi')

@section('content')
<div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">
            Inbox Notifikasi
        </h2>
    </div>

    <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="p-4 md:p-6 xl:p-9">
            <div class="flex flex-col gap-4">
                @forelse($notifications as $notification)
                    <div class="relative flex flex-col gap-2 rounded border border-stroke bg-gray-50 p-4 dark:border-strokedark dark:bg-meta-4 sm:flex-row sm:items-center sm:justify-between {{ $notification->read_at ? 'opacity-70' : 'border-l-4 border-l-primary' }}">
                        <div class="flex-1">
                            <h5 class="font-medium text-black dark:text-white">
                                {{ $notification->data['title'] }}
                            </h5>
                            <p class="text-sm text-gray-500">
                                {{ $notification->data['message'] }}
                            </p>
                            <span class="text-xs text-gray-400 mt-1 block">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            @if(isset($notification->data['link']))
                                <a href="{{ $notification->data['link'] }}" class="text-sm font-medium text-primary hover:underline">
                                    Lihat Detail
                                </a>
                            @endif
                            
                            @unless($notification->read_at)
                                <a href="{{ route('inbox.read', $notification->id) }}" class="text-sm text-gray-500 hover:text-black dark:hover:text-white">
                                    Tandai Dibaca
                                </a>
                            @endunless
                        </div>
                    </div>
                @empty
                    <div class="text-center p-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <p>Belum ada notifikasi baru.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection