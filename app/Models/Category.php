<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany; // لاستخدام العلاقات

class Category extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بتعديلها أو إضافتها بالجملة (Mass Assignable).
     */
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];
    
    /**
     * تعريف العلاقة: الفئة الواحدة لديها العديد من المنتجات.
     * (راجع العلاقات في وثائق Laravel للمزيد).
     */
    public function products(): HasMany
    {
        // نفترض أن لديك نموذج Product
        return $this->hasMany(Product::class);
    }
}
