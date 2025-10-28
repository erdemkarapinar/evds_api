<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\EvdsService;
use App\Models\EvdsRate;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Events\EvdsRatesUpdated;

class GetEvdsRates extends Command
{
    protected $signature = 'app:get-evds';
    protected $description = 'EVDS API üzerinden veri çeker ve önbellekle kontrol eder.';

    public function handle(EvdsService $evds)
    {
        $this->info('EVDS oranları kontrol ediliyor...');

        $series = 'TP.DK.USD.A-TP.DK.EUR.A-TP.DK.GBP.A';
        $startDate = now()->startOfMonth()->format('d-m-Y');
        $endDate = now()->format('d-m-Y');

        $data = $evds->getExchangeRates($series, $startDate, $endDate);

        if (isset($data['success']) && $data['success'] === false) {
            $this->error("API tarafından oran alınamadı.");
            $this->line("Durum: {$data['status']}");
            $this->line("Cevap: {$data['body']}");
            return;
        }

        if (!isset($data['items']) || empty($data['items'])) {
            $this->error('API cevabında "items" bulunamadı.');
            return;
        }

        $latestItem = end($data['items']);
        $latestDate = $latestItem['Tarih'];

        $cachedDate = Cache::get('evds_last_date');

        if ($cachedDate === $latestDate) {
            $this->info("Veriler güncel. Son güncelleme yapılan tarih: {$latestDate}");
            return;
        }

        $this->info("Yeni veri bulundu ({$latestDate}). Güncelleniyor...");

        foreach ($data['items'] as $item) {
            $date = $item['Tarih'];

            $this->saveRate($date, 'USD', $item['TP_DK_USD_A'] ?? null);
            $this->saveRate($date, 'EUR', $item['TP_DK_EUR_A'] ?? null);
            $this->saveRate($date, 'GBP', $item['TP_DK_GBP_A'] ?? null);
        }

        Cache::put('evds_last_date', $latestDate, now()->addSeconds(15));

        $this->info("Veriler güncellendi. Son tarih: {$latestDate}");
            $latestRates = EvdsRate::where('date', $latestDate)
            ->orderBy('series', 'asc')
            ->get(['series', 'value', 'date']);

        event(new EvdsRatesUpdated($latestRates));
    }

    private function saveRate($date, $series, $value)
    {
        if ($value) {
            EvdsRate::updateOrCreate(
                ['date' => $date, 'series' => $series],
                ['value' => $value]
            );
        }
    }
}
