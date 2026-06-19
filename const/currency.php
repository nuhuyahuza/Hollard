<?php
/**
 * Currency formatting helpers for Ghana Cedi and other configured currencies.
 */

function currency_symbol($code = null)
{
    $code = strtoupper(trim($code ?? (defined('WBCurrency') ? WBCurrency : 'GHS')));

    $symbols = [
        'GHS' => 'GH₵',
        'GH₵'  => 'GH₵',
        'GHC' => 'GH₵',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'TSH' => 'TSh',
        'TZS' => 'TSh',
        'KES' => 'KSh',
        'NGN' => '₦',
    ];

    return $symbols[$code] ?? $code;
}

function money($amount, $decimals = 2)
{
    $symbol = currency_symbol();
    $formatted = number_format((float) $amount, $decimals);

    if ($symbol === 'GH₵') {
        return 'GH₵ ' . $formatted;
    }

    return $formatted . ' ' . $symbol;
}

function currency_label()
{
    return currency_symbol();
}
