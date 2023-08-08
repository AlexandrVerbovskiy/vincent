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
    ];

    public static function store(array|null $attachments, string $model, int $id)
    {
        if (!empty($attachments) && $attachments) {
            foreach ($attachments as $file) {
                $originalName = $file->getClientOriginalName();

                $projectFolder = "public/$model/$id";

                if (!Storage::exists($projectFolder)) {
                    Storage::makeDirectory($projectFolder);
                }
                Storage::putFileAs($projectFolder, $file, $originalName, 'public');

                $fileUrl = Storage::url("$model/$id/$originalName");
                $relationModel = $model . '_id';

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
