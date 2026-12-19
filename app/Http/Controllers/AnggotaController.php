<?php

namespace App\Http\Controllers;

use App\Models\AnggotaModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AnggotaController extends Controller
{
    public function listAnggota(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $recordsTotal = DB::table('tb_anggota')->count();

        $query = DB::table('tb_anggota');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q
                    ->where('no_barcode', 'like', '%'.$search.'%')
                    ->orWhere('nik', 'like', '%'.$search.'%')
                    ->orWhere('nama', 'like', '%'.$search.'%')
                    ->orWhere('alamat', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $query)->count();
        $datas = $query
            ->orderBy('no_barcode', 'asc')
            ->skip($start)
            ->take($length)
            ->get();

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $datas,
        ];
    }

    public function edtAnggota(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Pengurus'])) {
            return [
                'success' => false,
                'message' => 'Akses ditolak.',
            ];
        }

        $findid = AnggotaModel::find($request->ea_id_anggota);
        if (! $findid) {
            return [
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.',
            ];
        }

        $findid->nik = $request->ea_nik;
        $findid->nama = $request->ea_nama;
        $findid->no_ktp = $request->ea_noktp;
        $findid->no_telp = $request->ea_notelp;
        $findid->alamat = $request->ea_alamat;
        $findid->status = $request->ea_status;

        $findid->save();

        return [
            'message' => 'Edit data Anggota berhasil.',
            'success' => true,
        ];
    }

    public function addAnggota(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Pengurus'])) {
            return [
                'success' => false,
                'message' => 'Akses ditolak.',
            ];
        }

        $request->validate([
            'ta_nik' => 'required|string',
            'ta_nama' => 'required|string',
            'ta_noktp' => 'required|string',
            'ta_alamat' => 'required|string',
            'ta_notelp' => 'required|string',
        ]);

        $tahun = Carbon::now()->format('Ym');
        $maxBarcode = DB::table('tb_anggota')->max('no_barcode');

        if (empty($maxBarcode)) {
            $no_barcode = $tahun.'1001';
        } else {
            $lastSeq = (int) substr((string) $maxBarcode, -4);
            if ($lastSeq >= 9999 || $lastSeq <= 0) {
                $no_barcode = $tahun.'1001';
            } else {
                $no_barcode = $tahun.str_pad((string) ($lastSeq + 1), 4, '0', STR_PAD_LEFT);
            }
        }

        AnggotaModel::create([
            'id_anggota' => (string) Str::uuid(),
            'nama' => $request->ta_nama,
            'nik' => $request->ta_nik,
            'alamat' => $request->ta_alamat,
            'no_telp' => $request->ta_notelp,
            'no_ktp' => $request->ta_noktp,
            'status' => 'Aktif',
            'no_barcode' => $no_barcode,
        ]);

        return [
            'message' => 'Tambah Anggota berhasil.',
            'success' => true,
        ];
    }

    public function printQR(Request $request)
    {
        $pq_anggota = $request->input('pq_anggota', []);

        if (empty($pq_anggota) || ! is_array($pq_anggota)) {
            return redirect()->back()->with('alert', 'Pilih minimal satu anggota untuk mencetak QR.');
        }

        if (in_array('All', $pq_anggota, true)) {
            $anggota = DB::table('tb_anggota')
                ->select('id_anggota', 'nama', 'no_barcode')
                ->where('status', 'Aktif')
                ->orderBy('no_barcode')
                ->get();
        } else {
            $anggota = DB::table('tb_anggota')
                ->select('id_anggota', 'nama', 'no_barcode')
                ->whereIn('id_anggota', $pq_anggota)
                ->where('status', 'Aktif')
                ->orderBy('no_barcode')
                ->get();
        }

        $qrCodes = [];
        foreach ($anggota as $ang) {
            $qrCodes[] = QrCode::size(90)->generate('kopim.kopbm.com/'.$ang->id_anggota);
        }

        return view('anggota.print_qr', [
            'anggota' => $anggota,
            'qrCodes' => $qrCodes,
        ]);
    }
}
