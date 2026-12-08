<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'name', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $users = User::with('wallet')
            ->withCount('submissions')
            ->where('role', 'user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(fn ($sub) => $sub->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
            })
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'user', 404);
        $user->load(['wallet.transactions', 'submissions.category', 'orders.product']);

        return view('admin.users.show', compact('user'));
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 403);
        $user->update([
            'status' => $user->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', 'Status pengguna ' . $user->name . ' diperbarui menjadi ' . $user->status . '.');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new UsersExport($request->only(['status', 'search'])),
            'ecosystema-pengguna-' . now()->format('Ymd') . '.xlsx'
        );
    }
}
