<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use phpseclib3\File\ASN1\Maps\Certificate;

class CertificateType extends Model
{
    use HasFactory;

    protected $table = 'certificate_types';

    protected $with = [
        'certificates',
    ];

    protected $fillable = [
        'name',
        'slug',
    ];

    public static function createFromRequest(Request $request): CertificateType
    {
        return CertificateType::firstOrCreate(
            [
                'name' => $request->validated('certificate_type'),
            ],
            [
                'name' => strtoupper($request->validated('certificate_type')),
                'slug' => str_replace(' ', '_', strtolower($request->validated('certificate_type'))),
            ],
        );
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(BaseCertificate::class);
    }
}
