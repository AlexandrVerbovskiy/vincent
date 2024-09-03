<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Builder;

class QuantityAndQualityCertificate extends BaseCertificate
{
    private static function leftJoinRelations(): Builder
    {
        return parent::query();
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('certificates.*')
            ->where('certificate_type_id', '=', BaseCertificate::CERTIFICATE_OF_QUANTITY_AND_QUALITY)
            ->groupBy('certificates.id')
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
