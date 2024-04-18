<?php

use App\Models\Payment;


/**
 * @param Payment $payment
 * @return int|null
 */
function getDepositValueFromTerm(Payment $payment): int|null
{
    $string = $payment->name;

    if (preg_match('/(\d+)\//', $string, $matches)) {
        $number = $matches[1];
        return $number;
    }

    return null;
}
