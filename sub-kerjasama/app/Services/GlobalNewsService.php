<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class GlobalNewsService
{
    private const CONNECTION = 'global';
    private const TABLE = 'news';
    private const CATEGORY_TABLE = 'kategoris';
    private const CATEGORY_NAME = 'Kerja Sama';

    private const CATEGORY_CACHE_KEY = 'global_news_kerja_sama_category_id';
    private const CATEGORY_CACHE_TTL = 3600;

    /**
     * Berita terbaru kategori Kerja Sama.
     */
    public function recent(int $limit, int $offset = 0): Collection
    {
        return $this->safe(
            fn () => $this->baseQuery()
                ->orderByDesc('tanggal')
                ->offset($offset)
                ->limit($limit)
                ->get(),
            new Collection()
        );
    }

    /**
     * Jumlah seluruh berita kategori Kerja Sama.
     */
    public function countRecent(): int
    {
        return $this->safe(
            fn () => $this->baseQuery()->count(),
            0
        );
    }

    /**
     * Berita populer kategori Kerja Sama.
     */
    public function popular(int $limit): Collection
    {
        return $this->safe(
            fn () => $this->baseQuery()
                ->orderByDesc('dilihat')
                ->limit($limit)
                ->get(),
            new Collection()
        );
    }

    /**
     * Query dasar berita kategori Kerja Sama.
     */
    private function baseQuery()
    {
        $categoryId = $this->resolveCategoryId();

        if ($categoryId === null) {
            Log::warning(
                'GlobalNewsService: kategori Kerja Sama tidak ditemukan.'
            );

            return DB::connection(self::CONNECTION)
                ->table(self::TABLE)
                ->whereRaw('1 = 0');
        }

        return DB::connection(self::CONNECTION)
            ->table(self::TABLE)
            ->where('id_kategori', $categoryId);
    }

    /**
     * Ambil ID kategori Kerja Sama dari database global.
     */
    private function resolveCategoryId(): ?int
    {
        $id = Cache::remember(
            self::CATEGORY_CACHE_KEY,
            self::CATEGORY_CACHE_TTL,
            fn () => DB::connection(self::CONNECTION)
                ->table(self::CATEGORY_TABLE)
                ->where('nama_kategori', self::CATEGORY_NAME)
                ->value('id')
        );

        return $id !== null ? (int) $id : null;
    }

    /**
     * Jalankan query dengan graceful degradation.
     */
    private function safe(\Closure $query, mixed $fallback): mixed
    {
        try {
            $result = $query();

            return $this->formatCollection($result);
        } catch (Throwable $e) {
            Log::error(
                'GlobalNewsService: koneksi/query ke DB global gagal.',
                [
                    'exception' => $e->getMessage(),
                ]
            );

            return $fallback;
        }
    }

    /**
     * Samakan format kontent dan tags dengan API lama.
     */
    private function formatCollection(Collection $items): Collection
    {
        return $items->map(function ($item) {
            if (isset($item->kontent)) {
                $original = $item->kontent;

                $kontent = substr(
                    strip_tags(htmlspecialchars_decode($original)),
                    0,
                    100
                );

                if (strlen($original) > 100) {
                    $kontent .= '...';
                }

                $item->kontent = $kontent;
            }

            if (isset($item->tags)) {
                $item->tags = $item->tags === null
                    ? []
                    : json_decode($item->tags, true);
            }

            return $item;
        });
    }
}

