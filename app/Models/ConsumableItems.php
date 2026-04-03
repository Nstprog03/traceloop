<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumableItems extends Model {
    use HasFactory;
    protected $table = 'consumable_items_for_batch';

    protected $fillable = [
        'fields',
        'type',
        'number',
        'in_use',
        'sublot_number',
        'sublot_open',
        'sublot_expire_date',
        'equipment_fail_number',
        'total_received',
        'current',
        'min_value',
        'max_value',
        'note',
        'manifest_image',
        'cost',
        'expiry_date',
        'document_1',
        'document_2',
        'document_3',
        'document_4',
        'document_5',
    ];
}