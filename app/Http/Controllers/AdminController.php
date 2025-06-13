<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\QueueTicket;
use App\Models\Service;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Try to find user by email or create admin if doesn't exist
        $user = User::where('email', $request->username)->first();
        
        if (!$user && $request->username === 'admin') {
            $user = User::create([
                'name' => 'Administrator',
                'email' => 'admin@prediqueue.com',
                'password' => Hash::make($request->password),
                'is_admin' => true,
            ]);
        }

        if ($user && Hash::check($request->password, $user->password) && $user->is_admin) {
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials']);
    }

    public function dashboard(Request $request)
    {
        $query = QueueTicket::with(['service', 'employee']);

        // Apply filters
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        } else {
            $query->whereDate('created_at', today());
        }

        if ($request->service && $request->service !== 'All Services') {
            $query->whereHas('service', function($q) use ($request) {
                $q->where('name', $request->service);
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();

        $stats = [
            'total_today' => QueueTicket::whereDate('created_at', today())->count(),
            'waiting' => QueueTicket::where('status', 'waiting')->count(),
            'serving' => QueueTicket::where('status', 'serving')->count(),
            'completed' => QueueTicket::whereDate('created_at', today())->where('status', 'completed')->count(),
        ];

        $services = Service::all();
        $employees = Employee::with('service')->get();

        return view('admin.dashboard', compact('tickets', 'stats', 'services', 'employees'));
    }

    public function reset()
    {
        $deletedCount = QueueTicket::whereDate('created_at', today())->count();
        QueueTicket::whereDate('created_at', today())->delete();
        
        return redirect()->route('admin.dashboard')->with('success', "Queue reset successfully! Deleted $deletedCount tickets for today.");
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    // Employee CRUD Methods
    public function storeEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:employees',
            'service_id' => 'required|exists:services,id',
            'password' => 'required|string|min:6',
            'active' => 'boolean'
        ]);

        Employee::create([
            'name' => $request->name,
            'username' => $request->username,
            'service_id' => $request->service_id,
            'password' => Hash::make($request->password),
            'active' => $request->has('active'),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Employee created successfully!');
    }

    public function updateEmployee(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:employees,username,' . $employee->id,
            'service_id' => 'required|exists:services,id',
            'password' => 'nullable|string|min:6',
            'active' => 'boolean'
        ]);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'service_id' => $request->service_id,
            'active' => $request->has('active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $employee->update($updateData);

        return redirect()->route('admin.dashboard')->with('success', 'Employee updated successfully!');
    }

    public function destroyEmployee(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Employee deleted successfully!');
    }
}
