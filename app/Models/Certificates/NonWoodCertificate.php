<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Builder;

class NonWoodCertificate extends BaseCertificate
{
    private static function leftJoinRelations(): Builder
    {
        return parent::query();
    }

    public static function getAllWithFilter(array $options): Builder
    {
        $query = self::leftJoinRelations()
            ->select('certificates.*')
            ->where('certificate_type_id', '=', BaseCertificate::NO_WOOD_CERTIFICATE)
            ->groupBy('certificates.id')
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
