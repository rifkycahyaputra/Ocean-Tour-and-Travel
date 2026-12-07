<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    private const ACTIONS = ['account.created', 'account.updated', 'role.changed', 'account.password_changed', 'account.deleted'];

    public function index(Request $request): View
    {
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $action = $request->query('action');

        $logs = DB::table('it_account_audit_logs')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('actor_name', 'like', '%'.$search.'%')
                        ->orWhere('actor_email', 'like', '%'.$search.'%')
                        ->orWhere('target_name', 'like', '%'.$search.'%')
                        ->orWhere('target_email', 'like', '%'.$search.'%')
                        ->orWhere('action', 'like', '%'.$search.'%')
                        ->orWhere('actor_user_id', 'like', '%'.$search.'%')
                        ->orWhere('target_user_id', 'like', '%'.$search.'%');
                });
            })
            ->when(is_string($action) && in_array($action, self::ACTIONS, true), fn (Builder $query) => $query->where('action', $action))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('it.audit-logs.index', [
            'logs' => $logs,
            'search' => $search,
            'action' => is_string($action) && in_array($action, self::ACTIONS, true) ? $action : '',
            'actions' => self::ACTIONS,
        ]);
    }
}
