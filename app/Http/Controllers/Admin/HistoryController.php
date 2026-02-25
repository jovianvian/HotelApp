<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\Fasilitas;
use App\Models\TipeKamar;
use App\Models\AuditLog;

class HistoryController extends Controller
{
    public function trash()
    {
        $deletedUsers = User::onlyTrashed()->with('role')->get();
        $deletedKamars = Kamar::onlyTrashed()->with('tipeKamar')->get();
        $deletedReservasis = Reservasi::onlyTrashed()->with('user')->get();
        $deletedFasilitas = Fasilitas::onlyTrashed()->get();
        $deletedTipeKamars = TipeKamar::onlyTrashed()->get();

        return view('admin.trash', compact('deletedUsers', 'deletedKamars', 'deletedReservasis', 'deletedFasilitas', 'deletedTipeKamars'));
    }

    public function restore($type, $id)
    {
        $model = null;
        if ($type == 'user') $model = User::onlyTrashed()->find($id);
        elseif ($type == 'kamar') $model = Kamar::onlyTrashed()->find($id);
        elseif ($type == 'reservasi') $model = Reservasi::onlyTrashed()->find($id);
        elseif ($type == 'fasilitas') $model = Fasilitas::onlyTrashed()->find($id);
        elseif ($type == 'tipe-kamar' || $type == 'tipe_kamar') $model = TipeKamar::onlyTrashed()->find($id);

        if ($model) {
            $model->restore();
            // AuditLogObserver will handle logging
            return back()->with('success', 'Data berhasil dikembalikan!');
        }
        return back()->with('error', 'Data tidak ditemukan.');
    }

    public function forceDelete($type, $id)
    {
        $model = null;
        if ($type == 'user') $model = User::onlyTrashed()->find($id);
        elseif ($type == 'kamar') $model = Kamar::onlyTrashed()->find($id);
        elseif ($type == 'reservasi') $model = Reservasi::onlyTrashed()->find($id);
        elseif ($type == 'fasilitas') $model = Fasilitas::onlyTrashed()->find($id);
        elseif ($type == 'tipe-kamar' || $type == 'tipe_kamar') $model = TipeKamar::onlyTrashed()->find($id);

        if ($model) {
            $model->forceDelete();
            // AuditLogObserver will handle logging
            return back()->with('success', 'Data dihapus permanen!');
        }
        return back()->with('error', 'Data tidak ditemukan.');
    }

    public function revertEdit($id)
    {
        return back()->with('error', 'Fitur Revert saat ini dinonaktifkan dengan sistem log baru.');
    }
    
    // Add History View method if needed, e.g. for a specific item
    public function showHistory($type, $id)
    {
        $histories = AuditLog::where('table_name', $type)
            ->where('record_id', $id)
            ->with('user')
            ->latest()
            ->get();
            
        return view('admin.history', compact('histories', 'type', 'id'));
    }
}
