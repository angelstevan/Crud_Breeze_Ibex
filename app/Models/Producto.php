<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Producto
 *
 * @property $id
 * @property $nombre
 * @property $descripcion
 * @property $precio
 * @property $stock
 * @property $marca
 * @property $created_at
 * @property $updated_at
 *
 * @property ProductosHasIngrediente[] $productosHasIngredientes
 * @property ProductosHasPedido[] $productosHasPedidos
 * @property ProductosHasVenta[] $productosHasVentas
 * @property PromocionesHasProducto[] $promocionesHasProductos
 * @property ProveedoresHasProducto[] $proveedoresHasProductos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Producto extends Model
{
    
    protected $perPage = 20;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock', 'marca'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productosHasIngredientes()
    {
        return $this->hasMany(\App\Models\ProductosHasIngrediente::class, 'idProducto', 'idProducto');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productosHasPedidos()
    {
        return $this->hasMany(\App\Models\ProductosHasPedido::class, 'idProducto', 'idProducto');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productosHasVentas()
    {
        return $this->hasMany(\App\Models\ProductosHasVenta::class, 'idProductos', 'Productos_idProductos');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function promocionesHasProductos()
    {
        return $this->hasMany(\App\Models\PromocionesHasProducto::class, 'idProductos', 'Productos_idProductos');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function proveedoresHasProductos()
    {
        return $this->hasMany(\App\Models\ProveedoresHasProducto::class, 'idProductos', 'Productos_idProductos');
    }
    
}
