<?php

namespace App\Http\Controllers;

use App\Models\MasterPOModel;
use App\Models\OutModel;
use App\Models\POModel;
use App\Models\POOutModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class B2BController extends Controller
{
    private ?string $botToken;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
    }

    public function listMasterItem(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $recordsTotal = DB::table('tb_master_po')->count();

        $query = DB::table('tb_master_po');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q
                    ->where('item_cd', 'like', '%'.$search.'%')
                    ->orWhere('nama', 'like', '%'.$search.'%')
                    ->orWhere('spesifikasi', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $query)->count();
        $datas = $query
            ->orderBy('item_cd', 'asc')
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

    public function addMasterItem(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator'])) {
            return [
                'message' => 'Akses ditolak.',
                'success' => false,
            ];
        }

        $itemCd = Str::upper(trim((string) $request->tmpo_itemCd));
        if ($itemCd === '') {
            return [
                'message' => 'Item Cd wajib diisi.',
                'success' => false,
            ];
        }

        $cek = DB::table('tb_master_po')
            ->where('item_cd', $itemCd)
            ->exists();

        if ($cek) {
            return [
                'message' => 'Item Cd sudah ada.',
                'success' => false,
            ];
        }

        $harga = (int) str_replace([',', '.'], '', (string) $request->tmpo_harga);

        MasterPOModel::create([
            'id_master_po' => (string) Str::uuid(),
            'item_cd' => $itemCd,
            'nama' => $request->tmpo_nama,
            'spesifikasi' => $request->tmpo_spesifikasi,
            'satuan' => $request->tmpo_uom,
            'harga' => $harga,
        ]);

        return [
            'message' => 'Tambah data Master PO berhasil.',
            'success' => true,
        ];
    }

    public function edtMasterItem(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator'])) {
            return [
                'message' => 'Edit gagal, level tidak diperbolehkan.',
                'success' => false,
            ];
        }

        $findid = MasterPOModel::find($request->empo_id);
        if (! $findid) {
            return [
                'message' => 'Data item tidak ditemukan.',
                'success' => false,
            ];
        }

        $hargaRaw = $request->empo_harga !== null && $request->empo_harga !== ''
            ? $request->empo_harga
            : $request->empo_harga1;
        $harga = (int) str_replace([',', '.'], '', (string) $hargaRaw);

        $findid->nama = $request->empo_nama;
        $findid->spesifikasi = $request->empo_spesifikasi;
        $findid->harga = $harga;
        $findid->satuan = $request->empo_satuan;

        $findid->save();

        return [
            'message' => 'Edit Master PO berhasil.',
            'success' => true,
        ];
    }

    public function listAddPo(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $po_no = (string) $request->input('no_po', '');

        $baseQuery = DB::table('tb_po')->where('nomor_po', $po_no);
        $recordsTotal = (clone $baseQuery)->count();

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q
                    ->where('item_cd', 'like', '%'.$search.'%')
                    ->orWhere('nomor_po', 'like', '%'.$search.'%')
                    ->orWhere('nama', 'like', '%'.$search.'%')
                    ->orWhere('spesifikasi', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();
        $datas = $baseQuery
            ->orderBy('updated_at', 'desc')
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

    public function getDataMasterItem($itemCd)
    {
        $getDatas = DB::table('tb_master_po')->where('item_cd', Str::upper(trim($itemCd)))->first();

        if (! $getDatas) {
            return [
                'success' => false,
                'message' => 'Item Cd tidak ada.',
            ];
        }

        return [
            'success' => true,
            'datas' => $getDatas,
        ];
    }

    public function addPo(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator'])) {
            return [
                'success' => false,
                'message' => 'Insert data gagal, akses ditolak.',
            ];
        }

        $harga = (int) str_replace(',', '', (string) $request->tdpo_harga);
        $qty = (float) $request->tdpo_qty;
        if ($qty <= 0) {
            return [
                'success' => false,
                'message' => 'Qty harus lebih besar dari 0.',
            ];
        }

        POModel::create([
            'id_po' => (string) Str::uuid(),
            'tgl_po' => date('Y-m-d'),
            'nomor_po' => trim((string) $request->tdpo_nopo),
            'item_cd' => Str::upper(trim((string) $request->tdpo_itemCd)),
            'nama' => $request->tdpo_nama,
            'spesifikasi' => $request->tdpo_spesifikasi,
            'qty' => $qty,
            'satuan' => $request->tdpo_satuan,
            'harga' => $harga,
            'nouki' => $request->tdpo_nouki,
            'status_po' => 'Open',
        ]);

        return [
            'success' => true,
            'message' => 'Insert data berhasil.',
        ];
    }

    public function listPoOpen(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $statusPO = in_array($request->input('statusPO'), ['Open', 'Closed'], true)
            ? $request->input('statusPO')
            : 'Open';
        $f_tgl = $request->input('f_tgl');

        $poOutSub = DB::table('tb_po_out')
            ->select(
                'id_po',
                DB::raw('SUM(qty_out) as qty_out'),
                DB::raw('MAX(tgl_kirim) as tgl_kirim')
            )
            ->groupBy('id_po');

        $stockSub = DB::table('v_stock')->select('item_cd', 'stock');
        $anggotaSub = DB::table('tb_anggota')->select('nama', 'chat_id');

        $query = DB::table('tb_po as a')
            ->leftJoinSub($poOutSub, 'b', 'a.id_po', '=', 'b.id_po')
            ->leftJoinSub($stockSub, 'c', 'a.item_cd', '=', 'c.item_cd')
            ->leftJoinSub($anggotaSub, 'd', 'a.send_to', '=', 'd.chat_id')
            ->where('a.status_po', $statusPO)
            ->select(
                'a.*',
                DB::raw('COALESCE(b.qty_out, 0) as qty_out'),
                DB::raw('(a.qty - COALESCE(b.qty_out, 0)) as temp_plan'),
                DB::raw('(a.qty * a.harga) as total'),
                'b.tgl_kirim',
                DB::raw('COALESCE(c.stock, 0) as stock'),
                'd.nama as chat_name'
            );

        if (! empty($f_tgl)) {
            if ($statusPO === 'Open') {
                $query->where('a.nouki', '<=', $f_tgl);
            } else {
                $query->where('b.tgl_kirim', '=', $f_tgl);
            }
        }

        $recordsTotal = (clone $query)->count();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q
                    ->where('a.item_cd', 'like', '%'.$search.'%')
                    ->orWhere('a.nomor_po', 'like', '%'.$search.'%')
                    ->orWhere('a.nama', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $query)->count();

        $direction = $statusPO === 'Open' ? 'asc' : 'desc';
        $datas = $query
            ->orderBy('a.nouki', $direction)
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

    public function getNoDokumen()
    {
        $lastDokNomor = POOutModel::orderBy('no_dokumen', 'desc')->value('no_dokumen');

        $bulan = date('m');
        $tahun = date('Y');

        if ($lastDokNomor) {
            $lastYear = substr((string) $lastDokNomor, 0, 4);
            if ($lastYear == $tahun) {
                $lastNumber = (int) substr((string) $lastDokNomor, -3);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
        } else {
            $nextNumber = 1;
        }

        $formattedNumber = str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        $newDokNomor = $tahun.$bulan.$formattedNumber;

        return response()->json([
            'success' => true,
            'last_dok_nomor' => $lastDokNomor,
            'new_dok_nomor' => $newDokNomor,
        ]);
    }

    public function updKirimPo(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $selectedIDs = $request->input('selectedIDs');
        $noDokumen = trim((string) $request->input('noDokumen'));

        if ($noDokumen === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nomor dokumen wajib diisi.',
            ]);
        }

        if (! is_array($selectedIDs) || count($selectedIDs) === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data yang dipilih.',
            ]);
        }

        try {
            DB::beginTransaction();

            $tglKirim = date('Y-m-d');
            $initialStockPerItem = [];
            $totalQtyPerItem = [];

            foreach ($selectedIDs as $item) {
                $id_po = $item['id'] ?? null;
                $plan_qty = (float) ($item['plan_qty'] ?? 0);

                if (! $id_po || $plan_qty <= 0) {
                    continue;
                }

                $poData = DB::table('tb_po')->where('id_po', $id_po)->first();
                if (! $poData) {
                    continue;
                }

                $alreadyOut = (float) DB::table('tb_po_out')->where('id_po', $id_po)->sum('qty_out');
                $sisa = (float) $poData->qty - ($alreadyOut + $plan_qty);

                if ($sisa < 0) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Plan qty melebihi sisa PO untuk item '.$poData->item_cd.'.',
                    ]);
                }

                if (! array_key_exists($poData->item_cd, $initialStockPerItem)) {
                    $initialStockPerItem[$poData->item_cd] = (float) (DB::table('v_stock')
                        ->where('item_cd', $poData->item_cd)
                        ->value('stock') ?? 0);
                }
                $currentStock = $initialStockPerItem[$poData->item_cd];

                if ($currentStock <= 0) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat memproses kirim! Stock item '.$poData->item_cd.' adalah 0.',
                    ]);
                }

                $totalQtyPerItem[$poData->item_cd] = ($totalQtyPerItem[$poData->item_cd] ?? 0) + $plan_qty;
                if ($totalQtyPerItem[$poData->item_cd] > $currentStock) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat memproses kirim! Plan Qty item '.$poData->item_cd.' ('.$totalQtyPerItem[$poData->item_cd].') lebih besar dari Stock ('.$currentStock.').',
                    ]);
                }

                POOutModel::create([
                    'id_po_out' => (string) Str::uuid(),
                    'id_po' => $poData->id_po,
                    'tgl_po' => $poData->tgl_po,
                    'nomor_po' => $poData->nomor_po,
                    'item_cd' => $poData->item_cd,
                    'nama' => $poData->nama,
                    'spesifikasi' => $poData->spesifikasi,
                    'qty_in' => $poData->qty,
                    'qty_out' => $plan_qty,
                    'satuan' => $poData->satuan,
                    'harga' => $poData->harga,
                    'total' => $plan_qty * $poData->harga,
                    'nouki' => $poData->nouki,
                    'no_dokumen' => $noDokumen,
                    'tgl_kirim' => $tglKirim,
                ]);

                OutModel::create([
                    'id_out' => (string) Str::uuid(),
                    'item_cd' => $poData->item_cd,
                    'tgl_out' => $tglKirim,
                    'qty_out' => $plan_qty,
                ]);

                if ($sisa <= 0) {
                    POModel::where('id_po', $id_po)->update([
                        'status_po' => 'Closed',
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dikirim.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pengiriman: '.$th->getMessage(),
            ], 500);
        }
    }

    public function krmPoTelegram(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $selectedIDs = $request->input('selectedIDs', []);
        if (! is_array($selectedIDs) || count($selectedIDs) === 0) {
            return response()->json([
                'message' => 'Tidak ada data yang dipilih.',
                'success' => false,
            ]);
        }

        $chatId = $request->input('chatId');
        if (empty($chatId)) {
            return response()->json([
                'message' => 'Chat ID tidak tersedia untuk anggota ini.',
                'success' => false,
            ]);
        }

        if (empty($this->botToken)) {
            return response()->json([
                'message' => 'Token bot Telegram belum dikonfigurasi.',
                'success' => false,
            ]);
        }

        $plan_qtys = array_column($selectedIDs, 'plan_qty', 'id');
        $id_pos = array_keys($plan_qtys);
        $datas = DB::table('tb_po')->whereIn('id_po', $id_pos)->get();

        $pesan = '';
        foreach ($datas as $item) {
            $qty = $plan_qtys[$item->id_po] ?? 0;
            $pesan .= '✅ '.e($item->nama).' '.e($item->spesifikasi).'  '.$qty.' '.e($item->satuan).'  '.e($item->nouki)."\n";
        }

        try {
            DB::beginTransaction();

            POModel::whereIn('id_po', $id_pos)->update([
                'send_to' => $chatId,
            ]);

            $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
            $response = Http::timeout(15)->post($url, [
                'chat_id' => $chatId,
                'text' => $pesan,
                'parse_mode' => 'HTML',
            ]);

            if (! $response->successful()) {
                DB::rollBack();

                return response()->json([
                    'message' => 'Gagal mengirim pesan Telegram.',
                    'success' => false,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Pesan Telegram berhasil dikirim.',
                'success' => true,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'message' => 'Transaksi gagal: '.$th->getMessage(),
                'success' => false,
            ]);
        }
    }

    public function listInvSj(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));

        $recordsTotal = POOutModel::select('no_dokumen', 'tgl_kirim')
            ->groupBy('no_dokumen', 'tgl_kirim')
            ->get()
            ->count();

        $query = POOutModel::select('tgl_kirim', 'no_dokumen')
            ->groupBy('no_dokumen', 'tgl_kirim');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q
                    ->where('tgl_kirim', 'like', '%'.$search.'%')
                    ->orWhere('no_dokumen', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $query)->get()->count();
        $datas = $query
            ->orderBy('no_dokumen', 'desc')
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
}
