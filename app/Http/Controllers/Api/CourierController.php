<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['sometimes', 'string', 'max:255'],
            'level' => ['sometimes', 'string', function (string $attribute, mixed $value, \Closure $fail): void {
                $levels = collect(explode(',', (string) $value))
                    ->map(fn (string $level): string => trim($level))
                    ->filter();

                if ($levels->isEmpty() || $levels->contains(fn (string $level): bool => ! ctype_digit($level) || (int) $level < 1 || (int) $level > 5)) {
                    $fail('The '.$attribute.' field must contain comma-separated levels between 1 and 5.');
                }
            }],
            'sort' => ['sometimes', 'string', Rule::in(['name', 'registered_at', 'created_at'])],
            'direction' => ['sometimes', 'string', Rule::in(['asc', 'desc'])],
            'per_page' => ['sometimes', 'integer', 'between:1,100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $query = Courier::query();

        if (filled($validated['search'] ?? null)) {
            $terms = preg_split('/\s+/', trim($validated['search']), flags: PREG_SPLIT_NO_EMPTY);

            $query->where(function ($query) use ($terms): void {
                foreach ($terms as $term) {
                    $query->where('name', 'like', '%'.$term.'%');
                }
            });
        }

        if (filled($validated['level'] ?? null)) {
            $levels = collect(explode(',', $validated['level']))
                ->map(fn (string $level): int => (int) trim($level))
                ->unique()
                ->values()
                ->all();

            $query->whereIn('level', $levels);
        }

        $sort = $validated['sort'] ?? 'name';
        $sortColumn = $sort === 'registered_at' ? 'created_at' : $sort;
        $direction = $validated['direction'] ?? ($sortColumn === 'name' ? 'asc' : 'desc');

        $couriers = $query
            ->orderBy($sortColumn, $direction)
            ->orderBy('id')
            ->paginate((int) ($validated['per_page'] ?? 15))
            ->withQueryString();

        return response()->json($couriers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());

        return response()->json($courier, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Courier $courier): JsonResponse
    {
        return response()->json($courier);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): JsonResponse
    {
        $courier->update($request->validated());

        return response()->json($courier->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json(null, 204);
    }
}
