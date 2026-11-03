<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedEntry;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));
        $perPage = min(100, max(10, (int) $request->query('per_page', 10)));

        $scopedAgent = auth()->user()->isScopedCallAgent();

        // On the Pending tab, admin/assign-capable staff default to the unassigned
        // queue. ?agent=<id> drills into one CRM's assigned-but-pending orders
        // instead (clicked from the per-agent boxes below); ?agent=all shows every
        // pending order regardless of assignment.
        $agentFilter = $request->query('agent');

        // Cancelled tab gets the same clickable-box filter pattern as Pending:
        // ?blocked=only shows just orders whose IP/device is on the block list,
        // default shows everything else (the "clean" cancels).
        $blockedFilter = $request->query('blocked');
        $cancelledBlockedCount = 0;
        $cancelledCleanCount = 0;

        if ($status === 'cancelled' && ! $scopedAgent) {
            $blockedIps = BlockedEntry::where('type', 'ip')->pluck('value')->all();
            $blockedDevices = BlockedEntry::where('type', 'device')->pluck('value')->all();

            $cancelledBlockedCount = ($blockedIps || $blockedDevices)
                ? Order::where('status', 'cancelled')
                    ->where(fn ($w) => $w->whereIn('ip', $blockedIps)->orWhereIn('device_id', $blockedDevices))
                    ->count()
                : 0;
            $cancelledCleanCount = Order::where('status', 'cancelled')->count() - $cancelledBlockedCount;
        }

        $orders = Order::with('items.product', 'agent', 'comments')->withCount('comments')
            ->when($scopedAgent, fn ($query) => $query->where('assigned_to', auth()->id()))
            ->when(! $scopedAgent && $status === 'pending', function ($query) use ($agentFilter) {
                if ($agentFilter === 'all') {
                    return;
                }
                if (ctype_digit((string) $agentFilter)) {
                    $query->where('assigned_to', (int) $agentFilter);
                } else {
                    $query->whereNull('assigned_to');
                }
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($status === 'cancelled' && ! $scopedAgent, function ($query) use ($blockedFilter) {
                $blockedIps = BlockedEntry::where('type', 'ip')->pluck('value')->all();
                $blockedDevices = BlockedEntry::where('type', 'device')->pluck('value')->all();

                if ($blockedFilter === 'only') {
                    $query->where(fn ($w) => $w->whereIn('ip', $blockedIps)->orWhereIn('device_id', $blockedDevices));
                } elseif ($blockedIps || $blockedDevices) {
                    $query->where(fn ($w) => $w->whereNotIn('ip', $blockedIps)->orWhereNull('ip'))
                        ->where(fn ($w) => $w->whereNotIn('device_id', $blockedDevices)->orWhereNull('device_id'));
                }
            })
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('invoice_no', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%")))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $counts = Order::when($scopedAgent, fn ($query) => $query->where('assigned_to', auth()->id()))
            ->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        $pendingByAgent = collect();
        $pendingUnassignedCount = 0;

        if (! $scopedAgent) {
            $pendingUnassignedCount = Order::where('status', 'pending')->whereNull('assigned_to')->count();
            $counts['pending'] = $pendingUnassignedCount;

            $pendingByAgent = Order::where('status', 'pending')
                ->whereNotNull('assigned_to')
                ->selectRaw('assigned_to, COUNT(*) as c')
                ->groupBy('assigned_to')
                ->with('agent:id,name')
                ->get()
                ->map(fn ($row) => ['id' => $row->assigned_to, 'name' => $row->agent->name ?? 'Unknown', 'count' => $row->c])
                ->sortByDesc('count')
                ->values();
        }

        return view('admin.orders.index', compact(
            'orders', 'status', 'q', 'counts', 'perPage',
            'agentFilter', 'pendingByAgent', 'pendingUnassignedCount',
            'blockedFilter', 'cancelledBlockedCount', 'cancelledCleanCount'
        ));
    }

    public function bulkAssign(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->is_admin || ($user->role && $user->role->hasPermission('callcenter-assign')), 403);

        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'agent_id' => 'nullable|string', // user id, 'random', or '' to unassign
        ]);

        $pick = $data['agent_id'] ?? '';

        if ($pick === '') {
            $count = Order::whereIn('id', $data['ids'])->update(['assigned_to' => null, 'assigned_at' => null]);

            return back()->with('success', $count.' order(s) unassigned.');
        }

        if ($pick === 'random') {
            $pool = User::whereNotNull('role_id')->where('is_admin', false)->pluck('id')->shuffle()->values();
            if ($pool->isEmpty()) {
                return back()->with('error', 'No agents available.');
            }
            foreach (array_values($data['ids']) as $i => $id) {
                Order::whereKey($id)->update(['assigned_to' => $pool[$i % $pool->count()], 'assigned_at' => now()]);
            }

            return back()->with('success', count($data['ids']).' order(s) randomly assigned among '.$pool->count().' agent(s).');
        }

        $request->validate(['agent_id' => 'exists:users,id']);
        $count = Order::whereIn('id', $data['ids'])->update(['assigned_to' => (int) $pick, 'assigned_at' => now()]);

        return back()->with('success', $count.' order(s) assigned.');
    }

    public function bulkStatus(Request $request)
    {
        abort_unless(auth()->user()->hasPerm('orders-status-change'), 403, 'You do not have permission to change order status.');

        $data = $request->validate([
            'status' => 'required|in:'.implode(',', Order::statuses()),
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $count = Order::whereIn('id', $data['ids'])->update(['status' => $data['status']]);

        return back()->with('success', $count.' order(s) updated to '.$data['status'].'.');
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'customer');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless(auth()->user()->hasPerm('orders-status-change'), 403, 'You do not have permission to change order status.');

        $request->validate(['status' => 'required|in:'.implode(',', Order::statuses())]);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated to '.$request->status.'.');
    }

    public function invoice(Order $order)
    {
        abort_unless(auth()->user()->hasPerm('orders-invoice-print'), 403, 'You do not have permission to print invoices.');

        $order->load('items.product:id,regular_price,sale_price,warranty_months');

        return view('admin.orders.invoice', compact('order'));
    }

    public function destroy(Order $order)
    {
        abort_unless(auth()->user()->hasPerm('orders-delete'), 403, 'You do not have permission to delete orders.');

        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }
}
