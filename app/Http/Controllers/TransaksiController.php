<?php

namespace App\Http\Controllers;

use App\Models\TransaksiModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TransaksiController extends Controller
{
    private ?string $botToken;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
    }

    public function getBarcode(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Kasir'])) {
            return [
                'success' => false,
                'message' => 'Akses ditolak.',
            ];
        }

        $no_barcode1 = trim((string) $request->input('no_barcode', ''));
        if (strlen($no_barcode1) < 16) {
            return [
                'message' => 'Barcode salah.',
                'success' => false,
            ];
        }

        $lastSlash = strrchr($no_barcode1, '/');
        $no_barcode = $lastSlash !== false ? substr($lastSlash, 1) : $no_barcode1;

        $anggota = DB::table('tb_anggota')
            ->select('id_anggota', 'no_barcode', 'nik', 'nama')
            ->where('id_anggota', $no_barcode)
            ->where('status', 'Aktif')
            ->first();

        if (! $anggota) {
            return [
                'message' => 'Data anggota tidak ditemukan atau tidak aktif.',
                'success' => false,
            ];
        }

        return [
            'message' => 'success',
            'success' => true,
            'nama' => $anggota->nama,
            'nik' => $anggota->nik,
        ];
    }

    public function insTransaksi(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Kasir', 'Pengurus'])) {
            return response()->json([
                'message' => 'Akses ditolak.',
                'success' => false,
            ], 403);
        }

        $nominal = (int) str_replace([',', '.'], '', (string) $request->trx_nominal);
        if ($nominal <= 0) {
            return response()->json([
                'message' => 'Nominal harus lebih besar dari 0.',
                'success' => false,
            ], 422);
        }

        $rawBarcode = trim((string) $request->trx_no_barcode);
        $lastSlash = strrchr($rawBarcode, '/');
        $id_anggota = $lastSlash !== false ? substr($lastSlash, 1) : $rawBarcode;

        $anggota = DB::table('tb_anggota')
            ->select('id_anggota', 'no_barcode', 'nik', 'nama', 'no_telp', 'chat_id')
            ->where('id_anggota', $id_anggota)
            ->where('status', 'Aktif')
            ->first();

        if (! $anggota) {
            return response()->json([
                'message' => 'Data anggota tidak ditemukan atau status tidak aktif.',
                'success' => false,
            ], 404);
        }

        $kategori = $request->input('trx_kategori') === 'Umum' ? 'Umum' : 'Anggota';
        $no_barcode = ($kategori === 'Anggota') ? $anggota->no_barcode : '999999';
        $date_trx = ($request->user()->role === 'Administrator' && ! empty($request->tgl_trx))
            ? $request->tgl_trx
            : date('Y-m-d');

        $insert_trx = TransaksiModel::create([
            'id_trx_belanja' => (string) Str::uuid(),
            'tgl_trx' => $date_trx,
            'nama' => $anggota->nama,
            'nominal' => $nominal,
            'no_barcode' => $no_barcode,
            'nik' => $anggota->nik,
            'kategori' => $kategori,
            'inputor' => $request->user()->name,
        ]);

        if (! $insert_trx) {
            return response()->json([
                'message' => 'Gagal menyimpan transaksi!',
                'success' => false,
            ], 500);
        }

        $chatId = $anggota->chat_id;
        if (empty($chatId) || empty($this->botToken)) {
            $note = empty($chatId)
                ? 'Chat ID tidak tersedia untuk anggota ini.'
                : 'Notifikasi Telegram belum dikonfigurasi.';

            return response()->json([
                'message' => "Transaksi berhasil!\n".$note,
                'success' => true,
            ]);
        }

        try {
            $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
            $formattedNominal = 'Rp '.number_format($nominal, 0, ',', '.');
            Http::timeout(10)->post($url, [
                'chat_id' => $chatId,
                'text' => 'Halo, <b>'.e($anggota->nama)."</b>!\nTransaksi anda sebesar <b>".$formattedNominal."</b>\npada tanggal ".date('d-m-Y H:i:s')."\n\nTerima Kasih.",
                'parse_mode' => 'HTML',
            ]);
        } catch (\Throwable $e) {
            // Transaksi tetap tersimpan walau notifikasi Telegram gagal
        }

        return response()->json([
            'message' => 'Transaksi berhasil!',
            'success' => true,
        ]);
    }

    public function hasilTrxToday()
    {
        $tgl_sekarang = date('Y-m-d');

        $hasil_anggota = (int) DB::table('tb_trx_belanja')
            ->where('tgl_trx', $tgl_sekarang)
            ->where('kategori', 'Anggota')
            ->sum('nominal');

        $hasil_umum = (int) DB::table('tb_trx_belanja')
            ->where('tgl_trx', $tgl_sekarang)
            ->where('kategori', 'Umum')
            ->sum('nominal');

        $hasil_total = $hasil_anggota + $hasil_umum;

        return [
            'success' => true,
            'hasil_anggota' => $hasil_anggota,
            'hasil_umum' => $hasil_umum,
            'hasil_total' => $hasil_total,
        ];
    }

    public function listDetailTrx(Request $request)
    {
        $draw = (int) $request->input('draw', 0);
        $search = (string) $request->input('search.value', '');
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, (int) $request->input('length', 10));
        $tgl_awal = $request->input('tgl_awal') ?: date('Y-m-d');
        $tgl_akhir = $request->input('tgl_akhir') ?: date('Y-m-d');

        $baseQuery = DB::table('tb_trx_belanja as a')
            ->leftJoin('tb_anggota as b', 'a.no_barcode', '=', 'b.no_barcode')
            ->select('a.*', 'b.id_anggota')
            ->whereBetween('a.tgl_trx', [$tgl_awal, $tgl_akhir]);

        $recordsTotal = (clone $baseQuery)->count();

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q
                    ->where('a.no_barcode', 'like', '%'.$search.'%')
                    ->orWhere('a.nama', 'like', '%'.$search.'%');
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();
        $datas = $baseQuery
            ->orderBy('a.updated_at', 'desc')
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

    public function edtTransaksi(Request $request)
    {
        if (! in_array($request->user()->role, ['Administrator', 'Pengurus'])) {
            return [
                'message' => 'Edit gagal, akses ditolak.',
                'success' => false,
            ];
        }

        $findid = TransaksiModel::find($request->et_id);
        if (! $findid) {
            return [
                'message' => 'Data transaksi tidak ditemukan.',
                'success' => false,
            ];
        }

        $nominalBaru = (int) str_replace([',', '.'], '', (string) $request->et_nominal);
        if ($nominalBaru <= 0) {
            return [
                'message' => 'Nominal harus lebih besar dari 0.',
                'success' => false,
            ];
        }

        $nominalLama = (int) $findid->nominal;
        $findid->nominal = $nominalBaru;
        $findid->save();

        if (! empty($request->et_id_anggota) && ! empty($this->botToken)) {
            $anggota = DB::table('tb_anggota')
                ->select('id_anggota', 'nama', 'chat_id')
                ->where('id_anggota', $request->et_id_anggota)
                ->where('status', 'Aktif')
                ->first();

            if ($anggota && ! empty($anggota->chat_id)) {
                try {
                    $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
                    $nominalAwal = 'Rp '.number_format($nominalLama, 0, ',', '.');
                    $nominalAkhir = 'Rp '.number_format($nominalBaru, 0, ',', '.');
                    Http::timeout(10)->post($url, [
                        'chat_id' => $anggota->chat_id,
                        'text' => 'Halo, <b>'.e($anggota->nama)."</b>!\nPerubahan data Transaksi dari <b>".$nominalAwal.'</b> menjadi <b>'.$nominalAkhir."</b>\npada tanggal ".date('d-m-Y H:i:s')."\n\nMohon maaf atas ketidaknyamanan ini.\nTerima Kasih.",
                        'parse_mode' => 'HTML',
                    ]);
                } catch (\Throwable $e) {
                    // Tetap sukses walau Telegram gagal
                }
            }
        }

        return [
            'message' => 'Edit data berhasil.',
            'success' => true,
        ];
    }

    public function downloadTransaksi(Request $request)
    {
        $request->validate([
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',
        ]);

        $tgl_awal = Carbon::createFromFormat('Y-m-d', $request->tgl_awal)->format('d-m-Y');
        $tgl_akhir = Carbon::createFromFormat('Y-m-d', $request->tgl_akhir)->format('d-m-Y');

        $datas = DB::table('tb_trx_belanja')
            ->select('no_barcode', 'nik', 'nama', DB::raw('SUM(nominal) as nominal'), 'kategori')
            ->whereBetween('tgl_trx', [$request->tgl_awal, $request->tgl_akhir])
            ->groupBy('no_barcode', 'nik', 'nama', 'kategori')
            ->orderBy('nik')
            ->get();

        if ($datas->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada data pada rentang tanggal tersebut.',
                'success' => false,
            ], 404);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'Transaksi dari Tanggal '.$tgl_awal.' Sampai '.$tgl_akhir);
        $sheet->getStyle('A1')->getFont()->setBold(true);

        $sheet->setCellValue('A2', 'No');
        $sheet->setCellValue('B2', 'No Barcode');
        $sheet->setCellValue('C2', 'NIK');
        $sheet->setCellValue('D2', 'Nama');
        $sheet->setCellValue('E2', 'Nominal');
        $sheet->setCellValue('F2', 'Kategori');
        $sheet->getStyle('A2:F2')->getFont()->setBold(true);

        $line = 3;
        $no = 1;
        foreach ($datas as $data) {
            $sheet->setCellValue('A'.$line, $no++);
            $sheet->setCellValue('B'.$line, $data->no_barcode);
            $sheet->setCellValue('C'.$line, $data->nik);
            $sheet->setCellValue('D'.$line, $data->nama);
            $sheet->setCellValue('E'.$line, $data->nominal);
            $sheet->setCellValue('F'.$line, $data->kategori);
            $line++;
        }

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $dir = storage_path('app/public/excel');
        File::ensureDirectoryExists($dir);

        $filename = 'Transaksi.xlsx';
        $path = $dir.DIRECTORY_SEPARATOR.$filename;

        if (File::exists($path)) {
            File::delete($path);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        return response()->streamDownload(function () use ($path) {
            readfile($path);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'm_tgl_awal' => 'required|date',
            'm_tgl_akhir' => 'required|date',
            'sm_to' => 'required|email',
            'sm_cc' => 'nullable|email',
        ]);

        $attachmentPath = storage_path('app/public/excel/Transaksi.xlsx');
        if (! File::exists($attachmentPath)) {
            return response()->json([
                'message' => 'File Excel belum tersedia. Silakan download rekap terlebih dahulu.',
                'success' => false,
            ], 404);
        }

        $mailUsername = config('mail.mailers.smtp.username');
        $mailPassword = config('mail.mailers.smtp.password');
        $mailHost = config('mail.mailers.smtp.host', 'smtp.hostinger.com');
        $mailPort = (int) config('mail.mailers.smtp.port', 587);
        $fromAddress = config('mail.from.address') ?: $mailUsername;
        $fromName = config('mail.from.name', 'CS KOPIM');

        if (empty($mailUsername) || empty($mailPassword)) {
            return response()->json([
                'message' => 'Konfigurasi SMTP email belum diatur di file .env.',
                'success' => false,
            ], 500);
        }

        $m_tgl_awal = Carbon::createFromFormat('Y-m-d', $request->m_tgl_awal)->format('d-m-Y');
        $m_tgl_akhir = Carbon::createFromFormat('Y-m-d', $request->m_tgl_akhir)->format('d-m-Y');

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $mailHost;
            $mail->SMTPAuth = true;
            $mail->Username = $mailUsername;
            $mail->Password = $mailPassword;
            $mail->SMTPSecure = $mailPort === 465
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $mailPort;
            $mail->Timeout = 30;

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($request->sm_to);

            if (! empty($request->sm_cc)) {
                $mail->addCC($request->sm_cc);
            }

            $mail->addAttachment($attachmentPath, 'Rekap-Transaksi-'.$m_tgl_awal.'-sd-'.$m_tgl_akhir.'.xlsx');

            $mail->isHTML(true);
            $mail->Subject = 'Rekap Transaksi Kopim';
            $mail->Body =
                'Untuk bagian pemotongan.<br><br>'.
                'Terlampir adalah rekap transaksi untuk periode <br><b>'.
                e($m_tgl_awal).'</b> Sampai <b>'.e($m_tgl_akhir).'</b><br><br>'.
                'Terima Kasih<br>KOPIM';

            $mail->send();

            return response()->json([
                'message' => 'Email berhasil dikirim.',
                'success' => true,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Email gagal dikirim: '.$mail->ErrorInfo,
                'success' => false,
            ], 500);
        }
    }
}
