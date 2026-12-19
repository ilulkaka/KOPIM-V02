<?php

namespace App\Http\Controllers;

use App\Models\POOutModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');
        $stats = [
            'trx_anggota' => 0,
            'trx_umum' => 0,
            'trx_total' => 0,
            'trx_count' => 0,
            'po_open' => 0,
            'anggota_aktif' => 0,
            'master_item' => 0,
        ];

        try {
            $trxStats = DB::table('tb_trx_belanja')
                ->where('tgl_trx', $today)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN kategori = 'Anggota' THEN nominal ELSE 0 END), 0) as anggota,
                    COALESCE(SUM(CASE WHEN kategori = 'Umum' THEN nominal ELSE 0 END), 0) as umum,
                    COALESCE(SUM(nominal), 0) as total,
                    COUNT(*) as jumlah
                ")
                ->first();

            $stats['trx_anggota'] = (int) ($trxStats->anggota ?? 0);
            $stats['trx_umum'] = (int) ($trxStats->umum ?? 0);
            $stats['trx_total'] = (int) ($trxStats->total ?? 0);
            $stats['trx_count'] = (int) ($trxStats->jumlah ?? 0);
            $stats['po_open'] = DB::table('tb_po')->where('status_po', 'Open')->count();
            $stats['anggota_aktif'] = DB::table('tb_anggota')->where('status', 'Aktif')->count();
            $stats['master_item'] = DB::table('tb_master_po')->count();
        } catch (\Throwable $e) {
            // Keep default zero stats if database is unavailable
        }

        return view('dashboard', ['stats' => $stats]);
    }

    public function trxFrm()
    {
        return view('transaksi.trx_frm');
    }

    public function masterItem()
    {
        return view('b2b.master_item');
    }

    public function purchaseOrder()
    {
        return view('b2b.purchase_order');
    }

    public function poOpen()
    {
        $chat_id = DB::table('tb_anggota')
            ->select('chat_id', 'nama')
            ->whereNotNull('chat_id')
            ->where('chat_id', '!=', '')
            ->orderBy('nama')
            ->get();

        return view('b2b.po_open', ['chat_id' => $chat_id]);
    }

    public function cetakSj($noDok)
    {
        $datas = POOutModel::where('no_dokumen', $noDok)->get();
        if ($datas->isEmpty()) {
            return abort(404, 'Data tidak ditemukan');
        }

        $pdf = Pdf::loadView('b2b.pdf_sj', ['datas' => $datas])->setPaper('A4', 'portrait');

        return $pdf->stream('Surat-Jalan-'.$noDok.'.pdf');
    }

    public function cetakInv($noDok)
    {
        $datas = POOutModel::where('no_dokumen', $noDok)->get();
        if ($datas->isEmpty()) {
            return abort(404, 'Data tidak ditemukan');
        }

        $pdf = Pdf::loadView('b2b.pdf_inv', ['datas' => $datas])->setPaper('A4', 'portrait');

        return $pdf->stream('Invoice-'.$noDok.'.pdf');
    }

    public function listAnggota()
    {
        $anggota = DB::table('tb_anggota')
            ->select('id_anggota', 'no_barcode', 'nik', 'nama')
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('anggota.list_anggota', ['anggota' => $anggota]);
    }

    public function listStockBarang()
    {
        return view('report.list_stock_barang');
    }

    public function invSj()
    {
        return view('b2b.list_inv_sj');
    }
}
