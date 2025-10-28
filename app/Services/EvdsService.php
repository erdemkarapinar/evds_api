<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EvdsService
{


    public function __construct()
    {
        //EvdsService::getExchangeRates()
    }

    /**
     * EVDS üzerinden döviz kuru verilerini getirmeyi sağlayan api servisi bilgileri
     */
    public function getExchangeRates()
    {
        $date = now()->format('d-m-Y');
        $url = 

        $response = Http::withHeaders([
            'key' => 
        ])->get($url);

        if ($response->successful()) {
            return $response->json();
        }
        
        return [
            'success' => false,
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }
}
