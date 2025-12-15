<?php

namespace App\Models;

use App\Filters\ProdutoFilters;
use App\Http\Resources\v1\ProdutoResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\VarDumper;

class Produto extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function users() {
        return $this->belongsToMany(User::class, 'produto_user', 'produt_id', 'user_id');
    }


}
