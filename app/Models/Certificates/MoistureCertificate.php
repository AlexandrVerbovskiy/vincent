<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoistureCertificate extends BaseCertificate
{
    private static function leftJoinRelations(): Builder
    {
        return parent::query();
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('certificates.*')
            ->where('certificate_type_id', '=', BaseCertificate::CERTIFICATE_OF_MOISTURE)
            ->groupBy('certificates.id')
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
