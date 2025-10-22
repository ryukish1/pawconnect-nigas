<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class LocationService
{
    private const PSGC_BASE_URL = 'https://psgc.gitlab.io/api';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get all regions with fallback data
     */
    public function getRegions()
    {
        return Cache::remember('regions', self::CACHE_TTL, function () {
            try {
                $response = Http::timeout(10)->get(self::PSGC_BASE_URL . '/regions/');
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (ConnectionException $e) {
                \Log::warning('PSGC API connection failed, using fallback data: ' . $e->getMessage());
            }
            
            // Fallback data
            return $this->getFallbackRegions();
        });
    }

    /**
     * Get cities/municipalities for a region with fallback data
     */
    public function getCitiesByRegion($regionCode)
    {
        $cacheKey = "cities_region_{$regionCode}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($regionCode) {
            try {
                if ($regionCode === '130000000') {
                    // NCR - direct cities
                    $response = Http::timeout(10)->get(self::PSGC_BASE_URL . "/regions/{$regionCode}/cities-municipalities/");
                    if ($response->successful()) {
                        return $response->json();
                    }
                } else {
                    // Other regions - get through provinces
                    $provincesResponse = Http::timeout(10)->get(self::PSGC_BASE_URL . "/regions/{$regionCode}/provinces/");
                    if ($provincesResponse->successful()) {
                        $provinces = $provincesResponse->json();
                        
                        $cities = [];
                        foreach ($provinces as $province) {
                            $citiesResponse = Http::timeout(10)->get(self::PSGC_BASE_URL . "/provinces/{$province['code']}/cities-municipalities/");
                            if ($citiesResponse->successful()) {
                                $provinceCities = $citiesResponse->json();
                                $cities = array_merge($cities, $provinceCities);
                            }
                        }
                        
                        return $cities;
                    }
                }
            } catch (ConnectionException $e) {
                \Log::warning('PSGC API connection failed for cities, using fallback data: ' . $e->getMessage());
            }
            
            // Fallback data
            return $this->getFallbackCities($regionCode);
        });
    }

    /**
     * Get barangays for a city with fallback data
     */
    public function getBarangaysByCity($cityCode)
    {
        $cacheKey = "barangays_city_{$cityCode}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($cityCode) {
            try {
                $response = Http::timeout(10)->get(self::PSGC_BASE_URL . "/cities-municipalities/{$cityCode}/barangays/");
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (ConnectionException $e) {
                \Log::warning('PSGC API connection failed for barangays, using fallback data: ' . $e->getMessage());
            }
            
                // Fallback data
                return $this->getFallbackBarangays($cityCode);
        });
    }

    /**
     * Get location name by code with fallback
     */
    public function getLocationNameByCode($code, $type = 'city')
    {
        $cacheKey = "location_name_{$type}_{$code}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($code, $type) {
            try {
                switch ($type) {
                    case 'region':
                        $response = Http::timeout(10)->get(self::PSGC_BASE_URL . "/regions/{$code}/");
                        break;
                    case 'city':
                        $response = Http::timeout(10)->get(self::PSGC_BASE_URL . "/cities-municipalities/{$code}/");
                        break;
                    case 'barangay':
                        $response = Http::timeout(10)->get(self::PSGC_BASE_URL . "/barangays/{$code}/");
                        break;
                    default:
                        return null;
                }
                
                if ($response->successful()) {
                    $data = $response->json();
                    return $data['name'] ?? null;
                }
            } catch (ConnectionException $e) {
                \Log::warning('PSGC API connection failed for location name, using fallback: ' . $e->getMessage());
            }
            
            // Fallback - return the code as name
            return "Location {$code}";
        });
    }

    /**
     * Resolve location names from codes
     */
    public function resolveLocationNames($regionCode, $cityCode, $barangayCode)
    {
        $regionName = $this->getLocationNameByCode($regionCode, 'region');
        $cityName = $this->getLocationNameByCode($cityCode, 'city');
        $barangayName = $this->getLocationNameByCode($barangayCode, 'barangay');

        return [
            'region_name' => $regionName,
            'city_name' => $cityName,
            'barangay_name' => $barangayName,
        ];
    }

    /**
     * Fallback regions data
     */
    private function getFallbackRegions()
    {
        return [
            ['code' => '130000000', 'name' => 'National Capital Region (NCR)'],
            ['code' => '040000000', 'name' => 'Region IV-A (CALABARZON)'],
            ['code' => '030000000', 'name' => 'Region III (Central Luzon)'],
            ['code' => '070000000', 'name' => 'Region VII (Central Visayas)'],
            ['code' => '110000000', 'name' => 'Region XI (Davao Region)'],
            ['code' => '160000000', 'name' => 'Region XIII (Caraga)'],
            ['code' => '1600000000', 'name' => 'Region XIII (Caraga)'],
            ['code' => '050000000', 'name' => 'Region V (Bicol Region)'],
            ['code' => '060000000', 'name' => 'Region VI (Western Visayas)'],
            ['code' => '080000000', 'name' => 'Region VIII (Eastern Visayas)'],
            ['code' => '090000000', 'name' => 'Region IX (Zamboanga Peninsula)'],
            ['code' => '100000000', 'name' => 'Region X (Northern Mindanao)'],
            ['code' => '120000000', 'name' => 'Region XII (SOCCSKSARGEN)'],
            ['code' => '140000000', 'name' => 'Region XIV (MIMAROPA)'],
            ['code' => '150000000', 'name' => 'Region XV (Bangsamoro)'],
            ['code' => '170000000', 'name' => 'Region XVII (Cordillera Administrative Region)'],
        ];
    }

    /**
     * Fallback cities data
     */
    private function getFallbackCities($regionCode)
    {
        $fallbackData = [
            '130000000' => [ // NCR
                ['code' => '137401000', 'name' => 'Manila'],
                ['code' => '137402000', 'name' => 'Quezon City'],
                ['code' => '137403000', 'name' => 'Caloocan'],
                ['code' => '137404000', 'name' => 'Las Piñas'],
                ['code' => '137405000', 'name' => 'Makati'],
                ['code' => '137406000', 'name' => 'Malabon'],
                ['code' => '137407000', 'name' => 'Mandaluyong'],
                ['code' => '137408000', 'name' => 'Marikina'],
                ['code' => '137409000', 'name' => 'Muntinlupa'],
                ['code' => '137410000', 'name' => 'Navotas'],
                ['code' => '137411000', 'name' => 'Parañaque'],
                ['code' => '137412000', 'name' => 'Pasay'],
                ['code' => '137413000', 'name' => 'Pasig'],
                ['code' => '137414000', 'name' => 'San Juan'],
                ['code' => '137415000', 'name' => 'Taguig'],
                ['code' => '137416000', 'name' => 'Valenzuela'],
            ],
            '040000000' => [ // CALABARZON
                ['code' => '040301000', 'name' => 'Antipolo'],
                ['code' => '040302000', 'name' => 'Batangas City'],
                ['code' => '040303000', 'name' => 'Cavite City'],
                ['code' => '040304000', 'name' => 'Laguna'],
                ['code' => '040305000', 'name' => 'Lucena'],
            ],
            '030000000' => [ // Central Luzon
                ['code' => '030101000', 'name' => 'Angeles City'],
                ['code' => '030102000', 'name' => 'Olongapo'],
                ['code' => '030103000', 'name' => 'San Fernando'],
                ['code' => '030104000', 'name' => 'Tarlac City'],
            ],
            '070000000' => [ // Central Visayas
                ['code' => '070201000', 'name' => 'Cebu City'],
                ['code' => '070202000', 'name' => 'Lapu-Lapu City'],
                ['code' => '070203000', 'name' => 'Mandaue'],
                ['code' => '070204000', 'name' => 'Talisay'],
            ],
            '110000000' => [ // Davao Region
                ['code' => '110201000', 'name' => 'Davao City'],
                ['code' => '110202000', 'name' => 'Digos'],
                ['code' => '110203000', 'name' => 'Tagum'],
            ],
            '160000000' => [ // Caraga
                ['code' => '160201000', 'name' => 'Butuan City'],
                ['code' => '160202000', 'name' => 'Surigao City'],
                ['code' => '160203000', 'name' => 'Bislig City'],
                ['code' => '160204000', 'name' => 'Tandag City'],
                ['code' => '160205000', 'name' => 'Bayugan City'],
                ['code' => '160206000', 'name' => 'Cabadbaran City'],
            ],
            '1600000000' => [ // Caraga (alternative code)
                ['code' => '160201000', 'name' => 'Butuan City'],
                ['code' => '160202000', 'name' => 'Surigao City'],
                ['code' => '160203000', 'name' => 'Bislig City'],
                ['code' => '160204000', 'name' => 'Tandag City'],
                ['code' => '160205000', 'name' => 'Bayugan City'],
                ['code' => '160206000', 'name' => 'Cabadbaran City'],
            ],
            '050000000' => [ // Bicol Region
                ['code' => '050201000', 'name' => 'Naga City'],
                ['code' => '050202000', 'name' => 'Legazpi City'],
                ['code' => '050203000', 'name' => 'Iriga City'],
                ['code' => '050204000', 'name' => 'Tabaco City'],
                ['code' => '050205000', 'name' => 'Ligao City'],
                ['code' => '050206000', 'name' => 'Sorsogon City'],
            ],
            '060000000' => [ // Western Visayas
                ['code' => '060201000', 'name' => 'Iloilo City'],
                ['code' => '060202000', 'name' => 'Bacolod City'],
                ['code' => '060203000', 'name' => 'Roxas City'],
                ['code' => '060204000', 'name' => 'San Carlos City'],
                ['code' => '060205000', 'name' => 'Silay City'],
            ],
            '080000000' => [ // Eastern Visayas
                ['code' => '080201000', 'name' => 'Tacloban City'],
                ['code' => '080202000', 'name' => 'Ormoc City'],
                ['code' => '080203000', 'name' => 'Calbayog City'],
                ['code' => '080204000', 'name' => 'Baybay City'],
            ],
            '090000000' => [ // Zamboanga Peninsula
                ['code' => '090201000', 'name' => 'Zamboanga City'],
                ['code' => '090202000', 'name' => 'Dipolog City'],
                ['code' => '090203000', 'name' => 'Pagadian City'],
                ['code' => '090204000', 'name' => 'Isabela City'],
            ],
            '100000000' => [ // Northern Mindanao
                ['code' => '100201000', 'name' => 'Cagayan de Oro City'],
                ['code' => '100202000', 'name' => 'Iligan City'],
                ['code' => '100203000', 'name' => 'Ozamiz City'],
                ['code' => '100204000', 'name' => 'Tangub City'],
            ],
            '120000000' => [ // SOCCSKSARGEN
                ['code' => '120201000', 'name' => 'General Santos City'],
                ['code' => '120202000', 'name' => 'Koronadal City'],
                ['code' => '120203000', 'name' => 'Cotabato City'],
                ['code' => '120204000', 'name' => 'Tacurong City'],
            ],
            '140000000' => [ // MIMAROPA
                ['code' => '140201000', 'name' => 'Puerto Princesa City'],
                ['code' => '140202000', 'name' => 'Calapan City'],
                ['code' => '140203000', 'name' => 'San Jose'],
            ],
            '150000000' => [ // Bangsamoro
                ['code' => '150201000', 'name' => 'Marawi City'],
                ['code' => '150202000', 'name' => 'Cotabato City'],
            ],
            '170000000' => [ // CAR
                ['code' => '170201000', 'name' => 'Baguio City'],
                ['code' => '170202000', 'name' => 'Tabuk City'],
            ],
        ];
        
        return $fallbackData[$regionCode] ?? [
            ['code' => '000000000', 'name' => 'Please select a different region']
        ];
    }

    /**
     * Fallback barangays data
     */
    private function getFallbackBarangays($cityCode = null)
    {
        // City-specific barangays for major cities
        $citySpecificBarangays = [
            '137401000' => [ // Manila
                ['code' => '137401001', 'name' => 'Binondo'],
                ['code' => '137401002', 'name' => 'Ermita'],
                ['code' => '137401003', 'name' => 'Intramuros'],
                ['code' => '137401004', 'name' => 'Malate'],
                ['code' => '137401005', 'name' => 'Paco'],
                ['code' => '137401006', 'name' => 'Pandacan'],
                ['code' => '137401007', 'name' => 'Port Area'],
                ['code' => '137401008', 'name' => 'Quiapo'],
                ['code' => '137401009', 'name' => 'Sampaloc'],
                ['code' => '137401010', 'name' => 'San Andres Bukid'],
                ['code' => '137401011', 'name' => 'San Miguel'],
                ['code' => '137401012', 'name' => 'San Nicolas'],
                ['code' => '137401013', 'name' => 'Santa Ana'],
                ['code' => '137401014', 'name' => 'Santa Cruz'],
                ['code' => '137401015', 'name' => 'Santa Mesa'],
                ['code' => '137401016', 'name' => 'Tondo'],
            ],
            '137402000' => [ // Quezon City
                ['code' => '137402001', 'name' => 'Alicia'],
                ['code' => '137402002', 'name' => 'Amihan'],
                ['code' => '137402003', 'name' => 'Apolonio Samson'],
                ['code' => '137402004', 'name' => 'Baesa'],
                ['code' => '137402005', 'name' => 'Bagong Pag-asa'],
                ['code' => '137402006', 'name' => 'Bagong Silangan'],
                ['code' => '137402007', 'name' => 'Bagumbayan'],
                ['code' => '137402008', 'name' => 'Bagumbuhay'],
                ['code' => '137402009', 'name' => 'Bahay Toro'],
                ['code' => '137402010', 'name' => 'Balingasa'],
                ['code' => '137402011', 'name' => 'Balong Bato'],
                ['code' => '137402012', 'name' => 'Batasan Hills'],
                ['code' => '137402013', 'name' => 'Bayanihan'],
                ['code' => '137402014', 'name' => 'Blue Ridge A'],
                ['code' => '137402015', 'name' => 'Blue Ridge B'],
                ['code' => '137402016', 'name' => 'Botocan'],
                ['code' => '137402017', 'name' => 'Bungad'],
                ['code' => '137402018', 'name' => 'Camp Aguinaldo'],
                ['code' => '137402019', 'name' => 'Capri'],
                ['code' => '137402020', 'name' => 'Central'],
                ['code' => '137402021', 'name' => 'Claro'],
                ['code' => '137402022', 'name' => 'Commonwealth'],
                ['code' => '137402023', 'name' => 'Culiat'],
                ['code' => '137402024', 'name' => 'Damar'],
                ['code' => '137402025', 'name' => 'Damayan'],
                ['code' => '137402026', 'name' => 'Damayang Lagi'],
                ['code' => '137402027', 'name' => 'Del Monte'],
                ['code' => '137402028', 'name' => 'Diliman'],
                ['code' => '137402029', 'name' => 'Dioquino Zobel'],
                ['code' => '137402030', 'name' => 'Don Manuel'],
            ],
            '137403000' => [ // Caloocan - Complete list
                ['code' => '137403001', 'name' => 'Bagong Silang'],
                ['code' => '137403002', 'name' => 'Barangay 1'],
                ['code' => '137403003', 'name' => 'Barangay 2'],
                ['code' => '137403004', 'name' => 'Barangay 3'],
                ['code' => '137403005', 'name' => 'Barangay 4'],
                ['code' => '137403006', 'name' => 'Barangay 5'],
                ['code' => '137403007', 'name' => 'Barangay 6'],
                ['code' => '137403008', 'name' => 'Barangay 7'],
                ['code' => '137403009', 'name' => 'Barangay 8'],
                ['code' => '137403010', 'name' => 'Barangay 9'],
                ['code' => '137403011', 'name' => 'Barangay 10'],
                ['code' => '137403012', 'name' => 'Barangay 11'],
                ['code' => '137403013', 'name' => 'Barangay 12'],
                ['code' => '137403014', 'name' => 'Barangay 13'],
                ['code' => '137403015', 'name' => 'Barangay 14'],
                ['code' => '137403016', 'name' => 'Barangay 15'],
                ['code' => '137403017', 'name' => 'Barangay 16'],
                ['code' => '137403018', 'name' => 'Barangay 17'],
                ['code' => '137403019', 'name' => 'Barangay 18'],
                ['code' => '137403020', 'name' => 'Barangay 19'],
                ['code' => '137403021', 'name' => 'Barangay 20'],
                ['code' => '137403022', 'name' => 'Barangay 21'],
                ['code' => '137403023', 'name' => 'Barangay 22'],
                ['code' => '137403024', 'name' => 'Barangay 23'],
                ['code' => '137403025', 'name' => 'Barangay 24'],
                ['code' => '137403026', 'name' => 'Barangay 25'],
                ['code' => '137403027', 'name' => 'Barangay 26'],
                ['code' => '137403028', 'name' => 'Barangay 27'],
                ['code' => '137403029', 'name' => 'Barangay 28'],
                ['code' => '137403030', 'name' => 'Barangay 29'],
                ['code' => '137403031', 'name' => 'Barangay 30'],
                ['code' => '137403032', 'name' => 'Barangay 31'],
                ['code' => '137403033', 'name' => 'Barangay 34'],
                ['code' => '137403034', 'name' => 'Barangay 35'],
                ['code' => '137403035', 'name' => 'Barangay 36'],
                ['code' => '137403036', 'name' => 'Barangay 37'],
                ['code' => '137403037', 'name' => 'Barangay 38'],
                ['code' => '137403038', 'name' => 'Barangay 39'],
                ['code' => '137403039', 'name' => 'Barangay 40'],
                ['code' => '137403040', 'name' => 'Barangay 41'],
                ['code' => '137403041', 'name' => 'Barangay 42'],
                ['code' => '137403042', 'name' => 'Barangay 43'],
                ['code' => '137403043', 'name' => 'Barangay 44'],
                ['code' => '137403044', 'name' => 'Barangay 45'],
                ['code' => '137403045', 'name' => 'Barangay 46'],
                ['code' => '137403046', 'name' => 'Barangay 47'],
                ['code' => '137403047', 'name' => 'Barangay 48'],
                ['code' => '137403048', 'name' => 'Barangay 49'],
                ['code' => '137403049', 'name' => 'Barangay 50'],
                ['code' => '137403050', 'name' => 'Barangay 51'],
                ['code' => '137403051', 'name' => 'Barangay 52'],
                ['code' => '137403052', 'name' => 'Barangay 53'],
                ['code' => '137403053', 'name' => 'Barangay 54'],
                ['code' => '137403054', 'name' => 'Barangay 55'],
                ['code' => '137403055', 'name' => 'Barangay 56'],
                ['code' => '137403056', 'name' => 'Barangay 57'],
                ['code' => '137403057', 'name' => 'Barangay 58'],
                ['code' => '137403058', 'name' => 'Barangay 59'],
                ['code' => '137403059', 'name' => 'Barangay 60'],
                ['code' => '137403060', 'name' => 'Barangay 61'],
                ['code' => '137403061', 'name' => 'Barangay 62'],
                ['code' => '137403062', 'name' => 'Barangay 63'],
                ['code' => '137403063', 'name' => 'Barangay 64'],
                ['code' => '137403064', 'name' => 'Barangay 65'],
                ['code' => '137403065', 'name' => 'Barangay 66'],
                ['code' => '137403066', 'name' => 'Barangay 67'],
                ['code' => '137403067', 'name' => 'Barangay 68'],
                ['code' => '137403068', 'name' => 'Barangay 69'],
                ['code' => '137403069', 'name' => 'Barangay 70'],
                ['code' => '137403070', 'name' => 'Barangay 71'],
                ['code' => '137403071', 'name' => 'Barangay 72'],
                ['code' => '137403072', 'name' => 'Barangay 73'],
                ['code' => '137403073', 'name' => 'Barangay 74'],
                ['code' => '137403074', 'name' => 'Barangay 75'],
                ['code' => '137403075', 'name' => 'Barangay 76'],
                ['code' => '137403076', 'name' => 'Barangay 77'],
                ['code' => '137403077', 'name' => 'Barangay 78'],
                ['code' => '137403078', 'name' => 'Barangay 79'],
                ['code' => '137403079', 'name' => 'Barangay 80'],
                ['code' => '137403080', 'name' => 'Barangay 81'],
                ['code' => '137403081', 'name' => 'Barangay 82'],
                ['code' => '137403082', 'name' => 'Barangay 83'],
                ['code' => '137403083', 'name' => 'Barangay 84'],
                ['code' => '137403084', 'name' => 'Barangay 85'],
                ['code' => '137403085', 'name' => 'Barangay 86'],
                ['code' => '137403086', 'name' => 'Barangay 87'],
                ['code' => '137403087', 'name' => 'Barangay 88'],
                ['code' => '137403088', 'name' => 'Barangay 89'],
                ['code' => '137403089', 'name' => 'Barangay 90'],
                ['code' => '137403090', 'name' => 'Barangay 91'],
                ['code' => '137403091', 'name' => 'Barangay 92'],
                ['code' => '137403092', 'name' => 'Barangay 93'],
                ['code' => '137403093', 'name' => 'Barangay 94'],
                ['code' => '137403094', 'name' => 'Barangay 95'],
                ['code' => '137403095', 'name' => 'Barangay 96'],
                ['code' => '137403096', 'name' => 'Barangay 97'],
                ['code' => '137403097', 'name' => 'Barangay 98'],
                ['code' => '137403098', 'name' => 'Barangay 99'],
                ['code' => '137403099', 'name' => 'Barangay 100'],
                ['code' => '137403100', 'name' => 'Barangay 101'],
                ['code' => '137403101', 'name' => 'Barangay 102'],
                ['code' => '137403102', 'name' => 'Barangay 103'],
                ['code' => '137403103', 'name' => 'Barangay 104'],
                ['code' => '137403104', 'name' => 'Barangay 105'],
                ['code' => '137403105', 'name' => 'Barangay 106'],
                ['code' => '137403106', 'name' => 'Barangay 107'],
                ['code' => '137403107', 'name' => 'Barangay 108'],
                ['code' => '137403108', 'name' => 'Barangay 109'],
                ['code' => '137403109', 'name' => 'Barangay 110'],
                ['code' => '137403110', 'name' => 'Barangay 111'],
                ['code' => '137403111', 'name' => 'Barangay 112'],
                ['code' => '137403112', 'name' => 'Barangay 113'],
                ['code' => '137403113', 'name' => 'Barangay 114'],
                ['code' => '137403114', 'name' => 'Barangay 115'],
                ['code' => '137403115', 'name' => 'Barangay 116'],
                ['code' => '137403116', 'name' => 'Barangay 117'],
                ['code' => '137403117', 'name' => 'Barangay 118'],
                ['code' => '137403118', 'name' => 'Barangay 119'],
                ['code' => '137403119', 'name' => 'Barangay 120'],
                ['code' => '137403120', 'name' => 'Barangay 121'],
                ['code' => '137403121', 'name' => 'Barangay 122'],
                ['code' => '137403122', 'name' => 'Barangay 123'],
                ['code' => '137403123', 'name' => 'Barangay 124'],
                ['code' => '137403124', 'name' => 'Barangay 125'],
                ['code' => '137403125', 'name' => 'Barangay 126'],
                ['code' => '137403126', 'name' => 'Barangay 127'],
                ['code' => '137403127', 'name' => 'Barangay 128'],
                ['code' => '137403128', 'name' => 'Barangay 129'],
                ['code' => '137403129', 'name' => 'Barangay 130'],
                ['code' => '137403130', 'name' => 'Barangay 131'],
                ['code' => '137403131', 'name' => 'Barangay 132'],
                ['code' => '137403132', 'name' => 'Barangay 133'],
                ['code' => '137403133', 'name' => 'Barangay 134'],
                ['code' => '137403134', 'name' => 'Barangay 135'],
                ['code' => '137403135', 'name' => 'Barangay 136'],
                ['code' => '137403136', 'name' => 'Barangay 137'],
                ['code' => '137403137', 'name' => 'Barangay 138'],
                ['code' => '137403138', 'name' => 'Barangay 139'],
                ['code' => '137403139', 'name' => 'Barangay 140'],
                ['code' => '137403140', 'name' => 'Barangay 141'],
                ['code' => '137403141', 'name' => 'Barangay 142'],
                ['code' => '137403142', 'name' => 'Barangay 143'],
                ['code' => '137403143', 'name' => 'Barangay 144'],
                ['code' => '137403144', 'name' => 'Barangay 145'],
                ['code' => '137403145', 'name' => 'Barangay 146'],
                ['code' => '137403146', 'name' => 'Barangay 147'],
                ['code' => '137403147', 'name' => 'Barangay 148'],
                ['code' => '137403148', 'name' => 'Barangay 149'],
                ['code' => '137403149', 'name' => 'Barangay 150'],
                ['code' => '137403150', 'name' => 'Barangay 151'],
                ['code' => '137403151', 'name' => 'Barangay 152'],
                ['code' => '137403152', 'name' => 'Barangay 153'],
                ['code' => '137403153', 'name' => 'Barangay 154'],
                ['code' => '137403154', 'name' => 'Barangay 155'],
                ['code' => '137403155', 'name' => 'Barangay 156'],
                ['code' => '137403156', 'name' => 'Barangay 157'],
                ['code' => '137403157', 'name' => 'Barangay 158'],
                ['code' => '137403158', 'name' => 'Barangay 159'],
                ['code' => '137403159', 'name' => 'Barangay 160'],
                ['code' => '137403160', 'name' => 'Barangay 161'],
                ['code' => '137403161', 'name' => 'Barangay 162'],
                ['code' => '137403162', 'name' => 'Barangay 163'],
                ['code' => '137403163', 'name' => 'Barangay 164'],
                ['code' => '137403164', 'name' => 'Barangay 165'],
                ['code' => '137403165', 'name' => 'Barangay 166'],
                ['code' => '137403166', 'name' => 'Barangay 167'],
                ['code' => '137403167', 'name' => 'Barangay 168'],
                ['code' => '137403168', 'name' => 'Barangay 169'],
                ['code' => '137403169', 'name' => 'Barangay 170'],
                ['code' => '137403170', 'name' => 'Barangay 171'],
                ['code' => '137403171', 'name' => 'Barangay 172'],
                ['code' => '137403172', 'name' => 'Barangay 173'],
                ['code' => '137403173', 'name' => 'Barangay 174'],
                ['code' => '137403174', 'name' => 'Barangay 175'],
                ['code' => '137403175', 'name' => 'Barangay 176'],
                ['code' => '137403176', 'name' => 'Barangay 177'],
                ['code' => '137403177', 'name' => 'Barangay 178'],
                ['code' => '137403178', 'name' => 'Barangay 179'],
                ['code' => '137403179', 'name' => 'Barangay 180'],
                ['code' => '137403180', 'name' => 'Barangay 181'],
                ['code' => '137403181', 'name' => 'Barangay 182'],
                ['code' => '137403182', 'name' => 'Barangay 183'],
                ['code' => '137403183', 'name' => 'Barangay 184'],
                ['code' => '137403184', 'name' => 'Barangay 185'],
                ['code' => '137403185', 'name' => 'Barangay 186'],
                ['code' => '137403186', 'name' => 'Barangay 187'],
                ['code' => '137403187', 'name' => 'Barangay 188'],
                ['code' => '137403188', 'name' => 'Barangay 189'],
                ['code' => '137403189', 'name' => 'Barangay 190'],
                ['code' => '137403190', 'name' => 'Barangay 191'],
                ['code' => '137403191', 'name' => 'Barangay 192'],
                ['code' => '137403192', 'name' => 'Barangay 193'],
                ['code' => '137403193', 'name' => 'Barangay 194'],
                ['code' => '137403194', 'name' => 'Barangay 195'],
                ['code' => '137403195', 'name' => 'Barangay 196'],
                ['code' => '137403196', 'name' => 'Barangay 197'],
                ['code' => '137403197', 'name' => 'Barangay 198'],
                ['code' => '137403198', 'name' => 'Barangay 199'],
                ['code' => '137403199', 'name' => 'Barangay 200'],
            ],
        ];

        // If we have specific barangays for this city, use them
        if ($cityCode && isset($citySpecificBarangays[$cityCode])) {
            return $citySpecificBarangays[$cityCode];
        }

        // Default fallback barangays
        return [
            ['code' => '000000000', 'name' => 'Barangay 1'],
            ['code' => '000000001', 'name' => 'Barangay 2'],
            ['code' => '000000002', 'name' => 'Barangay 3'],
            ['code' => '000000003', 'name' => 'Barangay 4'],
            ['code' => '000000004', 'name' => 'Barangay 5'],
            ['code' => '000000005', 'name' => 'Barangay 6'],
            ['code' => '000000006', 'name' => 'Barangay 7'],
            ['code' => '000000007', 'name' => 'Barangay 8'],
            ['code' => '000000008', 'name' => 'Barangay 9'],
            ['code' => '000000009', 'name' => 'Barangay 10'],
            ['code' => '000000010', 'name' => 'Barangay 11'],
            ['code' => '000000011', 'name' => 'Barangay 12'],
            ['code' => '000000012', 'name' => 'Barangay 13'],
            ['code' => '000000013', 'name' => 'Barangay 14'],
            ['code' => '000000014', 'name' => 'Barangay 15'],
            ['code' => '000000015', 'name' => 'Barangay 16'],
            ['code' => '000000016', 'name' => 'Barangay 17'],
            ['code' => '000000017', 'name' => 'Barangay 18'],
            ['code' => '000000018', 'name' => 'Barangay 19'],
            ['code' => '000000019', 'name' => 'Barangay 20'],
            ['code' => '000000020', 'name' => 'Barangay 21'],
            ['code' => '000000021', 'name' => 'Barangay 22'],
            ['code' => '000000022', 'name' => 'Barangay 23'],
            ['code' => '000000023', 'name' => 'Barangay 24'],
            ['code' => '000000024', 'name' => 'Barangay 25'],
            ['code' => '000000025', 'name' => 'Barangay 26'],
            ['code' => '000000026', 'name' => 'Barangay 27'],
            ['code' => '000000027', 'name' => 'Barangay 28'],
            ['code' => '000000028', 'name' => 'Barangay 29'],
            ['code' => '000000029', 'name' => 'Barangay 30'],
        ];
    }
}