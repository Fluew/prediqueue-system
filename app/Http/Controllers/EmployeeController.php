<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\QueueTicket;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function showLogin()
    {
        return view('employee.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $employee = Employee::where('username', $request->username)->first();

        if ($employee && Hash::check($request->password, $employee->password) && $employee->active) {
            Auth::guard('employee')->login($employee);
            return redirect()->route('employee.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        $employee = Auth::guard('employee')->user();
        $service = Service::with(['queueTickets' => function($query) {
            $query->whereIn('status', ['waiting', 'serving'])
                  ->orderBy('created_at');
        }])->where('id', $employee->service_id)
          ->where('active', true)
          ->first();

        $currentServing = QueueTicket::with('service')
            ->where('employee_id', $employee->id)
            ->where('status', 'serving')
            ->first();

        return view('employee.dashboard', compact('service', 'employee', 'currentServing'));
    }

    public function callNext(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id'
        ]);

        $employee = Auth::guard('employee')->user();
        $service = Service::find($request->service_id);

        // Complete current ticket if any
        $currentTicket = QueueTicket::where('employee_id', $employee->id)
            ->where('status', 'serving')
            ->first();

        if ($currentTicket) {
            $currentTicket->complete();
        }

        // Get next waiting ticket
        $nextTicket = QueueTicket::where('service_id', $service->id)
            ->where('status', 'waiting')
            ->orderBy('created_at')
            ->first();

        if ($nextTicket) {
            $nextTicket->call($employee);
            
            return response()->json([
                'success' => true,
                'ticket' => $nextTicket->ticket_number,
                'message' => "Called ticket {$nextTicket->ticket_number}"
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No tickets waiting for this service'
        ]);
    }

    public function completeTicket()
    {
        $employee = Auth::guard('employee')->user();
        $ticket = QueueTicket::where('employee_id', $employee->id)
            ->where('status', 'serving')
            ->first();

        if ($ticket) {
            $ticket->complete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'No ticket to complete']);
    }

    public function logout()
    {
        Auth::guard('employee')->logout();
        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        return view('employee.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:employees,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $employee = Employee::where('username', $request->username)->first();

        if (!$employee || !$employee->active) {
            return back()->withErrors(['username' => 'Employee not found or inactive']);
        }

        $employee->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('employee.login')->with('success', 'Password reset successfully! Please login with your new password.');
    }

    public function profile()
    {
        $employee = Auth::guard('employee')->user();
        return view('employee.profile', compact('employee'));
    }

    public function updateProfile(Request $request)
    {
        $employee = Auth::guard('employee')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:employees,username,' . $employee->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $employee->update($updateData);

        return redirect()->route('employee.profile')->with('success', 'Profile updated successfully!');
    }
}
