<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorSampleMaster extends Model
{
    use HasFactory;
    protected $table = 'donor_sample_masters';
    
    protected $fillable = 
    [     
        'sample_id',  
        'type',  
        'collection_date',  
        'spe_status',  
        'ucn',  
        'creation_order',  
        'manifest_number',  
        'status',  
        'lab_result',  
        'visitId'
    ];

    //Sample_types
    const VMT = '1';
    const NAT = '2';
    const ATYA = '3';
    const SPE = '4';
    const BACKUP = '5';

    // Status types
    const PENDING = '1';
    const CONFIRMED = '2';
    const IN_MANIFEST = '3';
    const PENDING_SHIPPMENT = '4';
    const IN_MANIFEST_SHIPPED = '5';
    const INVENTORY = '6';

    public function screening()
    {
        return $this->hasOne(ScreeningVisitor::class, 'visitId', 'visitId');
    }
}
