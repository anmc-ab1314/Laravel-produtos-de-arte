<?php

namespace App\Filters\V1;

use Illuminate\Http\Request;
use App\Filters\V1\Filter;

class ProdutoFilter extends Filter {
    protected $allowedParam = [
        'nome'=>['eq'],
        'preco'=>['eq','gt','lt', 'gte','lte'],
        'categoria'=>['eq', 'in']
    ];
    
    protected $columnMap = [
        'nome'=> 'nome',
        'preco'=>'preco',
        'categoria'=>'categoria'
    ];

    protected $operatorMap = [
        'eq'=>'=',
        'gt'=>'>',
        'lt'=>'<',
        'gte'=>'>=',
        'lte'=>'<=',
        'in'=>'in'
    ];


}