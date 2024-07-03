<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BeneficiaryCertificate extends BaseCertificate
{
    use HasFactory;

    public static function getAllWithFilter(array $options): Builder
    {
        $query = self::query()
            ->select('certificates.*')
            ->where('certificate_type_id','=',BaseCertificate::CERTIFICATE_FOR_BENEFICIARY)
            ->groupBy('certificates.id')
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
