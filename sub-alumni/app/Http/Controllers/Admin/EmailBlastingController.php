<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\LoadMailchimpSyncJob;
use App\Jobs\SendMailchimpCampaignJob;
use App\Models\Mahasiswa;
use App\Models\Queue;
use App\Services\MailchimpService;
use Carbon\Carbon;
use Illuminate\Bus\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EmailBlastingController extends Controller
{
    public function index()
    {
        $queue = Queue::select(DB::raw('unique_id, judul, konten, email_pengirim, COUNT(id) as total'))->groupBy('unique_id', 'judul', 'konten', 'email_pengirim')->get();
        $mailchimpConfigured = MailchimpService::isConfigured();
        return view('app.pages.admin.emailblasting.create', compact('queue', 'mailchimpConfigured'));
    }
    public function send(Request $request)
    {
        $validated_data = $request->validate([
            'judul'         => ['min:10'],
            'konten'        => ['min:10'],
            'tujuan'        => ['required']
        ]);

        $unique_id = uniqid();
        $tujuan = $validated_data['tujuan'];

        if ($tujuan == "all")
            $mahasiswa = Mahasiswa::where('email', 'not like', "%@example.com")->get();
        elseif ($tujuan == "notverified")
            $mahasiswa = Mahasiswa::where('email', 'not like', "%@example.com")->where('verified', 0)->get();
        elseif ($tujuan == "verified")
            $mahasiswa = Mahasiswa::where('email', 'not like', "%@example.com")->where('verified', 1)->get();
        elseif (substr($tujuan, 0, 9) === "fakultas_") {
            $x = str_replace("fakultas_", "", $tujuan);
            $mahasiswa = Mahasiswa::where('email', 'not like', "%@example.com")->where('fakultas', $x)->get();
        }

        foreach ($mahasiswa as $key => $value) {
            if (!filter_var($value->email, FILTER_VALIDATE_EMAIL)) continue;

            Queue::create([
                'unique_id' => $unique_id,
                'email_pengirim' => auth()->user()->email,
                'email_penerima' => $value->email,
                'judul' => $validated_data['judul'],
                'konten' => $validated_data['konten']
            ]);
        }

        return redirect()->back()->with('success', "Berhasil memasukan email kedalam antrian pengiriman!");
    }

    public function image_upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            if ($file->isValid()) {
                $name     = md5(rand(100, 200));
                $ext      = $file->getClientOriginalExtension();
                $filename = $name . '.' . $ext;

                $file->move(public_path('upload'), $filename);

                // PERBAIKAN: gunakan asset() helper, bukan env() langsung
                // env() tidak bekerja setelah php artisan config:cache
                return response()->json(['url' => asset('upload/' . $filename)], 200);
            } else {
                return response()->json(['error' => 'Ooops! Your upload triggered the following error: ' . $file->getErrorMessage()], 400);
            }
        } else {
            return response()->json(['error' => 'No file was uploaded'], 400);
        }
    }

    public function queue()
    {
        $delay = 60;  // waktu antara mengirim batch email
        $batchSize = 60; // Jumlah email yang dikirim setiap batch

        $now = now()->timestamp;
        $latest = 0;
        if (Storage::exists('timestamp.queue')) {
            $latest = Storage::get('timestamp.queue');
        }
        $sent = 0;
        $sebelumnya = 0;

        if (Carbon::createFromTimestamp($latest)->addSeconds($delay)->timestamp < $now) {
            Storage::put('timestamp.queue', now()->timestamp);

            // Check jika sudah saatnya mengirim email
            $q = Queue::limit($batchSize)->get();

            foreach ($q as $key => $value) {
                $sent++;

                $data["email"] = $value->email_penerima;
                $data["title"] = $value->judul;
                $data["body"] = $value->konten;

                Mail::send('app.pages.admin.emailblasting.email', $data, function ($message) use ($data) {
                    $message->to($data["email"], $data["email"])->subject($data["title"]);


                });

                Queue::where('id', $value->id)->delete();
            }
        }

        $queue = Queue::select(DB::raw('unique_id, judul, konten, email_pengirim, COUNT(id) as total'))->groupBy('unique_id', 'judul', 'konten', 'email_pengirim')->get();
        $queue->map(function ($item) use ($delay, $batchSize, $sebelumnya) {
            $remain = ceil(($sebelumnya + $item->total) / $batchSize) * $delay;
            $item->estimate = "Estimated to complete in " . str_replace(" from now", "", Carbon::now()->addSeconds($remain)->diffForHumans());            $sebelumnya += $item->total;
            return $item;
        });

        return response()->json([
            "success" => 200,
            "message" => "Berhasil mendapatkan data!",
            "data" => $queue,
            "timestamp" => $latest,
            "sent" => $sent,
        ]);
    }

    public function delete($unique_id)
    {
        Queue::where('unique_id', $unique_id)->delete();

        return redirect()->back()->with('success', "Berhasil menghapus email dari antrian!");
    }

    /**
     * Sync data alumni ke Mailchimp Audience.
     *
     * PERBAIKAN: Tidak lagi menggunakan set_time_limit(600) yang tidak handal.
     * Proses sync sekarang berjalan di background via Laravel Queue (Bus::batch).
     * LoadMailchimpSyncJob bertugas spawn SyncMailchimpChunkJob per 500 kontak.
     */
    public function syncMailchimp()
    {
        if (!MailchimpService::isConfigured()) {
            return redirect()->back()->with('error', 'Mailchimp belum dikonfigurasi. Isi MAILCHIMP_API_KEY dan MAILCHIMP_LIST_ID di .env');
        }

        try {
            $limit = (int) config('mailchimp.sync_limit', 0);

            $batch = Bus::batch([
                new LoadMailchimpSyncJob($limit),
            ])
            ->name('Sync Alumni Mailchimp')
            ->then(function (Batch $batch) {
                Log::info('Mailchimp sync batch selesai', [
                    'batch_id'          => $batch->id,
                    'total_jobs'        => $batch->totalJobs,
                    'failed_jobs'       => $batch->failedJobs,
                ]);
            })
            ->catch(function (Batch $batch, \Throwable $e) {
                Log::error('Mailchimp sync batch ada kegagalan', [
                    'batch_id' => $batch->id,
                    'error'    => $e->getMessage(),
                ]);
            })
            ->onQueue('mailchimp')
            ->dispatch();

            $limitText = $limit > 0 ? " (limit: {$limit} kontak)" : ' (semua kontak)';

            return redirect()->back()->with(
                'success',
                "Sync dijadwalkan di background{$limitText}! Batch ID: {$batch->id}. Pastikan queue worker berjalan."
            );
        } catch (\Throwable $e) {
            Log::error('Gagal dispatch Mailchimp sync batch', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menjadwalkan sync: ' . $e->getMessage());
        }
    }

    /**
     * Kirim email via Mailchimp Campaign.
     *
     * PERBAIKAN: Tidak lagi blocking (synchronous). Campaign sekarang
     * di-dispatch ke Queue Job agar HTTP response langsung kembali ke user.
     */
    public function sendViaMailchimp(Request $request)
    {
        $validated = $request->validate([
            'judul'  => ['required', 'min:10'],
            'konten' => ['required', 'min:10'],
            'tujuan' => ['required'],
        ]);

        if (!MailchimpService::isConfigured()) {
            return redirect()->back()->with('error', 'Mailchimp belum dikonfigurasi. Isi MAILCHIMP_API_KEY dan MAILCHIMP_LIST_ID di .env');
        }

        try {
            $tujuan       = $validated['tujuan'];
            $fromName     = auth()->user()->name ?? config('app.name');
            $segmentOptions = null;

            // Tentukan segmentasi berdasarkan tujuan
            if (substr($tujuan, 0, 9) === 'fakultas_') {
                $fakultas = str_replace('fakultas_', '', $tujuan);
                $segmentOptions = [
                    'match'      => 'all',
                    'conditions' => [[
                        'condition_type' => 'TextMerge',
                        'field'          => 'AL_FAK',
                        'op'             => 'is',
                        'value'          => $fakultas,
                    ]],
                ];
            }
            // CATATAN PENTING:
            // Opsi 'all', 'verified', 'notverified' → $segmentOptions tetap null (kirim ke SEMUA audience Mailchimp).
            // Ini karena Mailchimp tidak memiliki informasi status "verified" dari database lokal.
            // Hanya segmentasi per-fakultas (via merge field AL_FAK) yang bisa digunakan untuk filter di sisi Mailchimp.
            // Jika di masa depan ingin filter verified/notverified via Mailchimp, tambahkan merge field VERIFIED
            // dan sync statusnya saat syncAlumni().

            SendMailchimpCampaignJob::dispatch(
                $validated['judul'],
                $validated['konten'],
                $fromName,
                $segmentOptions
            )->onQueue('mailchimp');

            return redirect()->back()->with(
                'success',
                'Campaign dijadwalkan! Email akan dikirim via Mailchimp dalam beberapa saat. Pastikan queue worker berjalan.'
            );
        } catch (\Throwable $e) {
            Log::error('Gagal dispatch SendMailchimpCampaignJob', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menjadwalkan campaign: ' . $e->getMessage());
        }
    }

    /**
     * Kirim Test Email
     */
    public function testMailchimp(Request $request)
    {
        $validated = $request->validate([
            'email_test' => ['required', 'email'],
            'judul'      => ['required'],
            'konten'     => ['required'],
        ]);

        try {
            $mc = new MailchimpService();
            $result = $mc->sendTestEmail($validated['email_test'], $validated['judul'], $validated['konten']);

            if ($result['success']) {
                return response()->json(['success' => true, 'message' => $result['message']]);
            } else {
                return response()->json(['success' => false, 'message' => $result['message']]);
            }
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
