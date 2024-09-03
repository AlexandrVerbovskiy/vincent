<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BaseModel extends Model
{
    use HasFactory,Searchable;

    protected static function removeNotInIdsFromArray(Collection $collection, array $items): void
    {
        $requestProductIds = array_column($items, 'id');
        $collection->whereNotIn('id', $requestProductIds)->delete();
    }

    protected static function removeHasMany(HasMany $collection, array $items): void
    {
        $requestProductIds = array_column($items, 'id');

        $collection->whereNotIn('id', $requestProductIds)->delete();
    }
}
