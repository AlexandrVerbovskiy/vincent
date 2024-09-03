<?php

namespace App\Models\Certificates;

use App\Services\ScrapeLetterOfCreditService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LetterCredit extends Model
{
    use HasFactory;

    protected $table = 'letter_credits';

    protected $fillable = [
        'original_name',
        'original_url',
        'converted_name',
        'converted_url',
        'commercial_invoice_id',
    ];

    public static function storeFromRequest(Request $request): LetterCredit
    {
        $file = $request->file('lc')[0];

        $originalName = getFullFileName($file);

        $projectFolder = "letter_of_credits";

        if (!Storage::exists($projectFolder)) {
            Storage::makeDirectory($projectFolder);
        }

        Storage::putFileAs($projectFolder, $file, $originalName, 'public');

        $originalUrl = Storage::url($projectFolder . '/' . $originalName);

        return self::create([
            'original_name' => $originalName,
            'original_url' => $originalUrl,
            'commercial_invoice_id' => $request->validated('commercial_invoice_id'),
        ]);
    }

    public function deleteWithFiles()
    {
        Storage::delete("letter_of_credits/$this->original_name");
        Storage::delete("letter_of_credits/converted/$this->converted_name");
        $this->delete();
    }

    public function converted(array $converted): void
    {
        $type = ScrapeLetterOfCreditService::getLCType($converted['converted_name']);

        $this->type = $type;
        $this->converted_name = $converted['converted_name'];
        $this->converted_url = $converted['converted_url'];
        $this->save();
    }

    public static function getRandomScrappedLC(): array
    {
        $letterCredit = self::inRandomOrder()->first();

        return (new ScrapeLetterOfCreditService($letterCredit))->getResults();
    }
}
