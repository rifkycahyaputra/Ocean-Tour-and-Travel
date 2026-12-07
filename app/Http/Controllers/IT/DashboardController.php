<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = User::query()
            ->selectRaw('COUNT(*) AS total_users')
            ->selectRaw('SUM(CASE WHEN role = ? THEN 1 ELSE 0 END) AS total_admins', [User::ROLE_ADMIN])
            ->selectRaw('SUM(CASE WHEN role = ? THEN 1 ELSE 0 END) AS total_it_accounts', [User::ROLE_IT])
            ->first();

        return view('it.dashboard', [
            'totalUsers' => (int) $counts->total_users,
            'totalAdmins' => (int) $counts->total_admins,
            'totalITAccounts' => (int) $counts->total_it_accounts,
            'recentAuditLogs' => DB::table('it_account_audit_logs')->latest('created_at')->limit(8)->get(),
        ]);
    }
}
