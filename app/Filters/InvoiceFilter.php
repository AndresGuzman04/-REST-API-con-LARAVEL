<?php

namespace App\Filters;
use Illuminate\Http\Request;
use App\Filters\ApiFilter;

class InvoiceFilter extends ApiFilter{
    protected $safeParams = [
        'customerId' => ['eq'],
        'amount' => ['eq', 'gt', 'gte', 'lt'. 'lte'],
        'status' => ['eq', 'ne'],
        'billedDtate' => ['eq', 'gt', 'gte', 'lt'. 'lte'],
        'paidDate' => ['eq', 'gt', 'gte', 'lt'. 'lte'],

    ];
    protected $columnMap = [
        'customerId' => 'customer_id',
        'billedDtate' => 'billed_dtate',
        'paidDate' => 'paid_date'
     ];
    protected $operatorMap = [
        'eq' => '=',
        'lt' => '<',
        'lte' => '<=',
        'gt' => '>',
        'gte' => '>=',
        'ne' => '!='
    ];
}