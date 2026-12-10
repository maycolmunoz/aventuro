<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use App\Models\User;
use App\MoonShine\Pages\FormPage;
use App\MoonShine\Pages\IndexPage;
use App\MoonShine\Traits\Properties;
use Illuminate\Contracts\Database\Eloquent\Builder;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\Action;
use MoonShine\Support\ListOf;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Phone;
use MoonShine\UI\Fields\Text;
use Sweet1s\MoonshineRBAC\Traits\WithRolePermissions;

#[Icon('s.user-circle')]
/**
 * @extends ModelResource<User>
 */
class CustomerResource extends ModelResource
{
    use Properties, WithRolePermissions;

    protected string $model = User::class;

    public function __construct()
    {
        $this->title('Customers')
            ->column('name');
    }

    protected function pages(): array
    {
        return [
            IndexPage::class,
            FormPage::class,
            DetailPage::class,
        ];
    }

    protected function activeActions(): ListOf
    {
        return parent::activeActions()
            ->only(Action::VIEW);
    }

    protected function modifyQueryBuilder(Builder $builder): Builder
    {
        return $builder->whereDoesntHave('roles');
    }

    /**
     * @return list<MoonShineComponent|Field>
     */
    public function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Name'),
            Email::make('Email'),
            Phone::make('Phone'),
            Text::make('Address'),
            HasMany::make('Bookings', resource: BookingResource::class)
                ->relatedLink('user'),
        ];
    }

    public function detailFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Name'),
            Email::make('Email'),
            Phone::make('Phone'),
            Text::make('Address'),
            HasMany::make('Bookings', 'bookings', resource: BookingResource::class),
        ];
    }

    public function search(): array
    {
        return ['id', 'name', 'email'];
    }
}
