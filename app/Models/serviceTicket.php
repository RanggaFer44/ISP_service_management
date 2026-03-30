<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class serviceTicket extends Model
{
    use HasFactory;

    protected $table = 'Service_Ticket';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'date_wo',
        'branch',
        'no_wo_client',
        'type_wo',
        'client',
        'is_active',
        'teknisi'
    ];

        protected $casts = [
        'date_wo' => 'date',
        'is_active' => 'integer'  
    ];

    // Atau jika tetap ingin menggunakan cast, format ulang
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('d-m-Y');
    }
}