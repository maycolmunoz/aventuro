<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Laravel\Pages\Crud\IndexPage as CrudIndexPage;
use MoonShine\UI\Components\Table\TableBuilder;

class IndexPage extends CrudIndexPage
{
    protected function modifyListComponent(ComponentContract $component): ComponentContract
    {
        return $component instanceof TableBuilder
            ? $component->columnSelection()
            : $component;
    }
}
