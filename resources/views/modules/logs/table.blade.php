<div class="overflow-x-auto">
    <table class="table w-full">
        <thead>
            <tr>
                <th class="text-center" style="text-align: center;">Waktu</th>
                <th class="text-center" style="text-align: center;">User</th>
                <th class="text-center" style="text-align: center;">Aktivitas</th>
                <th class="text-center" style="text-align: center;">Data (New)</th>
                <th class="text-center" style="text-align: center;">Info Device</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td class="text-center">
                    <div class="font-medium">{{ $log->created_at->format('d M Y') }}</div>
                    <div class="text-xs text-muted">{{ $log->created_at->format('H:i:s') }}</div>
                </td>
                <td class="text-center">
                    <div class="flex flex-col items-center">
                        <div class="font-medium">{{ $log->user->nama_lengkap ?? 'System/Guest' }}</div>
                        <div class="text-xs text-muted">{{ $log->user->email ?? '-' }}</div>
                    </div>
                </td>
                <td class="text-center">
                    @php
                        $badgeClass = 'badge-secondary';
                        $action = strtoupper($log->action_type);
                        if ($action == 'LOGIN') {
                            $badgeClass = 'badge-success';
                        } else if ($action == 'LOGOUT') {
                            $badgeClass = 'badge-warning';
                        } else if ($action == 'CREATE') {
                            $badgeClass = 'badge-primary';
                        } else if ($action == 'DELETE' || $action == 'FORCE_DELETE') {
                            $badgeClass = 'badge-danger';
                        } else if ($action == 'UPDATE') {
                            $badgeClass = 'badge-warning';
                        } else if ($action == 'RESTORE') {
                            $badgeClass = 'badge-info';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $action }}
                    </span>
                    <div class="text-xs text-muted mt-1">Table: {{ $log->table_name }} #{{ $log->record_id }}</div>
                </td>
                <td class="text-center max-w-xs truncate" title="{{ json_encode($log->new_data) }}">
                    @if($log->new_data)
                        <code class="text-xs">{{ Str::limit(json_encode($log->new_data), 50) }}</code>
                    @else
                        <span class="text-muted text-xs">-</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="text-xs">
                        <div class="mb-1"><span class="text-muted">IP:</span> {{ $log->ip_address ?? '-' }}</div>
                        <div title="{{ $log->user_agent }}"><span class="text-muted">Agent:</span> {{ Str::limit($log->user_agent, 20) ?? '-' }}</div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-8 text-muted">
                    Tidak ada log aktivitas ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $logs->appends(['q' => request('q')])->links() }}
</div>
