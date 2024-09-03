<?php
function formatModelFieldList(object $items, string $fieldName, string $relation = null): string|null
{
    $result = '';

    if (!$items) {
        return null;
    }

    foreach ($items as $item) {
       if($relation){
           $result .= $item->$relation->$fieldName . "\n";
       }else{
           $result .= $item->$fieldName . "\n";
       }
    }

    return $result;
}

function getUniqueStringByModelFields(\Illuminate\Database\Eloquent\Collection $models, string $fieldName, string $separator = "\n") {
    $array = [];

    foreach ($models as $model) {
        $value = getValueFromNestedField($model, $fieldName);
        $array[] = $value;
    }

    $uniqueArray = array_unique($array);

    return implode($separator, $uniqueArray);
}

function getValueFromNestedField($model, $fieldName) {
    $fieldParts = explode('.', $fieldName);
    $currentModel = $model;

    foreach ($fieldParts as $part) {
        $currentModel = $currentModel->$part;
    }

    return $currentModel;
}

// Function to remove elements with two consecutive "\n"
function removeSubstringAfterDoubleNewline(&$array) {
    foreach ($array as $key => &$subArray) {
        foreach ($subArray as $subKey => $value) {
            // Find the position of the second consecutive "\n" character
            $pos = strpos($value, "\n\n");
            if ($pos !== false) {
                // Trim the string up to the second consecutive "\n" character
                $array[$key][$subKey] = substr($value, 0, $pos + 2);
            }
        }
    }
}

function getFullFileName(\Illuminate\Http\UploadedFile $file): string
{
    $fileName = $file->getClientOriginalName();

    $extension = $file->getClientOriginalExtension();

    $originalNameWithoutExtension = pathinfo($fileName, PATHINFO_FILENAME);

    return $originalNameWithoutExtension . '_' . time() . '.' . $extension;
}

function addTimeStampToFileName(string $fileName): string
{
   return preg_replace_callback('/(AD5124022000_BOC_LC)(\.\w+)/', function($matches) {
        return $matches[1] . '_' . time() . $matches[2];
    }, $fileName );
}

function getFileNameFromLink(string $fileName): string
{
    if (preg_match('~([^/]+)\.pdf$~', $fileName, $matches)) {
        return $matches[1];
    }else{
        return $fileName;
    }
}

function convertNewlinesToParagraphs(string $text): string
{
    return '<p>' . str_replace("\n", '</p><p>', htmlspecialchars($text)) . '</p>';
}
