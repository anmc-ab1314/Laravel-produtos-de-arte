<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdutoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    private array $categorias = [1 =>'Cavaletes',
                2 =>'Tintas',
                3 =>'Pincéis',
                4 =>'Quadros',
                5 =>'Paletas',
                6 =>'Argilas',
                7 =>'Ferramentas',
                8 =>'Papéis',
                9 =>'Lápis',
                10 =>'Canetas',];

    public function toArray(Request $request): array
    {

        return[
            'id' => $this->id,
            'nome' => $this->nome,
            'preço' => 'R$ ' . $this->preco,
            'descrição' => $this->descricao,
            'categoria' => $this->categorias[$this->categoria]
        ];
    }

}


