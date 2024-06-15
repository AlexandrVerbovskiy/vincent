<?php

namespace App\Services;

use Carbon\Carbon;

class ScrapeAnzLCService
{
    private string $text;
    public array $results = [];

    public function __construct(string $fileName)
    {
        $this->text = file_get_contents("storage/letter_of_credits/converted/$fileName");
    }

    protected function getBlockFrom(string $template): string|false
    {
        $escapedTemplate = preg_quote($template, '/');

        $pattern = "/$escapedTemplate(.*?):\d{2}[A-Z]?:/s";

        if (preg_match($pattern, $this->text, $matches)) {
            return trim($matches[1]);
        } else {
            return false;
        }
    }

    private function trimString(string $string): string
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

    protected function getParsedBlock(string $blockName)
    {
        $pattern = '/: :\s*([+]{0,2})\s*(.*?)(?=: :\s*[+]{1,2}|\s*$)/s';

        preg_match_all($pattern, $this->getBlockFrom($blockName), $matches, PREG_SET_ORDER);

        $currentKey = null;

        removeSubstringAfterDoubleNewline($matches);

        foreach ($matches as $match) {
            // Если строка начинается с ':   :+' или ':   :', это ключ
            if ($match[1] === '+' || $match[1] === '') {
                $explodedString = explode(':', $match[2], 2);

                if (strlen(trim($explodedString[1])) > 1) {
                    $currentKey = $explodedString[0];
                    $this->results[$currentKey] = $this->trimString($explodedString[1]);
                } else {
                    $currentKey = $this->trimString($match[2]);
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
                        $this->results[$currentKey][$key] = $this->trimString($value);
                    }
                }
            }
        }
    }

    public function getContractNumber()
    {
        $pattern = '/Re:\s+Our\s+Reference\s+No\.:\s+([A-Z0-9]+)/';

        if (preg_match($pattern, $this->text, $matches)) {
            $this->results['CONTRACT_NO'] = $matches[1];
        } else {
            $this->results['CONTRACT_NO'] = '';
        }
    }

    public function getDate()
    {
        $pattern = '/:31C:Date of Issue\s+: :(\d{6})/m';

        if (preg_match($pattern, $this->text, $matches)) {
            $this->results['DATE'] = Carbon::createFromFormat('ymd', $matches[1])->startOfDay()->isoFormat('MMMM DD, YYYY');
        } else {
            $this->results['DATE'] = '';
        }
    }

    protected function getLcNumber()
    {
        $pattern = '/Documentary Credit Number\s*:\s*:([^\s]+)/';

        if (preg_match($pattern, $this->text, $matches)) {
            $referenceNumber = $matches[1];

            $this->results['LC_NO'] = $referenceNumber;
        } else {
            $this->results['LC_NO'] = '';
        }
    }

    /**
     * @return array
     */
    public function getResults(): array
    {
        $this->getParsedBlock(':45A:Description of Goods and/or Services');
        $this->getLcNumber();
        $this->getContractNumber();
        $this->getDate();

        return $this->results;
    }

}
