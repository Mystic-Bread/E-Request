<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Management - Cashier</title>
    <link rel="icon" type="image/png" href="{{ asset('/img/USTPLOGO.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            border-left: 4px solid #1f2937 !important;
            background-color: #f3f4f6 !important;
        }
        #sidebar {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Left Sidebar -->
        <div id="sidebar" class="w-64 bg-white shadow-lg flex flex-col fixed md:relative min-h-screen z-40">
            <!-- USTP Logo Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="text-center">
                    <div class="mb-4">
                        <div class="w-24 h-24 mx-auto rounded-lg flex items-center justify-center relative overflow-hidden">
                            <img src="{{ asset('/img/USTPLOGO.png') }}" alt="USTP Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="relative">
                        <div class="text-xs font-semibold text-gray-600 leading-tight">
                            UNIVERSITY OF SCIENCE AND<br>
                            TECHNOLOGY OF SOUTHERN<br>
                            PHILIPPINES
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cashier Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-300 rounded-full mb-3 flex items-center justify-center overflow-hidden">
                        @if($departmentAccount->profile_picture)
                            <img src="{{ asset('storage/' . $departmentAccount->profile_picture) }}" alt="Profile Picture" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-cash-register text-2xl text-gray-600"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $departmentAccount->name }}</h3>
                    <div class="text-black px-3 py-1 rounded-full text-sm font-medium" style="background-color: #ffbe0b;">
                        Cashier
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('department.dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.dashboard') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.document-requests') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.document-requests') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-eye mr-3"></i>
                            View Requests
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.students') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.students') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            View Students
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.cashier.payments.index') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg sidebar-active">
                            <i class="fas fa-money-check-alt mr-3"></i>
                            Payment Management
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.request-history') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.request-history') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-history mr-3"></i>
                            Request History
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.notifications') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.notifications') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('department.account') }}" class="flex items-center px-4 py-3 text-gray-600 rounded-lg {{ request()->routeIs('department.account') ? 'sidebar-active' : '' }}">
                            <i class="fas fa-user-cog mr-3"></i>
                            Account
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('department.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-white rounded-lg transition-colors" style="background-color: #023e8a;" onmouseover="this.style.backgroundColor='#022d6b'" onmouseout="this.style.backgroundColor='#023e8a'">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-900">Payment Management</h1>
                <p class="text-gray-600 mt-1">Manage and approve payments for document requests</p>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 p-8 overflow-y-auto">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Pending Payments</p>
                                <p class="text-2xl font-bold text-yellow-600">{{ $totalPending }}</p>
                            </div>
                            <div class="bg-yellow-100 rounded-full p-3">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Cleared Payments</p>
                                <p class="text-2xl font-bold text-green-600">{{ $totalCleared }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Pending Amount</p>
                                <p class="text-2xl font-bold text-blue-600">₱{{ number_format($totalAmountPending, 2) }}</p>
                            </div>
                            <div class="bg-blue-100 rounded-full p-3">
                                <i class="fas fa-peso-sign text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Cleared</p>
                                <p class="text-2xl font-bold text-purple-600">₱{{ number_format($totalAmountCleared, 2) }}</p>
                            </div>
                            <div class="bg-purple-100 rounded-full p-3">
                                <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="mb-6">
                    <div class="flex space-x-4">
                        <a href="{{ route('department.cashier.payments.index', ['filter' => 'pending']) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ $filter === 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-clock mr-2"></i>Pending Payments
                        </a>
                        <a href="{{ route('department.cashier.payments.index', ['filter' => 'cleared']) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ $filter === 'cleared' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-check-circle mr-2"></i>Payments Paid
                        </a>
                        <a href="{{ route('department.cashier.payments.index', ['filter' => 'all']) }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            <i class="fas fa-list mr-2"></i>All Payments
                        </a>
                        <a href="{{ route('department.cashier.payments.reports') }}" 
                           class="px-6 py-3 rounded-lg font-semibold text-sm transition-colors bg-purple-600 text-white hover:bg-purple-700">
                            <i class="fas fa-chart-bar mr-2"></i>Reports
                        </a>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Request #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($payments as $payment)
                                <tr class="hover:bg-gray-100 cursor-pointer transition-colors" onclick="window.location='{{ route('department.cashier.payments.show', $payment->id) }}'">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $payment->request_number }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $payment->user->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $payment->student_number }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">₱{{ number_format($payment->total_payment, 2) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            // Check if cashier has approved this payment
                                            $cashierApproval = $payment->departmentApprovals->first(function($approval) use ($departmentAccount) {
                                                return $approval->department_account_id === $departmentAccount->id && $approval->status === 'approved';
                                            });
                                            $isPaid = $cashierApproval !== null;
                                        @endphp
                                        @if($isPaid)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Paid
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $payment->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('department.cashier.payments.show', $payment->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No payments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>

