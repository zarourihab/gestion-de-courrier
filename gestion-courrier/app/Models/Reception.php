<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reception extends Model
{
    protected $fillable = ['courrier_id', 'date_reception', 'recu_par', 'unite_structurelle'];

    protected $casts = ['date_reception' => 'date'];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}