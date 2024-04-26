<?php

namespace App\Models\Certificates\NoRadiation;

use App\Models\BaseModel;
use App\Models\DocumentTitle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoRadiationCertificate extends BaseModel
{
    use HasFactory;

    protected $table = 'no_radiation_certificates';

    protected $fillable = [
        'document_title_id',
        'title_id',
        'content_id',
        'date',
        'type',
    ];

    private static function leftJoinRelations(): Builder
    {
        return self::query();
//            ->leftJoin('ports as port_discharge', 'port_discharge.id', '=', 'commercial_invoices.port_discharge_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('no_radiation_certificates.*')
            ->groupBy('no_radiation_certificates.id')
            ->with([
                'title',
                'content',
                'documentTitle',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function documentTitle(): BelongsTo
    {
        return $this->belongsTo(DocumentTitle::class, 'document_title_id');
    }

    public function title(): BelongsTo
    {
        return $this->belongsTo(NoRadiationTitle::class, 'title_id');
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(NoRadiationContent::class, 'content_id');
    }
}
