<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BaseModel extends Model
{
    use HasFactory;

    protected static function searchByFilterValues(array $options, Builder $query): Builder
    {
        $table = (new static)->getTable();

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if ($column === 'multipleColumns') {
                    $query = self::searchMultiColumnsValue($value, $query, $table);
                } else {
                    if (str_contains($column, '.')) {
                        $query = self::searchRelationColumnValue($value, $column, $query, $table);
                    } else {
                        // If there's no dot in the column name, perform a regular OR condition
                        $query->orWhere($table . '.' . $column, 'LIKE', "%$value%");
                    }
                }
            }
        }else{
            if (!empty($options['checkBoxes'])) {
                $query->where(function ($query) use ($options) {
                    $query->whereIn("types.title", $options['checkBoxes']);
                });
            }
        }


        if (!empty($options['filters']['etaRange'])) {
            $etaRange = $options['filters']['etaRange'];
            $query->whereHas('etas', function ($subquery) use ($etaRange) {
                $subquery->whereBetween('date', [
                    Carbon::create($etaRange[0])->format('Y-m-d'),
                    Carbon::create($etaRange[1])->format('Y-m-d')
                ]);
            });
        }

        return $query;
    }

    protected static function removeNotInIdsFromArray(Collection $collection, array $items): void
    {
        $requestProductIds = array_column($items, 'id');
        $collection->whereNotIn('id', $requestProductIds)->delete();
    }

    protected static function removeHasMany(HasMany $collection, array $items)
    {
        $requestProductIds = array_column($items, 'id');
        $collection->whereNotIn('id', $requestProductIds)->delete();
    }

    private static function searchMultiColumnsValue(array $value, Builder $query, string $table): Builder
    {
        // for multiple columns value
        foreach ($value as $multipleColumns) {
            $query->orWhere(function ($query) use ($multipleColumns, $table) {
                $concatExpression = "CONCAT_WS('', ";

                foreach ($multipleColumns['columns'] as $column) {
                    $concatExpression .= "$table.$column, ";
                }

                $concatExpression = rtrim($concatExpression, ', ') . ")";

                $query->orWhereRaw("$concatExpression LIKE ?", ['%' . $multipleColumns['search'] . '%']);
            });
        }

        return $query;
    }

    private static function searchRelationColumnValue(string $value, string $column, Builder $query, string $table): Builder
    {
        // Split the column by dot and get the table and field names
        $relations = explode('.', $column);
        //  if model has not relation
        if (count($relations) <= 2) {
            $relation = $relations[0];
            $field = $relations[1];

            $query->orWhereHas($relation, function ($query) use ($field, $value) {
                $query->where($field, 'LIKE', "%$value%");
            });
        } else {
            for ($i = 0; $i < count($relations) - 2; $i++) {
                $currentRelation = $relations[$i];
                $nextRelation = $relations[$i + 1];
                $field = $relations[count($relations) - 1];

                $query->orWhereHas($currentRelation, function ($query) use ($field, $value, $nextRelation) {
                    $query->whereHas($nextRelation, function ($query) use ($field, $value) {
                        $query->where($field, 'LIKE', "%$value%");
                    });
                });
            }
        }

        return $query;
    }
}
