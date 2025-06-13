<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\QueueTicket;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function services()
    {
        $services = Service::where('active', true)->get();
        return view('services', compact('services'));
    }

    public function generateTicket(Request $request)
    {
        $request->validate([
            'service' => 'required|exists:services,name'
        ]);

        $service = Service::where('name', $request->service)->first();
        $ticketNumber = $service->getNextTicketNumber();

        $ticket = QueueTicket::create([
            'ticket_number' => $ticketNumber,
            'service_id' => $service->id,
            'status' => 'waiting'
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'ticket' => $ticket,
                'service' => $service
            ]);
        }

        return view('ticket', compact('ticket', 'service'));
    }

    public function display()
    {
        $services = Service::with(['queueTickets' => function($query) {
            $query->where('status', 'serving')
                  ->with('employee')
                  ->latest('called_at');
        }])->where('active', true)->distinct()->get();

        return view('display', compact('services'));
    }

    public function getQueueData()
    {
        $services = Service::with(['queueTickets' => function($query) {
            $query->where('status', 'serving')
                  ->with('employee')
                  ->latest('called_at');
        }])->where('active', true)->distinct()->get();

        $data = [];
        foreach ($services as $service) {
            $currentTicket = $service->queueTickets->first();
            $data[] = [
                'service' => $service->name,
                'prefix' => $service->prefix,
                'current_ticket' => $currentTicket ? $currentTicket->ticket_number : null,
                'waiting_count' => $service->queueTickets()->where('status', 'waiting')->count()
            ];
        }

        return response()->json($data);
    }
}
