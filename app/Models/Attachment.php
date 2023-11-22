<?php

namespace App\Models;

use App\Models\Parties\Party;
use Faker\Core\File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    private function getFileName(UploadedFile $file): string
    {
        $fileName = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $originalNameWithoutExtension = pathinfo($fileName, PATHINFO_FILENAME);

        return $originalNameWithoutExtension . '_' . time() . '.' . $extension;
    }

    public function storeQualityPhotos(array|null $photos, object $model): void
    {
        if (!empty($photos)) {
            $result = [];

            $modelPhotos = json_decode($model->quality_photos);

            if ($modelPhotos) {
                $result = $modelPhotos;
            }

            foreach ($photos as $file) {
                $originalName = $this->getFileName($file);

                $folderName = Str::singular($model->getTable());

                $projectFolder = "attachments/$folderName/quality_photos/$model->id";

                if (!Storage::exists($projectFolder)) {
                    Storage::makeDirectory($projectFolder);
                }

                Storage::putFileAs($projectFolder, $file, $originalName, 'public');

                $result[] = Storage::url("$projectFolder/$originalName");
            }

            if ($result){
                $model->quality_photos = $result;
                $model->save();
            }
        }
    }

    public function store(array|null $attachments, string $modelName, int $id)
    {
        if (!empty($attachments) && $attachments) {
            foreach ($attachments as $file) {
                $originalName = $this->getFileName($file);

                $projectFolder = "attachments/$modelName/$id";

                if (!Storage::exists($projectFolder)) {
                    Storage::makeDirectory($projectFolder);
                }
                Storage::putFileAs($projectFolder, $file, $originalName, 'public');

                $fileUrl = Storage::url("$modelName/$id/$originalName");
                $relationModel = $modelName . '_id';

                $this->create([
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
