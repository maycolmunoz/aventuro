<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage as CrudFormPage;

class FormPage extends CrudFormPage
{
    protected function rules(DataWrapperContract $item): array
    {
        $resource = $this->getResource();

        return method_exists($resource, 'formRules')
            ? $resource->formRules($item->getOriginal())
            : [];
    }
}
