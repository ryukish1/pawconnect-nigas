<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LocationService
{
    private const PSGC_BASE_URL = 'https://psgc.gitlab.io/api';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get all regions
     */
    public function getRegions()
    {
        return Cache::remember('regions', self::CACHE_TTL, function () {
            $response = Http::get(self::PSGC_BASE_URL . '/regions/');
            return $response->json();
        });
    }

    /**
     * Get cities/municipalities for a region
     */
    public function getCitiesByRegion($regionCode)
    {
        $cacheKey = "cities_region_{$regionCode}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($regionCode) {
            if ($regionCode === '130000000') {
                // NCR - direct cities
                $response = Http::get(self::PSGC_BASE_URL . "/regions/{$regionCode}/cities-municipalities/");
                return $response->json();
            } else {
                // Other regions - get through provinces
                $provincesResponse = Http::get(self::PSGC_BASE_URL . "/regions/{$regionCode}/provinces/");
                $provinces = $provincesResponse->json();
                
                $cities = [];
                foreach ($provinces as $province) {
                    $citiesResponse = Http::get(self::PSGC_BASE_URL . "/provinces/{$province['code']}/cities-municipalities/");
                    $provinceCities = $citiesResponse->json();
                    $cities = array_merge($cities, $provinceCities);
                }
                
                return $cities;
            }
        });
    }

    /**
     * Get barangays for a city
     */
    public function getBarangaysByCity($cityCode)
    {
        $cacheKey = "barangays_city_{$cityCode}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($cityCode) {
            $response = Http::get(self::PSGC_BASE_URL . "/cities-municipalities/{$cityCode}/barangays/");
            return $response->json();
        });
    }

    /**
     * Get location name by code
     */
    public function getLocationNameByCode($code, $type = 'city')
    {
        $cacheKey = "location_name_{$type}_{$code}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($code, $type) {
            try {
                switch ($type) {
                    case 'region':
                        $response = Http::get(self::PSGC_BASE_URL . "/regions/{$code}/");
                        break;
                    case 'city':
                        $response = Http::get(self::PSGC_BASE_URL . "/cities-municipalities/{$code}/");
                        break;
                    case 'barangay':
                        $response = Http::get(self::PSGC_BASE_URL . "/barangays/{$code}/");
                        break;
                    default:
                        return null;
                }
                
                $data = $response->json();
                return $data['name'] ?? null;
            } catch (\Exception $e) {
                return null;
            }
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
}