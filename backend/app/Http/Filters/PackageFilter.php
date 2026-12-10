<?php

namespace App\Http\Filters;

class PackageFilter extends ApiFilters
{
    protected array $safeParams = [
        'title' => ['eq'],
        'price' => ['eq', 'lt', 'gt'],
        'countryCode' => ['eq'],
        'duration' => ['eq', 'gt', 'lt'],
        'categoryId' => ['eq'],
    ];

    protected array $columnMap = [
        'categoryId' => 'category_id',
        'countryCode' => 'country_code',
    ];
}
