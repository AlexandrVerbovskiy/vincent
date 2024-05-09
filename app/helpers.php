<?php

use App\Models\Payment;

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
