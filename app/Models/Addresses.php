<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Addresses extends Model
{
    protected $fillable = [
        'logradouro',
        'numero',
        'cep',
        'complemento',
        'bairro',
        'cidade',
        'client_id'
    ];
    protected $hidden = ['created_at', 'updated_at'];

    public function client() : BelongsTo
    {
        return $this->belongsTo(Clients::class, 'client_id');
    }
}
