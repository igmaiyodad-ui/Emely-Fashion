<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /** Default temperature shown in the design. */
    private const DEFAULT_TEMP = 22;

    public function index(): View
    {
        return view('home', [
            'outfits' => $this->pick(self::DEFAULT_TEMP, null),
        ]);
    }

    public function suggestions(Request $request): View
    {
        $data = $request->validate([
            'temp'    => ['required', 'numeric', 'between:-20,50'],
            'weather' => ['nullable', 'in:sun,partly,cloud,rain,snow'],
        ]);

        return view('partials.outfit-cards', [
            'outfits' => $this->pick((float) $data['temp'], $data['weather'] ?? null),
        ]);
    }

    /**
     * Rank the outfits in config/emely.php by how close their ideal
     * temperature is to the requested one (a weather mismatch adds a penalty).
     *
     * @return array<int, array<string, mixed>>
     */
    private function pick(float $temp, ?string $weather, int $limit = 4): array
    {
        return collect(config('emely.outfits'))
            ->map(function (array $outfit, int $index) use ($temp, $weather) {
                $penalty = ($weather && $outfit['weather'] !== $weather) ? 8 : 0;
                $outfit['_score'] = abs($outfit['temp'] - $temp) + $penalty;
                $outfit['_index'] = $index;

                return $outfit;
            })
            ->sortBy([['_score', 'asc'], ['_index', 'asc']])
            ->take($limit)
            ->values()
            ->all();
    }
}
