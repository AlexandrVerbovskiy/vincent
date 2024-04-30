<?php

namespace App\Helpers;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Html;

class HtmlToDocxConverter
{
    private array $data;
    private \PhpOffice\PhpWord\Element\Section $section;
    private \PhpOffice\PhpWord\Element\AbstractContainer|\PhpOffice\PhpWord\Element\Footer|\PhpOffice\PhpWord\Element\Header $header;
    private \PhpOffice\PhpWord\Element\AbstractContainer|\PhpOffice\PhpWord\Element\Footer|\PhpOffice\PhpWord\Element\Header $footer;
    private PhpWord $phpWord;

    public function __construct(array $data)
    {
        $this->phpWord = new PhpWord();
        $this->setDefaultParagraphStyle(['lineHeight' => 1.5]);

        $this->section = $this->phpWord->addSection();
        $this->header = $this->section->addHeader();
        $this->footer = $this->section->addFooter();

        $this->data = $data;
    }

    public function addHeader(string $view): void
    {
        Html::addHtml($this->header, view($view, $this->data)->render());
    }

    public function addBlock(string $view, int $textBreakAfter = 0, int $textBreakBefore = 0): void
    {
        $this->section->addTextBreak($textBreakBefore);
        Html::addHtml($this->section, view($view, $this->data)->render());
        $this->section->addTextBreak($textBreakAfter);
    }

    public function addFooter(string $view): void
    {
        Html::addHtml($this->footer, view($view, $this->data)->render());
    }

    public function saveFile(string $fileName): void
    {
        $objWriter = IOFactory::createWriter($this->phpWord);
        $objWriter->save("$fileName.docx");
    }

    public function setDefaultParagraphStyle(array $confings): void
    {
        $this->phpWord->setDefaultParagraphStyle($confings);
    }
}
