<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Base model for CityGen domain entities.
 * Use bigint id internally; expose uuid publicly where applicable.
 */
abstract class BaseModel extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];
}
