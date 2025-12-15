<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\v1\ProdutoResource;
use App\Http\Resources\v1\ProdutoCollection;
use App\Filters\v1\ProdutoFilter;
use Illuminate\Http\Request;
use App\Models\Produto;
use App\Traits\Httpresponses;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    use Httpresponses;

    protected $fillable =[
    
        'id',
        'nome',
        'preco',
        'descricao',
        'created_at',
        'updated_at',
        'categoria',
        'image'

    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = new ProdutoFilter();
        $queryitems = $filter->transform($request);

        if (count($queryitems) == 0){
            return ProdutoResource::collection(Produto::all());
        }
        return new ProdutoCollection(Produto::where($queryitems)->get());
        
    }


    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [

            'id'=> 'required',
            'nome' => 'required',
            'preco' => 'required',
            'descricao' =>'nullable',
            'created_at'=> "nullable|date_format:Y-m-d H:i:s",
            'updated_at'=> "nullable|date_format:Y-m-d H:i:s",
            'categoria' =>'required|numeric|between:1,10',
            'image' =>'nullable' //no momento, é recomendado usar null apenas
        ]);

        
        if ($validator->fails()){
            return $this->error('Invalid data', 422, $validator->errors());
        }

        $created = Produto::create($validator->validated());

        if ($created){
            return $this->response('Produto Criado', 200, $created);
        }

        return $this->error('Something went wrong', 400, $validator->errors());

    }


    public function show(Produto $produto)
    {
        return new ProdutoResource($produto); //procura pelo ID do produto
    }

    public function showAll($id)
    {
        return Produto::where('id', $id)->first(); 
    }


    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [

            'id'=> 'required',
            'nome' => 'required',
            'preco' => 'required',
            'descricao' =>'nullable',
            'created_at'=> "nullable",
            'updated_at'=> "nullable|date_format:Y-m-d H:i:s",
            'categoria' =>'required|numeric|between:1,10',
            'image' =>'nullable'
        ]);

        if ($validator->fails()){
            return $this->error('Invalid calidation', 422, $validator->errors());
        }

        $validated = $validator->validated();

        $updated = Produto::findOrFail($id)->update([
            'id' => $validated['id'],
            'nome' => $validated['nome'],
            'preco' => $validated['preco'],
            'descricao' => $validated['descricao'],
            'created_at'=> $validated['created_at'] ? $validated['created_at'] : null,
            'updated_at'=> $validated['updated_at'] ? $validated['updated_at'] : null,
            'categoria' => $validated['categoria'],
            'image' => $validated['image']
        ]);

        if($updated){
            return $this->response('Produto atualizado', 200,$request->all());
        }

        return $this->error('Something went wrong', 400, $validator->errors());

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto)
    {
        $deleted = $produto->delete();

        if($deleted){
            return $this->response("Produto deletado", 200);
        }

        return $this->error("Produto não deletado", 400);

    }
}
