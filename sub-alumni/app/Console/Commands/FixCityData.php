<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mahasiswa;

class FixCityData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'alumni:fix-city {--dry-run : Check changes without saving} {--force : Force re-process all records even if city is already set}';

    /**
     * The console command description.
     */
    protected $description = 'Backfill missing City data by utilizing "Rightmost Match" strategy on Address field';

    /**
     * City name prefixes to strip for alias matching
     */
    protected const CITY_PREFIXES = ['KABUPATEN ', 'KOTA ADM. ', 'KOTA '];

    /**
     * Common words to skip in district matching (too ambiguous)
     */
    protected const COMMON_WORDS = [
        // Directions
        'BARAT', 'TIMUR', 'SELATAN', 'UTARA', 'PUSAT', 'TENGAH',
        // Administrative
        'KOTA', 'KABUPATEN', 'KECAMATAN', 'DESA', 'KELURAHAN', 'PROVINSI',
        // Common suffixes
        'BARU', 'LAMA', 'JAYA', 'MAJU', 'INDAH', 'AGUNG', 'PANJANG', 'RAYA',
        // Minang administrative terms
        'JORONG', 'NAGARI', 'KORONG',
        // Short/ambiguous words that appear in street names
        'PINANG', 'TELAGA', 'TANJUNG', 'GUNUNG', 'SUNGAI', 'DANAU', 'PANTAI',
        'MUARA', 'LUBUK', 'BUKIT', 'LEMBAH', 'PADANG', 'SAWAH', 'KEBUN',
        // More street/place name fragments
        'PASAR', 'KAMPUNG', 'PERUMAHAN', 'KOMPLEK', 'BLOK'
    ];

    /**
     * Ambiguous district names that appear across many kabupaten
     * These require KEC prefix for safe inference
     */
    protected const AMBIGUOUS_DISTRICTS = [
        // Common "Sido-" pattern districts (very common in Java)
        'SIDOMULYO', 'SIDOHARJO', 'SIDOREJO', 'SIDODADI', 'SIDOMAKMUR', 'SIDOLUHUR',
        // Common "Suka-" pattern districts
        'SUKARAJA', 'SUKAMAJU', 'SUKAJADI', 'SUKARAME', 'SUKAMAKMUR', 'SUKARAMI',
        // Common "Sumber-" pattern districts
        'SUMBEREJO', 'SUMBERSARI', 'SUMBERJAYA', 'SUMBERAGUNG',
        // Common "Karang-" pattern districts
        'KARANGANYAR', 'KARANGSARI', 'KARANGJATI', 'KARANGASEM',
        // Common "Margo-" pattern districts
        'MARGOMULYO', 'MARGOSARI', 'MARGODADI', 'MARGOREJO',
        // Other very common names
        'WONOREJO', 'WONOSARI', 'NGADIREJO', 'SENDANGSARI', 'PATEMON',
        'KEDUNGWUNI', 'BANGUNREJO', 'KALIWUNGU', 'PURWODADI', 'PURWOSARI',
        'SUKODONO', 'SUKOLILO', 'BANJARMASIN', 'BANJAR'
    ];

    /**
     * IDN.json city name mapping for statistics compatibility
     * @var array<string, string>
     */
    protected array $idnCityNames = [];

    /**
     * Get path to local data file
     */
    protected function getLocalDataPath(string $file): string
    {
        $publicPath = public_path("data/{$file}.json");
        if (file_exists($publicPath)) {
            return $publicPath;
        }

        return storage_path("app/data/{$file}.json");
    }

    /**
     * Load IDN.json name mapping for statistics map compatibility
     */
    protected function loadIdnMapping(): void
    {
        $idnJsonPath = public_path('data/IDN.json');
        
        if (!file_exists($idnJsonPath)) {
            $this->warn("IDN.json not found - will use Title Case format");
            return;
        }

        try {
            $idnData = json_decode(file_get_contents($idnJsonPath));
            foreach ($idnData->objects->IDN->geometries as $geo) {
                $name2 = $geo->properties->NAME_2;
                $upperName = strtoupper($name2);
                $this->idnCityNames[$upperName] = $name2;
                
                // Create alias without prefix for better matching
                $alias = trim(str_replace(self::CITY_PREFIXES, '', $upperName));
                if ($alias !== $upperName && !isset($this->idnCityNames[$alias])) {
                    $this->idnCityNames[$alias] = $name2;
                }
            }
            $this->info("Loaded IDN.json mapping: " . count($this->idnCityNames) . " city names");
        } catch (\Exception $e) {
            $this->warn("Could not load IDN.json: " . $e->getMessage());
        }
    }

    /**
     * Convert city name to IDN.json format for statistics compatibility
     */
    protected function toIdnFormat(string $cityName): string
    {
        $upper = strtoupper($cityName);
        
        // Direct match
        if (isset($this->idnCityNames[$upper])) {
            return $this->idnCityNames[$upper];
        }
        
        // Try without prefix
        $alias = trim(str_replace(self::CITY_PREFIXES, '', $upper));
        if (isset($this->idnCityNames[$alias])) {
            return $this->idnCityNames[$alias];
        }
        
        // Try with prefix variations
        foreach (['KOTA ', 'KABUPATEN '] as $prefix) {
            $withPrefix = $prefix . $alias;
            if (isset($this->idnCityNames[$withPrefix])) {
                return $this->idnCityNames[$withPrefix];
            }
        }
        
        // Fallback: Convert to Title Case
        return ucwords(strtolower($cityName));
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        $force = $this->option('force');

        if ($isDryRun) {
            $this->warn("RUNNING IN DRY-RUN MODE. NO CHANGES WILL BE SAVED.");
        }

        // 1. Load Data from local JSON files
        $this->info("Loading Reference Data from local files...");
        
        $provPath = $this->getLocalDataPath('provinces');
        $cityPath = $this->getLocalDataPath('regencies');
        $distPath = $this->getLocalDataPath('districts');
        
        if (!file_exists($provPath) || !file_exists($cityPath) || !file_exists($distPath)) {
            $this->error("Local data files not found! Please run: php artisan wilayah:download");
            return 1;
        }
        
        try {
            $provinces = json_decode(file_get_contents($provPath), true);
            $cities = json_decode(file_get_contents($cityPath), true);
            $districts = json_decode(file_get_contents($distPath), true);
        } catch (\Exception $e) {
            $this->error("Failed to read local data: " . $e->getMessage()); 
            return 1;
        }

        $this->info("Loaded: " . count($provinces) . " Prov, " . count($cities) . " Cities, " . count($districts) . " Dists.");

        // Load IDN.json mapping for statistics compatibility
        $this->loadIdnMapping();

        // ==========================================
        // 2. DATA PREPARATION
        // ==========================================

        // Province Keywords: NAME -> ID
        $provKeywords = [];
        foreach ($provinces as $p) {
            $name = strtoupper($p['name']);
            $provKeywords[$name] = $p['code'];
            // Add alias without "PROVINSI"
            $alias = str_replace('PROVINSI ', '', $name);
            if ($alias !== $name) $provKeywords[$alias] = $p['code'];
        }
        uksort($provKeywords, fn($a, $b) => strlen($b) - strlen($a));

        // City Maps
        $cityIdToProvId = [];
        $cityIdToName = [];
        $citiesByProv = [];      // [prov_id][keyword] = officialName
        $cityKeywordsGlobal = []; // [keyword] = [officialName => count]
        
        foreach ($cities as $city) {
            $name = strtoupper($city['name']);
            $id = $city['code'];
            $provId = $city['province_code'];
            
            $cityIdToProvId[$id] = $provId;
            $cityIdToName[$id] = $name;

            // Add to scoped map
            if (!isset($citiesByProv[$provId])) $citiesByProv[$provId] = [];
            $citiesByProv[$provId][$name] = $name;

            // Add to global candidates
            if (!isset($cityKeywordsGlobal[$name])) $cityKeywordsGlobal[$name] = [];
            $cityKeywordsGlobal[$name][$name] = true;

            // Alias without prefix
            $alias = trim(str_replace(self::CITY_PREFIXES, '', $name));
            if ($alias !== $name && strlen($alias) > 3) {
                $citiesByProv[$provId][$alias] = $name;
                if (!isset($cityKeywordsGlobal[$alias])) $cityKeywordsGlobal[$alias] = [];
                $cityKeywordsGlobal[$alias][$name] = true;
            }
        }

        // Finalize unique global cities
        $citiesGlobal = [];
        foreach ($cityKeywordsGlobal as $kw => $targets) {
            if (count($targets) === 1) {
                $citiesGlobal[$kw] = array_key_first($targets);
            }
        }
        uksort($citiesGlobal, fn($a, $b) => strlen($b) - strlen($a));
        foreach ($citiesByProv as &$m) uksort($m, fn($a, $b) => strlen($b) - strlen($a));

        // District Maps - KEY STRUCTURE: districtToCity[keyword] = cityName (for parent-child validation)
        $districtsByProv = [];     // [prov_id][keyword] = cityName
        $districtToCity = [];       // [distKeyword] = [cityName => true] (for fallback validation)
        $districtsByCityName = []; // [cityName][keyword] = true (for validation)
        
        // Use constants for common words and ambiguous districts
        $commonWords = array_flip(self::COMMON_WORDS);
        $ambiguousDistrictNames = array_flip(self::AMBIGUOUS_DISTRICTS);

        foreach ($districts as $dist) {
            $name = strtoupper($dist['name']);
            $regencyId = $dist['regency_code'];
            
            if (!isset($cityIdToProvId[$regencyId])) continue;
            // Increase minimum length to 5 to avoid short ambiguous words
            if (strlen($name) <= 4 || isset($commonWords[$name])) continue;
            
            $provId = $cityIdToProvId[$regencyId];
            $cityName = $cityIdToName[$regencyId];

            // Scoped by Province
            if (!isset($districtsByProv[$provId])) $districtsByProv[$provId] = [];
            $districtsByProv[$provId][$name] = $cityName;

            // For parent-child validation (global)
            if (!isset($districtToCity[$name])) $districtToCity[$name] = [];
            $districtToCity[$name][$cityName] = true;

            // Keyed by City Name
            if (!isset($districtsByCityName[$cityName])) $districtsByCityName[$cityName] = [];
            $districtsByCityName[$cityName][$name] = true;
        }

        // Build unique districts map (for Strategy C - district-only inference)
        $uniqueDistricts = []; // [distName] = cityName (only if unique)
        foreach ($districtToCity as $distName => $cities) {
            if (count($cities) === 1) {
                $uniqueDistricts[$distName] = array_key_first($cities);
            }
        }
        uksort($uniqueDistricts, fn($a, $b) => strlen($b) - strlen($a));

        foreach ($districtsByProv as &$m) uksort($m, fn($a, $b) => strlen($b) - strlen($a));

        $this->info("Indexing Complete.");

        // ==========================================
        // 3. EXECUTION
        // ==========================================
        $query = Mahasiswa::query();
        if (!$force) {
            $query->where(function ($q) {
                $q->whereNull('kota')->orWhere('kota', '')->orWhere('kota', 'LIKE', '%Loading%');
            });
        }
        $query->whereNotNull('alamat')->where('alamat', '!=', '');
        
        // Only process records where negara is empty OR Indonesia
        // Skip foreign countries entirely to prevent false positive detection
        $query->where(function ($q) {
            $q->whereNull('negara')
              ->orWhere('negara', '')
              ->orWhereRaw('UPPER(negara) = ?', ['INDONESIA']);
        });
        
        // Count skipped foreign records for info
        $foreignQuery = Mahasiswa::query();
        if (!$force) {
            $foreignQuery->where(function ($q) {
                $q->whereNull('kota')->orWhere('kota', '')->orWhere('kota', 'LIKE', '%Loading%');
            });
        }
        $foreignQuery->whereNotNull('alamat')->where('alamat', '!=', '')
                     ->whereNotNull('negara')
                     ->where('negara', '!=', '')
                     ->whereRaw('UPPER(negara) != ?', ['INDONESIA']);
        $skippedForeignCount = $foreignQuery->count();
        
        if ($skippedForeignCount > 0) {
            $this->warn("Skipping {$skippedForeignCount} records with foreign negara (non-Indonesia).");
        }

        $count = $query->count();
        $this->info("Processing {$count} students...");
        
        if ($count === 0) return 0;

        $this->output->progressStart($count);
        $greenCount = 0; $yellowCount = 0; $redCount = 0;
        $greenLogs = []; $yellowLogs = []; // Collect for sorted output

        $self = $this; // For use inside closure
        $query->chunkById(200, function ($students) use (
            $provKeywords, $citiesByProv, $citiesGlobal,
            $districtsByProv, $districtToCity, $districtsByCityName, $uniqueDistricts,
            $ambiguousDistrictNames, $self,
            $isDryRun, &$greenCount, &$yellowCount, &$redCount, &$greenLogs, &$yellowLogs
        ) {
            foreach ($students as $m) {
                $orgAlamat = strtoupper($m->alamat);
                // Normalize abbreviations
                $alamat = str_replace(
                    ['KAB. ', 'KC. ', 'KEC. ', 'KEL. ', 'PROV. ', 'PROPINSI '], 
                    ['KABUPATEN ', 'KECAMATAN ', 'KECAMATAN ', 'KELURAHAN ', 'PROVINSI ', 'PROVINSI '], 
                    $orgAlamat
                );
                // Normalize common city abbreviations (word boundary aware)
                $alamat = preg_replace('/\bPDG\b/', 'KOTA PADANG', $alamat);
                $alamat = preg_replace('/\bJKT\b/', 'JAKARTA', $alamat);
                $alamat = preg_replace('/\bBDG\b/', 'KOTA BANDUNG', $alamat);
                $alamat = preg_replace('/\bSBY\b/', 'KOTA SURABAYA', $alamat);
                $alamat = preg_replace('/\bSMG\b/', 'KOTA SEMARANG', $alamat);
                $alamat = preg_replace('/\bMDN\b/', 'KOTA MEDAN', $alamat);
                $alamat = preg_replace('/\bMKS\b/', 'KOTA MAKASSAR', $alamat);
                $alamat = preg_replace('/\bPKU\b/', 'KOTA PEKANBARU', $alamat);
                $alamat = preg_replace('/\bBKS\b/', 'KOTA BEKASI', $alamat);
                $alamat = preg_replace('/\bSUMBAR\b/', 'SUMATERA BARAT', $alamat);
                $alamat = preg_replace('/\bSUMUT\b/', 'SUMATERA UTARA', $alamat);
                $alamat = preg_replace('/\bSUMSEL\b/', 'SUMATERA SELATAN', $alamat);
                $alamat = preg_replace('/\bJATIM\b/', 'JAWA TIMUR', $alamat);
                $alamat = preg_replace('/\bJATENG\b/', 'JAWA TENGAH', $alamat);
                $alamat = preg_replace('/\bJABAR\b/', 'JAWA BARAT', $alamat);

                $resultCity = null;
                $resultDist = null;
                $resultProv = null;
                $tag = "";

                // Helper: Exact word boundary check
                $isExactWord = function($text, $keyword, $pos) {
                    $before = ($pos === 0) || !ctype_alpha(substr($text, $pos - 1, 1));
                    $after = ($pos + strlen($keyword) >= strlen($text)) || !ctype_alpha(substr($text, $pos + strlen($keyword), 1));
                    return $before && $after;
                };

                // Helper: Find rightmost longest match
                $findMatch = function($text, $keywords) use ($isExactWord) {
                    $bestMatch = null; $bestPos = -1; $bestLen = -1;
                    foreach ($keywords as $kw => $val) {
                        $pos = strrpos($text, $kw);
                        if ($pos !== false && $isExactWord($text, $kw, $pos)) {
                            if ($pos > $bestPos || ($pos === $bestPos && strlen($kw) > $bestLen)) {
                                $bestPos = $pos; $bestLen = strlen($kw);
                                $bestMatch = ['keyword' => $kw, 'value' => $val, 'pos' => $pos];
                            }
                        }
                    }
                    return $bestMatch;
                };

                // Helper: Check if a city match is embedded within a kelurahan/desa name
                // This prevents false positives like "KEL. AEK KOTA BATU" matching "KOTA BATU"
                $isPartOfKelurahan = function($text, $cityKeyword, $pos) {
                    // Look at text before the city keyword match
                    $before = substr($text, 0, $pos);
                    
                    // Pattern: KEL./KELURAHAN/DESA followed by any text, then our keyword
                    // e.g., "KEL. AEK " before "KOTA BATU" means KOTA BATU is part of kelurahan name
                    if (preg_match('/(KEL\.|KELURAHAN|DESA)\s+\S+\s*$/i', $before)) {
                        return true;
                    }
                    
                    // Also check if the keyword starts immediately after KEL./KELURAHAN/DESA
                    // e.g., "KEL. KOTA BATU" (kelurahan name itself starts with KOTA)
                    if (preg_match('/(KEL\.|KELURAHAN|DESA)\s*$/i', $before)) {
                        return true;
                    }
                    
                    return false;
                };

                // Helper: Check if a short city keyword is part of a compound place name
                // This prevents false positives like "SURAU BATU", "BATU GADANG", "BATU AMPA"
                $isPartOfCompoundName = function($text, $cityKeyword, $pos) {
                    // Only apply this check for short keywords without explicit KOTA/KABUPATEN prefix
                    $hasExplicitPrefix = str_starts_with($cityKeyword, 'KABUPATEN ') || 
                                         str_starts_with($cityKeyword, 'KOTA ') ||
                                         str_starts_with($cityKeyword, 'KOTA ADM. ');
                    
                    // If has explicit prefix, it's NOT a compound name issue
                    if ($hasExplicitPrefix) {
                        return false;
                    }
                    
                    // For short keywords (less than 8 chars), be extra careful
                    if (strlen($cityKeyword) < 8) {
                        $before = substr($text, 0, $pos);
                        $after = substr($text, $pos + strlen($cityKeyword));
                        
                        // Check if preceded by another word (compound name start)
                        // e.g., "SURAU BATU" - BATU is preceded by SURAU
                        // But allow if preceded by comma, KAB., KOTA, or similar delimiters
                        if (preg_match('/[A-Z]{3,}\s*$/i', $before)) {
                            // Check if the preceding text is not a valid delimiter
                            if (!preg_match('/(,|KAB\.|KABUPATEN|KOTA|PROVINSI|PROV\.)\s*$/i', $before)) {
                                return true;
                            }
                        }
                        
                        // Check if preceded by place abbreviations that indicate local place names
                        // LB. = Lubuk, KP. = Kampung, DS. = Dusun, DSN. = Dusun, etc.
                        // e.g., "LB.BATU" or "KP. BATU" means Lubuk Batu or Kampung Batu, not Kota Batu
                        if (preg_match('/(LB\.|LUBUK|KP\.|KAMPUNG|DS\.|DSN\.|DUSUN|JOR\.|JORONG|NGR\.|NAGARI|SMP\.|SIMPANG)\s*$/i', $before)) {
                            return true;
                        }
                        
                        // Check if followed by another word (compound name end)  
                        // e.g., "BATU GADANG" - BATU is followed by GADANG
                        // Allow if followed by comma, province name, or nothing
                        if (preg_match('/^\s+[A-Z]{3,}/i', $after)) {
                            // Check if next word looks like part of compound name
                            if (!preg_match('/^\s*(,|SUMATERA|JAWA|KALIMANTAN|SULAWESI|BALI|PAPUA|NTT|NTB|ACEH|RIAU|JAMBI|LAMPUNG|BENGKULU|MALUKU)/i', $after)) {
                                return true;
                            }
                        }
                        
                        // Check if followed by Roman numerals (I, II, III, IV, V, VI, VII, VIII, IX, X)
                        // e.g., "BATU IX" is likely a block/RT/RW number, not city name
                        if (preg_match('/^\s+(I{1,3}|IV|VI{0,3}|IX|X)\b/i', $after)) {
                            return true;
                        }
                    }
                    
                    return false;
                };

                // Helper: Find city match, excluding false positives from kelurahan names and compound names
                $findCityMatch = function($text, $keywords) use ($isExactWord, $isPartOfKelurahan, $isPartOfCompoundName) {
                    $bestMatch = null; $bestPos = -1; $bestLen = -1;
                    foreach ($keywords as $kw => $val) {
                        $pos = strrpos($text, $kw);
                        if ($pos !== false && $isExactWord($text, $kw, $pos)) {
                            // Skip if this match is part of a kelurahan/desa name
                            if ($isPartOfKelurahan($text, $kw, $pos)) {
                                continue;
                            }
                            // Skip if this match is part of a compound place name
                            if ($isPartOfCompoundName($text, $kw, $pos)) {
                                continue;
                            }
                            if ($pos > $bestPos || ($pos === $bestPos && strlen($kw) > $bestLen)) {
                                $bestPos = $pos; $bestLen = strlen($kw);
                                $bestMatch = ['keyword' => $kw, 'value' => $val, 'pos' => $pos];
                            }
                        }
                    }
                    return $bestMatch;
                };

                // ==========================================
                // STRATEGY A: Province-based (strict)
                // ==========================================
                $provMatch = $findMatch($alamat, $provKeywords);
                
                if ($provMatch) {
                    $resultProv = $provMatch['keyword'];
                    $provId = $provMatch['value'];
                    
                    // Search City in Province (use findCityMatch to avoid kelurahan false positives)
                    $cityMap = $citiesByProv[$provId] ?? [];
                    $cityMatch = $findCityMatch($alamat, $cityMap);
                    
                    if ($cityMatch) {
                        $resultCity = $cityMatch['value'];
                        
                        // Search District in Province (validate against city)
                        $distMap = $districtsByProv[$provId] ?? [];
                        foreach ($distMap as $distKw => $distCityName) {
                            if ($distCityName !== $resultCity) continue;
                            if (strrpos($alamat, $distKw) !== false) {
                                $resultDist = $distKw;
                                break;
                            }
                        }
                        
                        // GREEN: Prov + City + Dist
                        if ($resultDist) {
                            $tag = "[GREEN]";
                        } else {
                            // Check if keyword has explicit prefix
                            $keyword = $cityMatch['keyword'];
                            $hasExplicitPrefix = str_starts_with($keyword, 'KABUPATEN ') || 
                                                 str_starts_with($keyword, 'KOTA ') ||
                                                 str_starts_with($keyword, 'KOTA ADM. ');
                            
                            if ($hasExplicitPrefix) {
                                // GREEN: Prov + Explicit City prefix
                                $tag = "[GREEN]";
                            } else {
                                // YELLOW: Prov + City (short name, no Dist)
                                $tag = "[YELLOW]";
                            }
                        }
                    }
                }

                // ==========================================
                // STRATEGY B: Fallback - City + District (no Province)
                // ==========================================
                if (!$resultCity) {
                    // Try to find City globally (use findCityMatch to avoid kelurahan false positives)
                    $cityMatch = $findCityMatch($alamat, $citiesGlobal);
                    
                    if ($cityMatch) {
                        $candidateCity = $cityMatch['value'];
                        
                        // Look for any district that belongs to this city
                        $validDistricts = $districtsByCityName[$candidateCity] ?? [];
                        $foundDist = null;
                        
                        foreach ($validDistricts as $distKw => $_) {
                            if (strrpos($alamat, $distKw) !== false) {
                                $foundDist = $distKw;
                                break;
                            }
                        }
                        
                        if ($foundDist) {
                            // GREEN: City + Dist (parent-child validated)
                            $resultCity = $candidateCity;
                            $resultDist = $foundDist;
                            $tag = "[GREEN]";
                        } else {
                            // Check if keyword has explicit prefix (KABUPATEN/KOTA)
                            $keyword = $cityMatch['keyword'];
                            $hasExplicitPrefix = str_starts_with($keyword, 'KABUPATEN ') || 
                                                 str_starts_with($keyword, 'KOTA ') ||
                                                 str_starts_with($keyword, 'KOTA ADM. ');
                            
                            if ($hasExplicitPrefix) {
                                // GREEN: Explicit prefix means user intent is clear
                                $resultCity = $candidateCity;
                                $tag = "[GREEN]";
                            } else {
                                // YELLOW: Only short name, no dist validation
                                $resultCity = $candidateCity;
                                $tag = "[YELLOW]";
                            }
                        }
                    }
                }

                // ==========================================
                // STRATEGY C: District-only Inference (unique districts)
                // ==========================================
                if (!$resultCity) {
                    // Try to find a UNIQUE district
                    $distMatch = $findMatch($alamat, $uniqueDistricts);
                    
                    if ($distMatch) {
                        $pos = $distMatch['pos'];
                        $kw = $distMatch['keyword'];
                        
                        // Check if this looks like a street name (preceded by JL. or JALAN)
                        $isStreetName = false;
                        $before = substr($alamat, 0, $pos);
                        if (preg_match('/(JL\.|JALAN)\s*$/i', $before)) {
                            $isStreetName = true;
                        }
                        
                        // Check for KEC./KECAMATAN prefix
                        $hasKecPrefix = (bool) preg_match('/(KEC\.|KECAMATAN)\s*$/i', $before);
                        
                        // Check if district name is in ambiguous blacklist
                        $isAmbiguous = isset($ambiguousDistrictNames[$kw]);
                        
                        if (!$isStreetName) {
                            if ($hasKecPrefix) {
                                // Has explicit KEC prefix = HIGH confidence
                                $resultCity = $distMatch['value'];
                                $resultDist = $kw;
                                $tag = "[GREEN]";
                            } elseif ($isAmbiguous) {
                                // Ambiguous name without KEC prefix = needs review
                                $resultCity = $distMatch['value'];
                                $resultDist = $kw;
                                $tag = "[YELLOW]";
                            } elseif (strlen($kw) >= 8) {
                                // Long enough and not ambiguous = safe to infer
                                $resultCity = $distMatch['value'];
                                $resultDist = $kw;
                                $tag = "[GREEN]";
                            }
                        }
                    }
                }

                // ==========================================
                // RESULT PROCESSING
                // ==========================================
                $snippet = substr($orgAlamat, -50);
                $currentNegara = strtoupper(trim($m->negara ?? ''));
                
                if ($tag === "[GREEN]") {
                    // Convert to IDN.json format before saving
                    $formattedCity = $self->toIdnFormat($resultCity);
                    
                    // At this point, negara is either empty or Indonesia (filtered by query)
                    if (empty($currentNegara)) {
                        // Case A: Negara kosong → auto-fill Indonesia
                        if ($isDryRun) {
                            $greenLogs[] = " {$tag} ...{$snippet} -> {$formattedCity}" . ($resultDist ? " (Kec. {$resultDist})" : "") . " [+negara=Indonesia]";
                        } else {
                            $m->kota = $formattedCity;
                            $m->negara = 'Indonesia';
                            $m->save();
                        }
                        $greenCount++;
                    } else {
                        // Case B: Negara sudah Indonesia → update kota saja
                        if ($isDryRun) {
                            $greenLogs[] = " {$tag} ...{$snippet} -> {$formattedCity}" . ($resultDist ? " (Kec. {$resultDist})" : "");
                        } else {
                            $m->kota = $formattedCity;
                            $m->save();
                        }
                        $greenCount++;
                    }
                } elseif ($tag === "[YELLOW]") {
                    if ($isDryRun) {
                        $yellowLogs[] = " {$tag} ...{$snippet} -> {$resultCity} (NO DIST - NOT SAVED)";
                    }
                    $yellowCount++;
                } else {
                    $redCount++;
                }

                $this->output->progressAdvance();
            }
        });
        
        $this->output->progressFinish();
        $this->newLine();
        
        // Display sorted output
        if ($isDryRun) {
            // Show ALL YELLOW first
            $this->newLine();
            $this->warn("=== YELLOW MATCHES (All " . count($yellowLogs) . " - Need review) ===");
            foreach ($yellowLogs as $log) {
                $this->warn($log);
            }
            
            $this->newLine();
            // Show ALL GREEN
            $this->info("=== GREEN MATCHES (All " . count($greenLogs) . " - Will be saved) ===");
            foreach ($greenLogs as $log) {
                $this->line($log);
            }
            
            $this->newLine();
            // Show 30 YELLOW samples for quick review
            $this->warn("=== QUICK REVIEW: YELLOW SAMPLES (Last 30) ===");
            foreach (array_slice($yellowLogs, -30) as $log) {
                $this->warn($log);
            }
            $this->newLine();
        }
        
        $this->info("=== SUMMARY ===");
        $this->info("GREEN (Saved):         {$greenCount}");
        $this->warn("YELLOW (Review):       {$yellowCount}");
        $this->warn("FOREIGN (Skipped):     {$skippedForeignCount}");
        $this->error("RED (No match):        {$redCount}");
    }
}
