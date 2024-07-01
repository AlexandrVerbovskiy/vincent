<?php

namespace App\Models\Certificates;

use App\Helpers\HtmlToDocxConverter;
use App\Models\BaseModel;
use App\Models\DocumentTitle;
use App\Services\ScrapeLetterOfCreditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
    ];

    public function certificateType()
    {
        return $this->belongsTo(CertificateType::class);
    }

    public static function createFromRequest(Request $request): BaseCertificate
    {
        $data = $request->validated();

        $data['certificate_type_id'] = CertificateType::createFromRequest($request)->id;

        return BaseCertificate::create($data);
    }

    public function documentTitle(): BelongsTo
    {
        return $this->belongsTo(DocumentTitle::class, 'document_title_id');
    }

    private static function renderCertificatePage(array $options, array $data, string $certificateType): string
    {
        $html = '';

        if ($options[$certificateType]) {
            $data['documentType'] = $certificateType;
            for ($i = 0; $i < $options[$certificateType]; $i++) {
                $html .= view('pdf.certificates.template', $data)->render();
            }
        }

        return $html;
    }

    private static function renderPdfPages(array $options, array $data)
    {
        $html = self::renderCertificatePage($options, $data, 'original');
        $html .= self::renderCertificatePage($options, $data, 'copy');
        $html .= self::renderCertificatePage($options, $data, 'duplicate');
        $html .= self::renderCertificatePage($options, $data, 'empty');

        return $html;
    }

    public static function makePdfCertificate(
        Model           $model,
        BaseCertificate $certificate,
        array           $letterCredit,
        array           $options,
    ): string
    {
        $slug = $certificate->certificateType->slug;
        $tableName = $model->getTable();

        $fileNameHtml = $slug . "_" . Carbon::now()->format('Y-m-d_H-i-s') . "_$certificate->id";
        $filePath = "$tableName/pdf/certificates/$fileNameHtml.pdf";

        $data = [
            'htmlTitle' => $fileNameHtml,
            'certificate' => $certificate,
            'model' => $model,
            'letterCredit' => $letterCredit,
        ];

        $html = self::renderPdfPages($options, $data);

        $pdf = PDF::loadHTML($html);

        Storage::put($filePath, $pdf->output());

        $link = Storage::url($filePath);

        return $link;
    }

    public static function makeDocxCertificate(
        Model $model,
        BaseCertificate $certificate,
        array $letterCredit,
        array $options,
    ): string
    {
        $now = Carbon::now();
        $slug = $certificate->certificateType->slug;
        $tableName = $model->getTable();

        $fileNameHtml = $slug . '_' . $now->format('Y-m-d_H-i-s') . "_$certificate->id";
        $filePath = "$tableName/docx/certificates/$fileNameHtml.docx";

        $data = [
            'htmlTitle' => $fileNameHtml,
            'certificate' => $certificate,
            'model' => $model,
            'letterCredit' => $letterCredit,
        ];

        $docx = new HtmlToDocxConverter($data);
        $docx->renderDocxPages($slug,$options);
        $docx->saveFile($filePath);

        $link = Storage::url($filePath);

        return $link;
    }


    public static function makeCertificateFromModel(Model $model, BaseCertificate $certificate, array $options)
    {
        $letterCreditModel = count($model->letterCredits) ? $model->letterCredits[0] : null;

        $letterCredit = (new ScrapeLetterOfCreditService($letterCreditModel))->getResults();

        $pdfUrl = self::makePdfCertificate($model, $certificate, $letterCredit, $options);
        $docxUrl = self::makeDocxCertificate($model, $certificate, $letterCredit,$options);

        $model->certificates()->attach([$certificate->id => [
            'pdf_url' => $pdfUrl,
            'docx_url' => $docxUrl,
            'created_at' => Carbon::now(),
        ]]);

    }
}
