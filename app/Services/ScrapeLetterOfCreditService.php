<?php

namespace App\Services;

use App\Models\Certificates\LetterCredit;

class ScrapeLetterOfCreditService
{
    public string $text;
    public array $results = [];
    private string|null $type = null;

    public function __construct(LetterCredit|null $letterCredit)
    {
        if ($letterCredit) {
            $this->type = $letterCredit->type;
            $this->text = file_get_contents("storage/letter_of_credits/converted/$letterCredit->converted_name");
        } else {
            $this->results = [
                'LC_NO' => null,
                'CONTRACT_NO' => null,
                'TERMS OF SHIPMEN' => null,
                'INCOTERMS' => null,
                'DATE' => null,
            ];
        }
    }

    public static function getLCType($fileName): string
    {
        $text = file_get_contents("storage/letter_of_credits/converted/$fileName");

        $type = null;

        if (preg_match("/\nBANK OF CHINA SYDNEY BRANCH\n/", $text)) {
            $type = 'BOC';
        } else if ((preg_match("/Email: NAB\.Queensland\.Exports@nab\.com\.au/", $text))) {
            $type = 'NAB';
        } else if ((preg_match("/ANZ\n/", $text))) {
            $type = 'ANZ';
        }

        return $type;
    }

    // ANZ
    private function getBlockFromAnz(string $template): string|false
    {
        $escapedTemplate = preg_quote($template, '/');

        $pattern = "/$escapedTemplate(.*?):\d{2}[A-Z]?:/s";

        if (preg_match($pattern, $this->text, $matches)) {
            return trim($matches[1]);
        } else {
            return false;
        }
    }

    private function trimStringAnz(string $string): string
    {
        //check that string has not parsed elements
        $pattern = '/\\n.*?:/';

        if (preg_match_all($pattern, $string, $matches, PREG_SET_ORDER)) {
            $array = explode("\n", $string);

            $parsedString = '';

            foreach ($array as $line) {
                if (str_starts_with($line, ': :')) {
                    $trimmedLine = substr($line, 3);

                    if (str_contains($trimmedLine, ':')) {
                        $exploded = explode(':', $trimmedLine);
                        $this->results[$exploded[0]] = trim($exploded[1]);
                    } else {
                        $parsedString .= $trimmedLine;
                    }
                } else {
                    $parsedString .= $line;
                }
            }

            return $parsedString;
        } else {
            return str_replace(':', "", trim($string));
        }
    }

    protected function getParsedBlockAnz(string $blockName)
    {
        $pattern = '/: :\s*([+]{0,2})\s*(.*?)(?=: :\s*[+]{1,2}|\s*$)/s';

        preg_match_all($pattern, $this->getBlockFromAnz($blockName), $matches, PREG_SET_ORDER);

        $currentKey = null;

        removeSubstringAfterDoubleNewline($matches);

        foreach ($matches as $match) {
            // Если строка начинается с ':   :+' или ':   :', это ключ
            if ($match[1] === '+' || $match[1] === '') {
                $explodedString = explode(':', $match[2], 2);

                if (strlen(trim($explodedString[1])) > 1) {
                    $currentKey = $explodedString[0];
                    $this->results[$currentKey] = $this->trimStringAnz($explodedString[1]);
                } else {
                    $currentKey = $this->trimStringAnz($match[2]);
                    $this->results[$currentKey] = [];
                }

            } // Если строка начинается с ':   :++', это элемент массива
            elseif ($match[1] === '++') {
                // Если текущий ключ определён, добавляем элемент в массив с текущим ключом
                if ($currentKey !== null) {

                    // Разбиваем элемент на ключ и значение по первому двоеточию
                    $parts = explode(':', $match[2], 2);
                    $key = isset($parts[0]) ? trim($parts[0]) : null;
                    $value = isset($parts[1]) ? trim($parts[1]) : '';

                    if ($key !== null) {
                        $this->results[$currentKey][$key] = $this->trimStringAnz($value);
                    }
                }
            }
        }
    }

    private function returnANZResults(): void
    {
        $this->getParsedBlockAnz(':45A:Description of Goods and/or Services');
        $this->results['LC_NO'] = $this->getTextByPattern("/Documentary Credit Number\s*:\s*:([^\s]+)/");
        $this->results['DATE'] = $this->getTextByPattern("/:31C:Date of Issue\s+: :(\d{6})/m");
        $this->results['CONTRACT_NO'] = $this->getTextByPattern("/Re:\s+Our\s+Reference\s+No\.:\s+([A-Z0-9]+)/");
    }

    // NAB
    private function returnNABResults(): void
    {
        $this->results['LC_NO'] = $this->getTextByPattern("/Expiry Date\n\n(\w+)/");
        $this->results['CONTRACT_NO'] = $this->getTextByPattern("/PURCHASE ORDER NO\. :\s*(\w+(?:-\d+)?)/");
        $this->results['TERMS OF SHIPMEN'] = $this->getTextByPattern("/SHIPPING TERMS : (.+)/");
        $this->results['INCOTERMS'] = "INCOTERM " . $this->getTextByPattern("/\(INCOTERMS (\d+)\)/");
        $this->results['DATE'] = $this->getTextByPattern("/(\d{1,2} [A-Za-z]+ \d{4})/");
    }

    // BOC

    private function returnBOCResults(): void
    {
        $this->results['LC_NO'] = $this->getTextByPattern("/L\/C\sNO\.\s*:\s*([A-Z0-9]+)/");
        $this->results['CONTRACT_NO'] = $this->getTextByPattern("/CONTRACT NO\. (\w+-\d+)/");
        $this->results['TERMS OF SHIPMEN'] = $this->getTextByPattern("/TRADE TERM:(.*?) \(INCOTERMS \d+\)/");
        $this->results['INCOTERMS'] = "INCOTERM " . $this->getTextByPattern("/\(INCOTERMS (\d+)\)/");
        $this->results['DATE'] = $this->getTextByPattern("/DATE:(\d{4}-\d{2}-\d{2})/");
    }

    private function getTextByPattern(string $pattern)
    {
        preg_match($pattern, $this->text, $matches);

        if (!empty($matches)) {
            return $matches[1];
        } else {
            return null;
        }
    }

    /**
     * @return array
     */
    public function getResults(): array
    {
        switch ($this->type) {
            case 'ANZ':
                $this->returnANZResults();
                break;
            case 'NAB':
                $this->returnNABResults();
                break;
            case 'BOC':
                $this->returnBOCResults();
                break;
        }

        return $this->results;
    }
}
