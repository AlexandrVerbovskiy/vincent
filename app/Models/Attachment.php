<?php

namespace App\Models;

use App\Models\Parties\Party;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use HasFactory;

    protected $table = 'attachments';

    protected $fillable = [
        'path',
        'party_id',
        'partner_id',
        'product_id',
        'land_transport_quote_id',
        'purchase_order_id',
    ];

    public static function store(array|null $attachments, string $modelName, int $id)
    {
        if (!empty($attachments) && $attachments) {
            foreach ($attachments as $file) {
                $originalName = $file->getClientOriginalName();

                $projectFolder = "attachments/$modelName/$id";

                if (!Storage::exists($projectFolder)) {
                    Storage::makeDirectory($projectFolder);
                }
                Storage::putFileAs($projectFolder, $file, $originalName, 'public');

                $fileUrl = Storage::url("$modelName/$id/$originalName");
                $relationModel = $modelName . '_id';

                self::create([
                    'path' => $fileUrl,
                    "$relationModel" => $id,
                ]);
            }
        }
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
