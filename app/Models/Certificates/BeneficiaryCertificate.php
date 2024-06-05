<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BeneficiaryCertificate extends BaseCertificate
{
    use HasFactory;

    public static function getAllWithFilter(array $options)
    {
        $query = self::query()
            ->select('certificates.*')
            ->groupBy('certificates.id')
            ->where('certificate_type_id','=',BaseCertificate::CERTIFICATE_FOR_BENEFICIARY)
            ->with([
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }
}
