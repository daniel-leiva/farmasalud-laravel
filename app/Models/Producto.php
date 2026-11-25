<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 *
 * @property $id
 * @property $nombre
 * @property $descripcion
 * @property $marca
 * @property $precio
 * @property $imagen
 * @property $presentacion_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Presentacione $presentacione
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Producto extends Model
{
    
    static $rules = [
		'nombre' => 'required',
		'descripcion' => 'required',
		'marca' => 'required',
		'precio' => 'required',
		'imagen' => 'required',
		'presentacion_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['nombre','descripcion','marca','precio','imagen','presentacion_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function presentacione()
    {
        return $this->hasOne('App\Models\Presentacione', 'id', 'presentacion_id');
    }
    

}
