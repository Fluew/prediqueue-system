<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'prefix',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function queueTickets()
    {
        return $this->hasMany(QueueTicket::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function getNextTicketNumber()
    {
        // Use database transaction with row locking to prevent race conditions
        return DB::transaction(function () {
            // Get the highest ticket number for this service (not just today)
            $lastTicket = $this->queueTickets()
                ->lockForUpdate() // Lock to prevent race conditions
                ->orderBy('id', 'desc')
                ->first();

            if ($lastTicket) {
                // Extract the number part and increment
                $lastNumber = (int)substr($lastTicket->ticket_number, strlen($this->prefix));
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $ticketNumber = $this->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            
            // Double-check uniqueness in case of any edge cases
            while ($this->queueTickets()->where('ticket_number', $ticketNumber)->exists()) {
                $nextNumber++;
                $ticketNumber = $this->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }
            
            return $ticketNumber;
        });
    }
}
