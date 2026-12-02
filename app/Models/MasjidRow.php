<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasjidRow extends Model
{
    protected $table = 'masjid_rows';

    protected $fillable = ['masjid_name', 'imam_name', 'jumuah_time', 'phone_no', 'city_name', 'active', 'updated_on', 'note'];

    protected $casts = ['active' => 'boolean', 'updated_on' => 'date'];
}
