<?php

namespace App\Console\Commands;

use App\Models\Region;
use App\Models\Township;
use App\Models\DeliveryZone;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RecalculateDeliveryZones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delivery:recalculate-zones {--township=} {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate Yangon delivery zones from Parami Road hub using Nominatim and OSRM';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $yangonId = Region::where('name', 'Yangon')->value('id');
        if (!$yangonId) {
            $this->error('Yangon region not found.');
            return Command::FAILURE;
        }

        $townships = Township::query()
            ->where('region_id', $yangonId)
            ->orderBy('name');

        if ($this->option('township')) {
            $townships->where('name', $this->option('township'));
        }

        $townships = $townships->get();
        if ($townships->isEmpty()) {
            $this->warn('No townships found for calculation.');
            return Command::SUCCESS;
        }

        $hubLat = (float) config('delivery.hub.lat');
        $hubLng = (float) config('delivery.hub.lng');
        if ($hubLat == 0.0 && $hubLng == 0.0) {
            $this->error('Hub coordinates are not configured.');
            return Command::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $throttle = (int) config('delivery.providers.throttle_usleep', 1100000);
        $ok = 0;
        $fail = 0;

        $this->info(sprintf(
            'Processing %d township(s) from hub %s (%s, %s)%s',
            $townships->count(),
            config('delivery.hub.name'),
            $hubLat,
            $hubLng,
            $dryRun ? ' [DRY RUN]' : ''
        ));

        $bar = $this->output->createProgressBar($townships->count());
        $bar->start();

        foreach ($townships as $township) {
            $geo = $this->getTownshipCoordinates($township->name);
            if (!$geo) {
                $fail++;
                $bar->advance();
                usleep($throttle);
                continue;
            }

            $route = $this->getRoute($hubLat, $hubLng, $geo['lat'], $geo['lng']);
            if (!$route) {
                $fail++;
                $bar->advance();
                usleep($throttle);
                continue;
            }

            $distanceKm = round($route['distance'] / 1000, 2);
            $durationMin = (int) round($route['duration'] / 60);
            $zone = $this->resolveZone($distanceKm);
            $feeRules = config("delivery.zones.$zone");

            if (!$dryRun) {
                DeliveryZone::updateOrCreate(
                    ['township_id' => $township->id],
                    [
                        'zone' => $zone,
                        'base_fee' => $feeRules['base_fee'],
                        'fee_per_item' => $feeRules['fee_per_item'],
                        'distance_km' => $distanceKm,
                        'duration_min' => $durationMin,
                        'latitude' => $geo['lat'],
                        'longitude' => $geo['lng'],
                        'source' => 'osrm_nominatim',
                        'calculated_at' => now(),
                    ]
                );
            }

            $ok++;
            $bar->advance();
            usleep($throttle);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Completed. success={$ok}, failed={$fail}");

        return Command::SUCCESS;
    }

    private function getTownshipCoordinates(string $townshipName): ?array
    {
        $url = config('delivery.providers.nominatim_url');
        $userAgent = config('delivery.providers.user_agent');
        $query = "{$townshipName} Township, Yangon, Myanmar";

        try {
            $response = Http::withHeaders([
                'User-Agent' => $userAgent,
            ])->timeout(12)->get($url, [
                'q' => $query,
                'format' => 'jsonv2',
                'limit' => 1,
            ]);

            if (!$response->ok()) {
                $this->warn("Geocode failed for {$townshipName}: HTTP {$response->status()}");
                return null;
            }

            $json = $response->json();
            if (!is_array($json) || empty($json[0]['lat']) || empty($json[0]['lon'])) {
                $this->warn("Geocode not found for {$townshipName}");
                return null;
            }

            return [
                'lat' => (float) $json[0]['lat'],
                'lng' => (float) $json[0]['lon'],
            ];
        } catch (\Throwable $e) {
            $this->warn("Geocode error for {$townshipName}: {$e->getMessage()}");
            return null;
        }
    }

    private function getRoute(float $hubLat, float $hubLng, float $destLat, float $destLng): ?array
    {
        $baseUrl = rtrim(config('delivery.providers.osrm_url'), '/');
        $routeUrl = "{$baseUrl}/route/v1/driving/{$hubLng},{$hubLat};{$destLng},{$destLat}";

        try {
            $response = Http::timeout(12)->get($routeUrl, [
                'overview' => 'false',
            ]);

            if (!$response->ok()) {
                $this->warn("Route API failed: HTTP {$response->status()}");
                return null;
            }

            $json = $response->json();
            if (
                !isset($json['code']) || $json['code'] !== 'Ok' ||
                empty($json['routes'][0]['distance']) || empty($json['routes'][0]['duration'])
            ) {
                $this->warn('Route API returned invalid result.');
                return null;
            }

            return [
                'distance' => (float) $json['routes'][0]['distance'],
                'duration' => (float) $json['routes'][0]['duration'],
            ];
        } catch (\Throwable $e) {
            $this->warn("Route API error: {$e->getMessage()}");
            return null;
        }
    }

    private function resolveZone(float $distanceKm): string
    {
        $zoneAMax = (float) config('delivery.thresholds.zone_a_max_km', 6);
        $zoneBMax = (float) config('delivery.thresholds.zone_b_max_km', 12);

        if ($distanceKm <= $zoneAMax) {
            return 'A';
        }

        if ($distanceKm <= $zoneBMax) {
            return 'B';
        }

        return 'C';
    }
}

