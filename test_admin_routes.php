<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING ADMIN FUNCTIONALITY ===\n";

// Test if we can create a new employee
$testEmployee = [
    'name' => 'Test Employee',
    'username' => 'test123',
    'service_id' => 1,
    'password' => 'password123',
    'active' => true
];

try {
    $employee = App\Models\Employee::create([
        'name' => $testEmployee['name'],
        'username' => $testEmployee['username'],
        'service_id' => $testEmployee['service_id'],
        'password' => bcrypt($testEmployee['password']),
        'active' => $testEmployee['active'],
    ]);
    
    echo "✓ Employee created successfully with ID: {$employee->id}\n";
    
    // Test update
    $employee->update(['name' => 'Updated Test Employee']);
    echo "✓ Employee updated successfully\n";
    
    // Test delete
    $employee->delete();
    echo "✓ Employee deleted successfully\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Check current employee count
$count = App\Models\Employee::count();
echo "Current employee count: $count\n"; 