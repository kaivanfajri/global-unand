<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Admin;
use App\Models\Event;
use App\Models\Loker;
use App\Models\Wakaf;
use App\Models\Download;
use App\Models\Mahasiswa;
use App\Models\ChatPrivate;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AppController extends Controller
{
    public function home()
    {
        $event_berjalan = Event::whereDate('tanggal_dilaksanakan', Carbon::today())->get();

        $event_ongoing = Event::whereDate('tanggal_dilaksanakan', '>', Carbon::today())
            ->orderBy('tanggal_dilaksanakan', 'ASC')
            ->limit(5)
            ->get();

        return view('app.pages.home', compact('event_berjalan', 'event_ongoing'));
    }

    public function chat_list()
    {
        $user = auth()->user();
        $latest_chat = ChatPrivate::where('from', $user->id)
            ->orWhere('to', $user->id)
            ->get();

        $a = [];
        foreach ($latest_chat as $key => $value) {

            $id_target = ($value->from == $user->id)
                ? $value->to
                : $value->from;

            $a[$id_target] = $value;
        };

        $a = collect($a);

        $latest_chat = $a->map(function ($item) use ($user) {
            $id_target = ($item->from == $user->id)
                ? $item->to
                : $item->from;

            $target = User::with(['mahasiswa', 'admin'])
                ->where('id', $id_target)
                ->get();

            if (!count($target)) return null;
            $target = $target[0];

            $roles = $target->roles;
            $target = $target->mahasiswa ?? $target->admin;

            $sender = ($item->from == $user->id)
                ? "You"
                : $target->nama_lengkap;

            return [
                'user_id' => $id_target,
                'foto' => $target->foto,
                'nama_lengkap' => $target->nama_lengkap,
                'message_type' => $item->message_type,
                'isRead' => $item->isRead,
                'message_value' => $item->value,
                'roles' => $roles,
                'sender' => $sender,
                'timediff' => Carbon::parse($item->created_at)->diffForHumans()
            ];
        });

        return view('app.pages.chat_list', compact('latest_chat'));
    }

    public function chat_private($user_id)
    {
        // Check apakah user tujuan adalah diri sendiri
        if ($user_id == auth()->user()->id) return abort(404);

        // Check apakah user tersedia
        $user_dest = User::with(['mahasiswa', 'admin'])->where('id', $user_id)->first();
        if (!$user_dest) return abort(404);

        $user_dest_roles = $user_dest->roles;
        $user_dest = $user_dest->mahasiswa ?? $user_dest->admin;
        $user_dest->roles = $user_dest_roles;

        return view('app.pages.chat_private', compact('user_dest', 'user_id'));
    }

    public function chat_private_fecth($user_id)
    {
        // Own user
        $user = auth()->user();

        // Check apakah user tujuan adalah diri sendiri
        if ($user_id == auth()->user()->id) return abort(404);

        // Check apakah user tersedia
        $user_dest = User::with(['mahasiswa', 'admin'])->where('id', $user_id)->first();
        if (!$user_dest) return abort(404);

        $sended = ChatPrivate::with('sender', 'sender.mahasiswa', 'sender.admin')->where('from', $user_id)->where('to', $user->id)->get();
        $received = ChatPrivate::with('sender', 'sender.mahasiswa', 'sender.admin')->where('to', $user_id)->where('from', $user->id)->get();

        $messages = collect([
            ...$sended,
            ...$received,
        ]);

        $messages = $messages->map(function ($item) {
            $userinfo = $item->sender->mahasiswa ?? $item->sender->admin;
            return [
                "id" => $item->id,
                "sender" => [
                    "name" => $userinfo->nama_lengkap,
                    "isMe" => auth()->user()->id == $item->from,
                    "photo" => $userinfo->foto ? asset('upload/' . $userinfo->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($userinfo->nama_lengkap) . '&background=random'
                ],
                "time" => $item->created_at,
                "diffHumanTime" => Carbon::parse($item->created_at)->diffForHumans(),
                "type" => $item->message_type,
                "value" => $item->value,
                "size" => $item->size,
            ];
        });

        $messages = $messages->sortBy('id')->values()->all();

        ChatPrivate::where('to', $user->id)->where('from', $user_id)->update([
            'isRead' => 1
        ]);

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function chat_private_send(Request $request, $user_id)
    {
        $user_from = auth()->user()->id;
        $user_to = $user_id;

        switch ($request->type) {
            case 'text':
                $x = ChatPrivate::create([
                    'from' => $user_from,
                    'to' => $user_to,
                    'message_type' => $request->type,
                    'value' => $request->value,
                    'size' => strlen($request->value),
                ]);

                return response()->json([
                    'success' => true,
                    'messages' => [
                        "id" => $x->id,
                        "sender" => [
                            "name" => null,
                            "isMe" => true,
                            "photo" => null
                        ],
                        "time" => $x->created_at,
                        "diffHumanTime" => Carbon::parse($x->created_at)->diffForHumans(),
                        "type" => $x->message_type,
                        "value" => $x->value,
                        "size" => $x->size,
                    ]
                ]);
                break;
            case 'image':
            case 'file':
                $file = $request->file('value');
                $filename = uniqid() . '_' . $file->getClientOriginalName();
                $size = $file->getSize();
                $file->move('upload/', $filename);

                $x = ChatPrivate::create([
                    'from' => $user_from,
                    'to' => $user_to,
                    'message_type' => $request->type,
                    'value' => $filename,
                    'size' => $size,
                ]);

                return response()->json([
                    'success' => true,
                    'messages' => [
                        "id" => $x->id,
                        "sender" => [
                            "name" => null,
                            "isMe" => true,
                            "photo" => null
                        ],
                        "time" => $x->created_at,
                        "diffHumanTime" => Carbon::parse($x->created_at)->diffForHumans(),
                        "type" => $x->message_type,
                        "value" => $x->value,
                        "size" => $size,
                    ]
                ]);
            default:
                # code...
                break;
        }
    }

    public function event()
    {
        $events = Event::orderBy('tanggal_dilaksanakan', 'desc')->get();
        return view('app.pages.event', compact('events'));
    }

    /**
     * ========================================
     * DONATION MANAGEMENT (Legacy: "Wakaf")
     * ========================================
     * 
     * IMPORTANT NOTES FOR FUTURE DEVELOPERS:
     * 
     * Display Terminology:
     * - User-facing: "Donasi" (Donation)
     * - Internal code: "wakaf" (legacy naming)
     * 
     * Internal Structure (DO NOT CHANGE without migration plan):
     * - Model: App\Models\Wakaf
     * - Table: wakafs
     * - Primary column: nominal_wakaf
     * - Photo folder: public/upload/wakaf_fotos/
     * - Routes: app.wakaf, wakaf.*, land.wakaf
     * 
     * This naming convention is maintained for:
     * 1. Backward compatibility with existing data
     * 2. SEO preservation (URLs unchanged)
     * 3. System stability (zero migration risk)
     * 
     * Change History:
     * - 2026-02-05: Soft change - UI text "Wakaf" → "Donasi"
     * ========================================
     */

    /**
     * Display admin donation management page
     * @return \Illuminate\View\View
     */
    public function wakaf()
    {
        $wakafs = Wakaf::orderBy('nominal_wakaf', 'desc')->get();
        return view('app.pages.wakaf.index', ['wakafs' => $wakafs]);
    }

    public function searchwakaf(Request $request)
    {
        $query = $request->input('query');
        $wakafs = Wakaf::where('nama', 'like', "%$query%")
            ->orWhere('instansi', 'like', "%$query%")
            ->orWhere('nominal_wakaf', 'like', "%$query%")
            ->get();

        return view('wakaf.index', compact('wakafs'));
    }
    public function create()
    {
        return view('app.pages.wakaf.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated_data = $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'nominal_wakaf' => 'required|integer|min:1',
            'foto' => 'required|image|max:2048',
        ]);

        // Menghandle upload foto
        if ($file = $request->file('foto')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload/wakaf_fotos'), $file_filename);
            $validated_data['foto'] = $file_filename;
        }

        // Menyimpan data ke dalam model Wakaf
        Wakaf::create($validated_data);

        return redirect()->route('app.wakaf')->with('success', 'Wakaf berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $wakaf = Wakaf::findOrFail($id);
        return view('app.pages.wakaf.edit', compact('wakaf'));
    }

    public function update(Request $request, string $id)
    {
        // Validasi input
        $validated_data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['required', 'string', 'max:255'],
            'nominal_wakaf' => ['required', 'integer', 'min:1'],
            'foto' => ['nullable', 'image', 'max:2048'], // Foto bersifat opsional
        ]);

        // Temukan data wakaf berdasarkan ID
        $wakaf = Wakaf::findOrFail($id);

        // Jika ada file foto baru
        if ($file = $request->file('foto')) {
            $file_filename = uniqid() . "_" . $file->getClientOriginalName();
            $file->move(public_path('upload/wakaf_fotos'), $file_filename);
            $validated_data['foto'] = $file_filename;

            // Hapus file foto lama jika ada
            if (File::exists(public_path('upload/wakaf_fotos/' . $wakaf->foto))) {
                File::delete(public_path('upload/wakaf_fotos/' . $wakaf->foto));
            }
        }

        // Update data wakaf
        $wakaf->update($validated_data);

        // Redirect dengan pesan sukses
        return redirect()->route('app.wakaf')->with('success', 'Wakaf berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $wakaf = Wakaf::findOrFail($id);

        if ($wakaf->foto && Storage::disk('public')->exists($wakaf->foto)) {
            Storage::disk('public')->delete($wakaf->foto);
        }

        $wakaf->delete();

        return redirect()->route('app.wakaf')->with('success', 'Wakaf berhasil dihapus.');
    }




    public function account($id = false)
    {

        $user = ($id)
            ? User::where('id', $id)->first()
            : auth()->user();

        if (!$user) return abort(404);

        $isAdmin = $user->admin_id != 0;

        $data['user'] = $user;
        $data['profile'] =  (!$isAdmin)
            ? Mahasiswa::where('id', $user->mahasiswa_id)->first()
            : Admin::where('id', $user->admin_id)->first();

        // Load countries data untuk negara/kota selector
        $data['countries'] = DB::table('countries')->get();

        return view('app.pages.profile', $data);
    }

    public function updateMahasiswa(Request $request)
    {
        $id = auth()->user()->mahasiswa_id;

        $validated_data = $request->validate([
            'nama_lengkap'      => ['required'],
            'nim'               => ['required', 'unique:mahasiswas,nim,' . $id],
            'tgl_lahir'         => ['required', 'date'],
            'alamat'            => ['nullable'],
            'kota'              => ['nullable'],
            'negara'            => ['nullable'],
            'hobi'              => ['nullable'],
            'fakultas'          => ['required'],
            'program_studi'     => ['required'],
            'tahun_masuk'       => ['required'],
            'tahun_lulus'       => ['required'],
            'telp'              => ['nullable'],
            'pekerjaan'         => ['nullable'],
            'jabatan'           => ['nullable'],
            'nama_perusahaan'   => ['nullable'],
            'telp_perusahaan'   => ['nullable'],
            'email_perusahaan'  => ['nullable'],
            'alamat_perusahaan' => ['nullable'],
            'foto'              => ['max:10000', 'image'],
            'ijazah'            => ['max:10000', 'mimes:pdf'],
        ]);

        $mahasiswa = Mahasiswa::where('id', $id)->first();

        // Define fields that require admin verification (academic data)
        $fields_requiring_verification = [
            'nama_lengkap', 'nim', 'tgl_lahir', 'fakultas', 
            'program_studi', 'tahun_masuk', 'tahun_lulus'
        ];

        // Check if any academic data has been changed
        $requires_verification = false;
        foreach ($fields_requiring_verification as $field) {
            if (isset($validated_data[$field]) && $mahasiswa->$field != $validated_data[$field]) {
                $requires_verification = true;
                break;
            }
        }

        // Handle photo upload
        $foto = $request->file('foto');
        if ($foto) {
            $foto_filename = uniqid() . "_" . $foto->getClientOriginalName();
            $foto->move(public_path('upload'), $foto_filename);
            $validated_data['foto'] = $foto_filename;
            if (File::exists(public_path('upload/' . $mahasiswa->foto)))
                File::delete(public_path('upload/' . $mahasiswa->foto));
        } else {
            unset($validated_data['foto']);
        }

        // Handle certificate upload (requires verification)
        $ijazah = $request->file('ijazah');
        if ($ijazah) {
            $ijazah_filename = uniqid() . "_" . $ijazah->getClientOriginalName();
            $ijazah->move(public_path('upload'), $ijazah_filename);
            $validated_data['ijazah'] = $ijazah_filename;
            $requires_verification = true;
            if (File::exists(public_path('upload/' . $mahasiswa->ijazah)))
                File::delete(public_path('upload/' . $mahasiswa->ijazah));
        } else {
            unset($validated_data['ijazah']);
        }

        // Set verification status based on changed fields
        if ($requires_verification) {
            $validated_data['verified'] = 0;
        }

        Mahasiswa::where('id', $id)->update($validated_data);

        $message = $requires_verification 
            ? "Data berhasil diubah. Perubahan data akademik memerlukan verifikasi admin."
            : "Data berhasil diubah!";

        return redirect()->back()->with('success', $message);
    }

    public function updateUser(Request $request)
    {
        $id = auth()->user()->id;

        $validated_data = $request->validate([
            'email'             => ['required', 'unique:users,email,' . $id],
            'username'          => ['required', 'unique:users,username,' . $id],
        ]);

        if (isset($request->password)) {
            if ($request->password != $request->repassword)
                return redirect()->back()->withErrors([
                    'password' => "Password did not match with Confirm Password!"
                ]);

            if (strlen($request->password) < 8)
                return redirect()->back()->withErrors([
                    'password' => "The password field must be at least 8 characters."
                ]);

            $validated_data['password'] = Hash::make($request->password);
        }

        User::where('id', $id)->update($validated_data);

        return redirect()->back()->with('success', "Berhasil mengubah data!");
    }

    public function download(Request $request)
    {
        $download = Download::get();
        return view('app.pages.download', compact('download'));
    }

    public function download_action($filename)
    {
        $path = public_path('upload') . "/" . $filename;
        if (File::exists($path))
            return response()->download($path);
        abort(404);
    }

    public function loker()
    {
        $loker = Loker::get();
        return view('app.pages.loker', compact('loker'));
    }
    public function loker_detail($id)
    {
        $loker = Loker::where('id', $id)->firstOrFail();
        return view('app.pages.loker_detail', compact('loker'));
    }


    public function ajax_mahasiswa(Request $req)
    {
        $keyword = $req->keyword;

        $isSearch = true;

        if (!$keyword) {
            $isSearch = false;
        }

        $mahasiswa = Mahasiswa::with('user')->select('id', 'nama_lengkap', 'nim', 'foto', 'verified');
        if ($isSearch) {
            $mahasiswa = $mahasiswa->where('nama_lengkap', 'like', '%' . $keyword . '%')
                ->orWhere('nim', 'like', '%' . $keyword . '%');
        }
        $mahasiswa = $mahasiswa->limit(30)->orderBy('nama_lengkap')->get();

        $mahasiswa = $mahasiswa->where('verified', 1)->all();

        $mahasiswa = collect($mahasiswa)->map(function ($val) {
            $val->id = $val->user->id;
            unset($val->user);
            return $val;
        });

        return response()->json([
            "statusCode" => 200,
            "message" => "Berhasil mendapatkan data",
            "mahasiswa" => $mahasiswa
        ]);
    }
}
