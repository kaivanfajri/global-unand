<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\LoadMailchimpSyncJob;
use App\Jobs\SendMailchimpCampaignJob;
use App\Models\Mahasiswa;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Bus\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class BirthdayCardController extends Controller
{
    public function index()
    {
        $this->doInitQueue();

        $mahasiswas_birth_today = DB::table('birthday_queue')->get();

        $template = DB::table('birthday_template')->first();

        return view('app.pages.admin.birthday.create', compact('mahasiswas_birth_today', 'template'));
    }
    public function send(Request $request)
    {
        $validated_data = $request->validate([
            'judul'         => ['min:10'],
            'konten'        => ['min:10'],
            'enabled'       => ['boolean']
        ]);

        $validated_data['enabled'] = $request->enabled ?? false;

        DB::table('birthday_template')->update($validated_data);

        return redirect()->back()->with('success', "Berhasil mengupdate template!");
    }

    public function image_upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,jpg,png,gif|max:2048', // Adjust MIME types and file size as needed
        ]);

        // Check if the request has a file
        if ($request->hasFile('file')) {
            $file = $request->file('file');


            // Check if the file was uploaded without errors
            if ($file->isValid()) {
                // Generate a random filename
                $name = md5(rand(100, 200));
                $ext = $file->getClientOriginalExtension();
                $filename = $name . '.' . $ext;

                // Define the destination path
                $destinationPath = public_path('/upload');

                // Move the file to the destination path
                $file->move($destinationPath, $filename);

                // PERBAIKAN: gunakan asset() helper, bukan env() langsung
                // env() tidak bekerja setelah php artisan config:cache
                return response()->json(['url' => asset('upload/' . $filename)], 200);
            } else {
                // Return the error message
                return response()->json(['error' => 'Ooops! Your upload triggered the following error: ' . $file->getErrorMessage()], 400);
            }
        } else {
            // Return an error response if no file was uploaded
            return response()->json(['error' => 'No file was uploaded'], 400);
        }
    }

    private function doInitQueue()
    {
        $isTodayChecked = DB::table('birthday_queue')->whereDay('tgl_lahir', Carbon::now()->day)->whereMonth('tgl_lahir', Carbon::now()->month)->count();
        if ($isTodayChecked > 0) return;

        DB::table('birthday_queue')->truncate();

        // Gunakan query builder aman dengan perhitungan umur via Carbon
        // (konsisten dengan BirthdaySyncMailchimp.php, menghindari selectRaw)
        $mahasiswas_birth_today = Mahasiswa::whereDay('tgl_lahir', Carbon::now()->day)
            ->whereMonth('tgl_lahir', Carbon::now()->month)
            ->whereNotNull('tgl_lahir')
            ->get()
            ->map(function ($alumni) {
                $alumni->umur = Carbon::parse($alumni->tgl_lahir)->age;
                return $alumni;
            });

        foreach ($mahasiswas_birth_today as $key => $value) {
            DB::table('birthday_queue')->insertOrIgnore([
                'nim' => $value->nim,
                'nama_lengkap' => $value->nama_lengkap,
                'tgl_lahir' => $value->tgl_lahir,
                'umur' => $value->umur,
                'email' => $value->email,
                'sended' => 0
            ]);
        }
    }

    public function send_queue(Request $request)
    {
        $delay = 60;  // detik

        $now = now()->timestamp;
        $latest = Storage::read('timestamp.queue.birthday');
        $sent = 0;
        $sebelumnya = 0;

        if (Carbon::createFromTimestamp($latest)->addSeconds($delay)->timestamp < $now) {
            Storage::write('timestamp.queue.birthday', now()->timestamp);

            $this->doInitQueue();

            // Check jika sudah saatnya mengirim email
            $q = DB::table('birthday_queue')->where('sended', 0)->limit($delay)->get();
            $template = DB::table('birthday_template')->first();

            if ($template->enabled == 0) return response()->json([
                "success" => 200,
                "message" => "Fitur ini sudah dimatikan!",
            ]);

            foreach ($q as $key => $value) {
                $sent++;
                // sleep(1000);

                $data["email"] = $value->email;

                $judul = $template->judul;
                $judul = str_replace("+nama_lengkap+", $value->nama_lengkap, $judul);
                $judul = str_replace("+umur+", $value->umur, $judul);
                $judul = str_replace("+nim+", $value->nim, $judul);
                $data["title"] = $judul;

                $body = $template->konten;
                $body = str_replace("+nama_lengkap+", $value->nama_lengkap, $body);
                $body = str_replace("+umur+", $value->umur, $body);
                $body = str_replace("+nim+", $value->nim, $body);
                $data["body"] = $body;

                Mail::send('app.pages.admin.birthday.email', $data, function ($message) use ($data) {
                    $message->to($data["email"], $data["email"])->subject($data["title"]);

                    // $message->attach(storage_path('upload/' . $filename));
                });

                DB::table('birthday_queue')->where('id', $value->id)->update([
                    'sended' => 1
                ]);
            }
        }

        $queue = DB::table('birthday_queue')->count();
        $queue = ceil(($sebelumnya + $queue) / 5)  * $delay;

        return response()->json([
            "success" => 200,
            "message" => "Berhasil mendapatkan data!",
            "data" => $queue,
            "timestamp" => $latest,
            "sent" => $sent,
        ]);
    }

    /**
     * Toggle Mailchimp birthday integration on/off
     */
    public function toggleMailchimp(Request $request)
    {
        $enabled = $request->input('enabled', false);

        DB::table('birthday_mailchimp_config')->update([
            'enabled' => $enabled,
            'updated_at' => now(),
        ]);

        $status = $enabled ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', "Integrasi Mailchimp berhasil {$status}!");
    }

    /**
     * Manual trigger birthday sync ke Mailchimp.
     *
     * PERBAIKAN: Tidak lagi menggunakan Artisan::call() yang blocking.
     * Sync sekarang berjalan di background via Queue Job.
     */
    public function manualSyncMailchimp(Request $request)
    {
        // 1. Rate limiting — cooldown 5 menit per user
        $cacheKey = 'mailchimp_manual_sync_' . auth()->id();

        if (Cache::has($cacheKey)) {
            $remainingTime = Cache::get($cacheKey . '_expiry') - time();
            $minutes = ceil($remainingTime / 60);

            return response()->json([
                'success' => false,
                'message' => "Peringatan: Tunggu {$minutes} menit lagi sebelum sync ulang.",
            ], 429);
        }

        // 2. Audit log
        DB::table('mailchimp_audit_log')->insert([
            'user_id'    => auth()->id(),
            'user_email' => auth()->user()->email ?? 'unknown',
            'action'     => 'manual_sync',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        // 3. Lock 5 menit
        Cache::put($cacheKey, true, 300);
        Cache::put($cacheKey . '_expiry', time() + 300, 300);

        try {
            // 4. Dispatch ke Queue Job (non-blocking)
            // Hanya alumni yang berulang tahun hari ini (includeBirthdayFields=true)
            // Gunakan sync_limit agar tidak sync semua alumni saat development/demo
            $tag = 'al-bday-' . now()->format('Y-m-d');
            $limit = (int) config('mailchimp.sync_limit', 0);

            Bus::batch([
                new LoadMailchimpSyncJob($limit, true, $tag),
            ])
            ->name('Birthday Sync Mailchimp ' . now()->format('Y-m-d'))
            ->then(function (Batch $batch) {
                Log::info('Birthday Mailchimp sync batch selesai', ['batch_id' => $batch->id]);
            })
            ->onQueue('mailchimp')
            ->dispatch();

            return response()->json([
                'success' => true,
                'message' => 'Sync berhasil dijadwalkan! Data birthday alumni akan di-sync ke Mailchimp di background. Pastikan queue worker berjalan.',
            ]);

        } catch (\Exception $e) {
            // Release lock saat gagal
            Cache::forget($cacheKey);
            Cache::forget($cacheKey . '_expiry');

            Log::error('Manual Mailchimp sync dispatch failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Sync gagal. Silakan coba lagi atau hubungi administrator.',
            ], 500);
        }
    }

    /**
     * Manual trigger kirim birthday campaign via Mailchimp.
     *
     * PERBAIKAN: Tidak lagi menggunakan Artisan::call() yang blocking.
     * Campaign sekarang di-dispatch ke Queue Job (non-blocking).
     */
    public function manualSendMailchimp(Request $request)
    {
        // 1. Rate limiting ketat — 1x per hari
        $cacheKey = 'mailchimp_manual_send_' . date('Y-m-d');

        if (Cache::has($cacheKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Peringatan: Campaign sudah dikirim hari ini. Hanya 1 manual send per hari untuk keamanan.',
            ], 429);
        }

        // 2. Audit log SEBELUM mengirim (untuk akuntabilitas)
        DB::table('mailchimp_audit_log')->insert([
            'user_id'    => auth()->id(),
            'user_email' => auth()->user()->email ?? 'unknown',
            'action'     => 'manual_send',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        // 3. Lock 24 jam untuk mencegah kirim ganda
        Cache::put($cacheKey, true, 86400);

        try {
            // 4. Ambil template dari database
            $template = DB::table('birthday_template')->first();

            if (!$template || empty($template->judul) || empty($template->konten)) {
                Cache::forget($cacheKey);
                return response()->json([
                    'success' => false,
                    'message' => 'Template birthday tidak ditemukan atau tidak lengkap.',
                ], 422);
            }

            // 5. Konversi variabel ke Mailchimp merge tags
            $replacements = [
                '+nama_lengkap+' => '*|AL_NAMA|*',
                '+umur+'         => '*|AL_UMUR|*',
                '+nim+'          => '*|AL_NIM|*',
            ];
            $subject     = str_replace(array_keys($replacements), array_values($replacements), $template->judul);
            $htmlContent = str_replace(array_keys($replacements), array_values($replacements), $template->konten);

            // 6. Dispatch ke Queue Job (non-blocking)
            $tag = 'al-bday-' . now()->format('Y-m-d');

            SendMailchimpCampaignJob::dispatch(
                $subject,
                $htmlContent,
                null,
                null,
                true,   // isBirthday = true
                $tag
            )->onQueue('mailchimp');

            return response()->json([
                'success' => true,
                'message' => 'Campaign birthday dijadwalkan! Email akan dikirim via Mailchimp di background. Pastikan queue worker berjalan.',
            ]);

        } catch (\Exception $e) {
            // Release lock saat gagal
            Cache::forget($cacheKey);

            Log::error('Manual Mailchimp send dispatch failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Campaign gagal. Silakan hubungi administrator atau cek logs.',
            ], 500);
        }
    }

    /**
     * Get Mailchimp stats for dashboard
     */
    public function getMailchimpStats()
    {
        $config = DB::table('birthday_mailchimp_config')->first();

        // Get recent logs (last 10)
        $recentLogs = DB::table('birthday_mailchimp_log')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'config' => [
                'enabled' => $config->enabled ?? false,
                'last_sync_at' => $config->last_sync_at ?? null,
                'last_sync_count' => $config->last_sync_count ?? 0,
                'last_send_at' => $config->last_send_at ?? null,
                'last_send_count' => $config->last_send_count ?? 0,
                'last_campaign_id' => $config->last_campaign_id ?? null,
            ],
            'logs' => $recentLogs,
        ]);
    }
}
