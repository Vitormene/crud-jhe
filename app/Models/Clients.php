<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Clients extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'cnpj',
        'observacao',
        'valor_contrato'
    ];
    protected $hidden = ['created_at', 'updated_at'];

    public function address() : HasOne
    {
        return $this->hasOne(Addresses::class, 'client_id');
    }
}
