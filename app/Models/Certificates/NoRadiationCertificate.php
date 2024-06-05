<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Builder;

class NoRadiationCertificate extends BaseCertificate
{
    private static function leftJoinRelations(): Builder
    {
        return parent::query();
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('certificates.*')
            ->groupBy('certificates.id')
            ->where('certificate_type_id','=',BaseCertificate::NO_RADIATION_CERTIFICATE)
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
