<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DepartmentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with('users')->orderBy('name')->get();
        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:departments,code',
            'description' => 'nullable|string',
            'head_name' => 'required|string|max:255',
            'head_email' => 'required|email|max:255|unique:department_accounts,email',
            'head_phone' => 'nullable|string|max:20',
            'account_password' => 'required|string|min:8|confirmed',
            'department_type' => 'required|in:academic,neutral,cashier',
        ]);

        try {
            // Map cashier to neutral for storage (cashier behaves like neutral but is distinguishable by code)
            $departmentType = $request->department_type === 'cashier' ? 'neutral' : $request->department_type;
            
            // Create the department
            $department = Department::create([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'head_name' => $request->head_name,
                'head_email' => $request->head_email,
                'head_phone' => $request->head_phone,
                'department_type' => $departmentType,
            ]);

            // Generate username from department code
            $username = strtolower($request->code) . '_head';

            // Create the department account with manual password
            DepartmentAccount::create([
                'department_id' => $department->id,
                'username' => $username,
                'email' => $request->head_email,
                'password' => Hash::make($request->account_password),
                'name' => $request->head_name,
                'position' => 'Department Head',
                'phone' => $request->head_phone,
                'is_active' => true,
            ]);

            return redirect()->route('admin.departments.index')
                ->with('success', 'Department and account created successfully! Login credentials: Username: ' . $username . ', Email: ' . $request->head_email);
        } catch (\Exception $e) {
            Log::error('Department creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to create department. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        // Load users excluding temporary department request users
        $department->load(['departmentAccounts']);
        $department->users = $department->users()->where('student_number', 'not like', 'DEPT-%')->get();
        return view('admin.departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'head_name' => 'nullable|string|max:255',
            'head_email' => 'nullable|email|max:255',
            'head_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        try {
            $department->update($request->all());
            return redirect()->route('admin.departments.index')
                ->with('success', 'Department updated successfully!');
        } catch (\Exception $e) {
            Log::error('Department update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update department. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        try {
            // Check if department has users
            if ($department->users()->count() > 0) {
                return back()->with('error', 'Cannot delete department with existing users. Please reassign users first.');
            }

            $department->delete();
            return redirect()->route('admin.departments.index')
                ->with('success', 'Department deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Department deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete department. Please try again.');
        }
    }

    /**
     * Toggle department status
     */
    public function toggleStatus(Department $department)
    {
        try {
            $department->update(['is_active' => !$department->is_active]);
            $status = $department->is_active ? 'activated' : 'deactivated';
            return back()->with('success', "Department {$status} successfully!");
        } catch (\Exception $e) {
            Log::error('Department status toggle failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update department status. Please try again.');
        }
    }

    /**
     * Show department accounts
     */
    public function accounts(Department $department)
    {
        $accounts = $department->departmentAccounts()->latest()->get();
        return view('admin.departments.accounts', compact('department', 'accounts'));
    }

    /**
     * Show create department account form
     */
    public function createAccount(Department $department)
    {
        return view('admin.departments.create-account', compact('department'));
    }

    /**
     * Store department account
     */
    public function storeAccount(Request $request, Department $department)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:department_accounts,username',
            'email' => 'required|email|max:255|unique:department_accounts,email',
            'password' => 'required|string|min:8|confirmed',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            DepartmentAccount::create([
                'department_id' => $department->id,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'name' => $request->name,
                'position' => $request->position,
                'phone' => $request->phone,
            ]);

            return redirect()->route('admin.departments.accounts', $department)
                ->with('success', 'Department account created successfully!');
        } catch (\Exception $e) {
            Log::error('Department account creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to create department account. Please try again.')
                ->withInput();
        }
    }

    /**
     * Delete department account
     */
    public function destroyAccount(Department $department, DepartmentAccount $account)
    {
        try {
            $account->delete();
            return back()->with('success', 'Department account deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Department account deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete department account. Please try again.');
        }
    }

    /**
     * Toggle department account status
     */
    public function toggleAccountStatus(Department $department, DepartmentAccount $account)
    {
        try {
            $account->update(['is_active' => !$account->is_active]);
            $status = $account->is_active ? 'activated' : 'deactivated';
            return back()->with('success', "Department account {$status} successfully!");
        } catch (\Exception $e) {
            Log::error('Department account status toggle failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update account status. Please try again.');
        }
    }
}
