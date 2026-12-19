<?php

namespace App\Http\Controllers;

use App\Models\InModel;
use App\Models\OutModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function listStockBarang(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $endDate = $request->input('endDate') ?: date('Y-m-d');

        $inSub = DB::table('tb_in')
            ->select('item_cd', DB::raw('SUM(qty_in) as qty_in'))
            ->where('tgl_in', '<=', $endDate)
            ->groupBy('item_cd');

        $outSub = DB::table('tb_out')
            ->select('item_cd', DB::raw('SUM(qty_out) as qty_out'))
            ->where('tgl_out', '<=', $endDate)
            ->groupBy('item_cd');

        $recordsTotal = DB::table('tb_master_po')->count();

        $query = DB::table('tb_master_po as a')
            ->leftJoinSub($inSub, 'b', 'b.item_cd', '=', 'a.item_cd')
            ->leftJoinSub($outSub, 'c', 'c.item_cd', '=', 'a.item_cd')
            ->select(
                'a.item_cd',
                'a.nama',
                'a.spesifikasi',
                DB::raw('COALESCE(b.qty_in, 0) as qty_in'),
                DB::raw('COALESCE(c.qty_out, 0) as qty_out'),
                DB::raw('(COALESCE(b.qty_in, 0) - COALESCE(c.qty_out, 0)) as stock')
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q
                    ->where('a.item_cd', 'like', '%'.$search.'%')
                    ->orWhere('a.nama', 'like', '%'.$search.'%')
                    ->orWhere('a.spesifikasi', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $query)->count();
        $datas = $query
            ->orderBy('a.item_cd', 'asc')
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

    public function addStockBarang(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Kasir'])) {
            return [
                'success' => false,
                'message' => 'Akses ditolak.',
            ];
        }

        $qty = (float) $request->input('ts_qty', 0);
        if ($qty <= 0) {
            return [
                'success' => false,
                'message' => 'Qty masuk harus lebih besar dari 0.',
            ];
        }

        InModel::create([
            'id_in' => (string) Str::uuid(),
            'item_cd' => $request->ts_kode,
            'tgl_in' => $request->ts_tglmsk,
            'qty_in' => $qty,
        ]);

        return [
            'message' => 'Tambah stock berhasil.',
            'success' => true,
        ];
    }

    public function kurangStockBarang(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Kasir'])) {
            return [
                'success' => false,
                'message' => 'Akses ditolak.',
            ];
        }

        $qty = (float) $request->input('ks_qty', 0);
        if ($qty <= 0) {
            return [
                'success' => false,
                'message' => 'Qty keluar harus lebih besar dari 0.',
            ];
        }

        $totalIn = (float) DB::table('tb_in')->where('item_cd', $request->ks_kode)->sum('qty_in');
        $totalOut = (float) DB::table('tb_out')->where('item_cd', $request->ks_kode)->sum('qty_out');
        $currentStock = $totalIn - $totalOut;

        if ($qty > $currentStock) {
            return [
                'message' => 'Qty out melebihi stock tersedia ('.$currentStock.').',
                'success' => false,
            ];
        }

        OutModel::create([
            'id_out' => (string) Str::uuid(),
            'item_cd' => $request->ks_kode,
            'tgl_out' => $request->ks_tglklr,
            'qty_out' => $qty,
        ]);

        return [
            'message' => 'Kurang stock berhasil.',
            'success' => true,
        ];
    }
}
