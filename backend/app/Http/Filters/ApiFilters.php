<?php

namespace App\Http\Filters;

use Illuminate\Http\Request;

class ApiFilters
{
    protected array $safeParams = [];

    protected array $columnMap = [];

    protected array $operatorMap = [
        'eq' => '=',
        'lt' => '<',
        'gt' => '>',
    ];

    /**
     * @return array<int, array{0: string, 1: string, 2: scalar}>
     */
    public function transform(Request $request): array
    {
        $eloQuery = [];
        foreach ($this->safeParams as $param => $operators) {
            $query = $request->query($param);

            if (! isset($query)) {
                continue;
            }

            $column = $this->columnMap[$param] ?? $param;

            foreach ($operators as $operator) {
                $value = $query[$operator] ?? null;

                if (is_scalar($value)) {
                    $eloQuery[] = [$column, $this->operatorMap[$operator], $value];
                }
            }
        }

        return $eloQuery;
    }
}
