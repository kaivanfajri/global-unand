<?php

namespace App\Http\Controllers;

use App\Models\{
    Configuration,
    Event,
    Fakultas,
    Mahasiswa,
    Merchandise,
    Loker,
    News,
    ProgramStudi,
    StorySuccess,
    Struktur,
    Wakaf
};

class LandController extends Controller
{
    public function home()
    {
        $configuration = Configuration::first();

        $upcoming_event = Event::orderBy('tanggal_dilaksanakan', 'DESC')
            ->limit(3)
            ->get();

        $program_events = Event::orderBy('tanggal_dilaksanakan', 'DESC')
            ->limit(3)
            ->get();

        $success_story = StorySuccess::orderBy('id', 'DESC')
            ->limit(3)
            ->get();

        // $news = News::orderBy('tanggal_publish', 'DESC')
        //     ->limit(9)
        //     ->get();

        // Fetch news from external API with caching and error handling
        $news = \Cache::remember('external_news_home', 60, function () {
            try {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=alumni', [
                    'verify' => false,
                    'timeout' => 2 // Reduced timeout to prevent slow loading
                ]);
                $output = $response->getBody()->getContents();
                $decoded = json_decode($output);
                if ($decoded && isset($decoded->data)) {
                    return collect($decoded->data)->take(9);
                }
            } catch (\Exception $e) {
                \Log::warning('News API failed: ' . $e->getMessage());
            }
            return collect([]);
        });

        // Fallback to local DB if API returns empty
        if ($news->isEmpty()) {
             $news = News::orderBy('tanggal_publish', 'DESC')
                 ->limit(9)
                 ->get();
        }

        $merchandise = Merchandise::orderBy('dilihat', 'DESC')
            ->limit(8)
            ->get();

        $pinned_news = null;
        if ($configuration?->pinned_news_id) {
            $pinned_news = News::where('id', $configuration->pinned_news_id)->first();
        }

        /**
         * Graduate Statistics - Added 2026-02-05
         * Horizontal bar chart untuk sebaran alumni per fakultas
         * Cache TTL: 1 hour (3600 seconds)
         * 
         * Filtering Strategy:
         * - Exclude test/dev fakultas (case-insensitive)
         * - Only show fakultas with actual alumni (count > 0)
         * - Sorted by total descending
         */
        $fakultas_stats = \Cache::remember('graduate_stats_fakultas', 3600, function() {
            // Exclude test/dev fakultas (case-insensitive)
            $excludePatterns = ['dev', 'test', 'testing', 'demo', 'sample'];
            
            $allFakultas = Fakultas::select('id', 'name')->get();
            
            $filtered = $allFakultas->filter(function($fakultas) use ($excludePatterns) {
                // Case-insensitive check
                $nameLower = strtolower($fakultas->name);
                foreach ($excludePatterns as $pattern) {
                    if (stripos($nameLower, $pattern) !== false) {
                        return false;
                    }
                }
                return true;
            })
            ->map(function($fakultas) {
                $count = Mahasiswa::where('fakultas', $fakultas->name)->count();
                return [
                    'id' => $fakultas->id,
                    'nama' => $fakultas->name,
                    'total_lulusan' => $count
                ];
            })
            ->filter(function($item) {
                // Only show fakultas with alumni
                return $item['total_lulusan'] > 0;
            })
            ->sortByDesc('total_lulusan')
            ->values();
            
            // Calculate percentage & share for progress bars
            $max_lulusan = $filtered->max('total_lulusan');
            $total_count = Mahasiswa::count();
            
            return $filtered->map(function($item) use ($max_lulusan, $total_count) {
                $item['percentage'] = $max_lulusan > 0 
                    ? round(($item['total_lulusan'] / $max_lulusan) * 100) 
                    : 0;
                $item['share'] = $total_count > 0
                    ? round(($item['total_lulusan'] / $total_count) * 100, 1)
                    : 0;
                return $item;
            });
        });
        
        $total_lulusan = \Cache::remember('total_lulusan', 3600, function() {
            return Mahasiswa::count();
        });
        
        $total_fakultas = $fakultas_stats->count();
        
        // Get limited event for hero carousel
        $limited_event = $upcoming_event->take(3);

        return view('land.pages.home', compact(
            'upcoming_event', 
            'program_events', 
            'success_story', 
            'news', 
            'merchandise', 
            'pinned_news',
            'limited_event',
            'fakultas_stats',
            'total_lulusan',
            'total_fakultas'
        ));
    }

    public function event()
    {
        $event = Event::orderBy('tanggal_dilaksanakan', 'desc')
            ->paginate(10);
        return view('land.pages.event', compact('event'));
    }

    public function event_read($slug)
    {
        $event = Event::where('slug', $slug)
            ->first();
        if (!$event) return abort(404);
        $event->increment('dilihat');
        return view('land.pages.event_read', compact('event'));
    }

    public function news()
    {
        $page = $_GET['page'] ?? 1;
        $per_page = 10;
        
        $news = collect([]);
        $total_beritas = 0;
        
        // Cache key includes page number to cache each page separately
        $cacheKey = 'external_news_page_' . $page;
        
        $apiData = \Cache::remember($cacheKey, 60, function () use ($per_page, $page) {
            try {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://berita-unand.mediatamaweb.co.id/api/berita.php?type=alumni', [
                    'verify' => false,
                    'timeout' => 2 // Reduced timeout
                ]);
                $decoded = json_decode($response->getBody()->getContents());
                if ($decoded && isset($decoded->data)) {
                    $output = collect($decoded->data);
                    return [
                        'total' => $output->count(),
                        'data' => $output->skip($per_page * ($page - 1))->take($per_page)
                    ];
                }
            } catch (\Exception $e) {
                \Log::warning('News API failed: ' . $e->getMessage());
            }
            return null;
        });

        if ($apiData) {
            $total_beritas = $apiData['total'];
            $news = $apiData['data'];
        } else {
             // Fallback to local DB
             $total_beritas = News::count();
             $news = News::orderBy('tanggal_publish', 'DESC')
                 ->skip($per_page * ($page - 1))
                 ->take($per_page)
                 ->get();
        }

        return view('land.pages.news', compact('news', 'total_beritas', 'page', 'per_page'));
    }

    public function news_read($slug)
    {
        $news = News::where('slug', $slug)
            ->first();
        if (!$news) return abort(404);
        $news->increment('dilihat');
        return view('land.pages.news_read', compact('news'));
    }

    public function story()
    {
        $story = StorySuccess::orderBy('tanggal_publish', 'DESC')
            ->get();
        return view('land.pages.story', compact('story'));
    }

    public function story_read($slug)
    {
        $story = StorySuccess::where('slug', $slug)
            ->first();
        if (!$story) return abort(404);
        $story->increment('dilihat');
        return view('land.pages.story_read', compact('story'));
    }

    public function merchandise()
    {
        $banyak_dilihat = Merchandise::orderBy('dilihat', 'DESC')
            ->get();
        $terakhir_ditambahkan = Merchandise::orderBy('created_at', 'DESC')
            ->get();
        return view('land.pages.merchandise', compact('banyak_dilihat', 'terakhir_ditambahkan'));
    }

    /**
     * Display donation page (formerly known as "Wakaf")
     * 
     * LEGACY NOTE: Display text changed to "Donasi" for modern terminology,
     * but internal structure remains "wakaf" for backward compatibility:
     * - Route: land.wakaf (unchanged)
     * - Model: Wakaf (unchanged)
     * - Table: wakafs (unchanged)
     * - Column: nominal_wakaf (unchanged)
     * - Folder: public/upload/wakaf_fotos/ (unchanged)
     * 
     * This is a soft change - UI only, zero database migration required.
     * 
     * @return \Illuminate\View\View
     */
    public function wakaf()
    {
        // Fetch all donations ordered by amount (descending)
        $wakafs = Wakaf::orderBy('nominal_wakaf', 'desc')->get();
        return view('land.pages.wakaf', ['wakafs' => $wakafs]);
    }

    public function merchandise_read($slug)
    {
        $merchandise = Merchandise::where('slug', $slug)
            ->first();
        if (!$merchandise) return abort(404);
        $merchandise->increment('dilihat');

        $banyak_dilihat = Merchandise::orderBy('dilihat', 'DESC')
            ->where('id', '!=', $merchandise->id)
            ->limit(8)
            ->get();
        $terakhir_ditambahkan = Merchandise::orderBy('created_at', 'DESC')
            ->where('id', '!=', $merchandise->id)
            ->limit(8)
            ->get();

        return view('land.pages.merchandise_read', compact('merchandise', 'banyak_dilihat', 'terakhir_ditambahkan'));
    }

    public function career()
    {
        $career = Loker::get();
        return view('land.pages.career', compact('career'));
    }

    public function career_read($id)
    {
        $career = Loker::where('id', $id)->first();
        if (!$career) return abort(404);
        return view('land.pages.career_read', compact('career'));
    }

    public function struktur()
    {
        $struktur = Struktur::get();
        return view('land.pages.struktur', compact('struktur'));
    }

    public function profile()
    {
        $config = Configuration::first();
        return view('land.pages.profile', compact('config'));
    }
}
