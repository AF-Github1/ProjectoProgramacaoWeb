<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Equipment;
use App\Models\Location;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

readonly class RentalDraft
{
    /**
     * @param  Collection<int, Equipment>  $equipment
     */
    public function __construct(
        public Client $client,
        public Collection $equipment,
        public CarbonInterface $from,
        public CarbonInterface $until,
        public ?Location $destination,
        public ?string $description,
        public PriceQuote $quote,
    ) {}
}
