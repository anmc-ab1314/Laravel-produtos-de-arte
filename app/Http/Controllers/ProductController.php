<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProductController extends Controller
{
    public function index() {

        $search = request('search');

        if($search){

            $produtos = Produto::where([
                ['nome', 'like', '%'.$search.'%']

            ])->get();

        } else {

            $produtos = Produto::take(8)->get();

        }
        return view('welcome', ['produtos'=>$produtos, 'search'=>$search]);
    }

    public function allProdutos() {

        $search = request('search');
        $selectCategoriaID = request('selectCategoria');

        if($search){

            $produtos = Produto::where([
                ['nome', 'like', '%'.$search.'%']

            ])->get();
        }
        elseif($selectCategoriaID){
        
            $produtos = Produto::where([
                ['categoria', $selectCategoriaID]

            ])->get();

        } else {

            $produtos = Produto::all();

        }
        return view('produtos', ['produtos'=>$produtos, 'search'=>$search]);
    }


    public function create(){
        
        return view('create');
    
    }
    
    public function store(Request $request){

        $produto = new Produto;

        $produto->nome = $request->nome;
        $produto->preco = $request->preco;
        $produto->categoria = $request->categoria;
        $produto->descricao = $request->descricao;

        if($request->hasFile('image') && $request->file('image')->isValid()){

            $requestImage = $request->image;
            $extension = $requestImage->extension();
            $imageName = md5($requestImage->getClientOriginalName() . strtotime("now")) . ("." . $extension);
            $request->image->move(public_path('img/produtos'), $imageName);
            $produto->image = $imageName;
        }


        $produto->save();

        return redirect('/');
    }


    public function show($id){

        $produto = Produto::findOrFail($id);


        return view('show', ['produto' => $produto]);
    }

    public function dashboard(){

        $user = Auth::user();

        $produtos = $user->listaProdutos;

        return view('/dashboard', ['produtos'=>$produtos]);
    }

    public function addLista($id){

        $user = Auth::user();
        
        $user->listaProdutos()->attach($id);

        $produto = Produto::findOrFail($id);

        return redirect('/dashboard')->with('msg', $produto->nome . 'adicionado a sua lista');
    }

        public function removeLista($id){

        $user = Auth::user();
        
        $user->listaProdutos()->detach($id);

        $produto = Produto::findOrFail($id);

        return redirect('/dashboard')->with('msg', $produto->nome . 'removido de sua lista');
    }

        public function destroy($id){

        
        $produto = Produto::findOrFail($id);

        $path = public_path("img\produtos\\" . $produto->image);

        if($produto->image){
            if(file_exists($path)){
                unlink($path);     
                $produto->delete();

            }
            else{
                $produto->delete();
                
            }

        }else{
           
            $produto->delete();
        
        }

    
        return redirect('/')-> with('msg', 'Produto excluído com sucesso.');
        }

        public function edit($id){

            $produto = Produto::findOrFail($id);

            return view('edit', ['produto'=>$produto]);
        }


        public function update(Request $request){

            $data = $request->all();
            $produto = Produto::findOrFail($request->id);
            
            
    
            if($request->hasFile('image') && $request->file('image')->isValid()){

                $path = public_path("img\produtos\\" . $produto->image);
                if(file_exists($path)){
                    unlink($path);
                }

                $requestImage = $request->image;
                $extension = $requestImage->extension();
                $imageName = md5($requestImage->getClientOriginalName() . strtotime("now")) . ("." . $extension);
                $request->image->move(public_path('img/produtos'), $imageName);
                $data['image'] = $imageName;
            }else{
                unset($data['image']);
            }
            
            $produto->update($data);

            return redirect('/produtos');
        
            }
        }

