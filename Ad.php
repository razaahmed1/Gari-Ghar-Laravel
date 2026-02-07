<?php
// app/Models/Ad.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'price', 'city', 'brand', 'model', 'year', 'phone', 'images',
        'fuel_type', 'transmission', 'color', 'assembly', 'engine_capacity', 'body_type', 
        'registered_in', 'seller_name', 'mileage', 'email', 'user_id'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Get the user that owns the ad.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format price in Pakistani Lakh/Crore style or comma separated.
     *
     * @param int|float|string $num
     * @return string
     */
    public static function formatPkPrice($num)
    {
        $num = (string) (int) $num;
        $len = strlen($num);
        if ($len <= 3) return $num;
        $last3 = substr($num, -3);
        $rest = substr($num, 0, $len - 3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        return $rest . ',' . $last3;
    }
}