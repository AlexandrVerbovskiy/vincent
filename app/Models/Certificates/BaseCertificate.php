<?php

namespace App\Models\Certificates;

use App\Models\BaseModel;
use App\Models\DocumentTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class BaseCertificate extends BaseModel
{
    use HasFactory;

    const NO_RADIATION_CERTIFICATE = 1;
    const CERTIFICATE_FOR_BENEFICIARY = 2;
    const CERTIFICATE_OF_ORIGIN = 3;
    const SANITATION_CERTIFICATE = 4;
    const NO_WOOD_CERTIFICATE = 5;
    const CERTIFICATE_OF_MOISTURE = 6;
    const SHIPPING_LINE_CERTIFICATE = 7;
    const CERTIFICATE_OF_QUANTITY_AND_QUALITY = 8;

    protected $table = 'certificates';

    protected $fillable = [
        'certificate_type_id',
        'document_title_id',
        'template_name',
        'title',
        'content',
        'footer',
        'type',
    ];

    public static function createFromRequest(Request $request): BaseCertificate
    {
        $data = $request->validated();

        $data['certificate_type_id'] = BaseCertificate::createFromRequest($request)->id;

        return BaseCertificate::create($data);
    }

    public function documentTitle(): BelongsTo
    {
        return $this->belongsTo(DocumentTitle::class, 'document_title_id');
    }
}
