<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Events\TicketCalled;

class QueueTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'service_id',
        'status',
        'employee_id',
        'called_at',
        'served_at',
        'completed_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
        'served_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function call($employee)
    {
        $this->update([
            'status' => 'serving',
            'employee_id' => $employee->id,
            'called_at' => now(),
        ]);

        // Broadcast the ticket call
        broadcast(new TicketCalled($this))->toOthers();
    }

    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function getDurationAttribute()
    {
        if (!$this->called_at) return null;
        
        $endTime = $this->completed_at ?? now();
        return $this->called_at->diffInMinutes($endTime, true);
    }
}
