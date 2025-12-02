<?php

namespace App\Models;

use App\Enums\TenderStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $number
 * @property TenderStatus $status
 * @property string $name
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Tender extends Model
{
    protected $fillable = ['id', 'number', 'status', 'name', 'created_at', 'updated_at'];

    protected $casts = [
        'status' => TenderStatus::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'name' => $this->name,
            'status' => $this->status->getDescription(),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
