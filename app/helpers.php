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
