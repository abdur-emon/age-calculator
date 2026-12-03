<?php

namespace App\Http\Controllers;

use App\Services\AgeCalculatorService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgeCalculatorController
{
    public function __construct(
        private AgeCalculatorService $dateService
    ) {}

    public function index(Request $request): View
    {
        // Query values can be arrays (?date[]=x) or arbitrary strings; only
        // valid Y-m-d strings are used, everything else is treated as absent.
        $targetDate = $this->validDateFromQuery($request, 'date');
        $fromDate = $targetDate ? $this->validDateFromQuery($request, 'from') : null;

        $result = $targetDate
            ? $this->dateService->calculate($targetDate, $fromDate)
            : null;

        return view('age-calculator.index', [
            'targetDate' => $targetDate,
            'fromDate' => $fromDate,
            'result' => $result,
        ]);
    }

    /**
     * Stateless JSON endpoint: POST /calculate { date, from? }.
     * CSRF is not required (see bootstrap/app.php) and errors are always JSON.
     */
    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', $this->dateRule()],
            'from' => ['nullable', $this->dateRule()],
        ]);

        $result = $this->dateService->calculate(
            $validated['date'],
            $validated['from'] ?? null
        );

        return response()->json($result);
    }

    private function validDateFromQuery(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return $this->dateService->isValidDate($value) ? $value : null;
    }

    private function dateRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! $this->dateService->isValidDate($value)) {
                $fail("The {$attribute} field must be a real date in YYYY-MM-DD format.");
            }
        };
    }
}
