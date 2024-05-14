<?php

namespace App\Models\Certificates;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CertificateType extends Model
{
    use HasFactory;

    protected $table = 'certificate_types';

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
}
