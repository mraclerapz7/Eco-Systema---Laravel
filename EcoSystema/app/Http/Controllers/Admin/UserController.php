<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UsersExport;
use App\Exports\UsersTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportUsersRequest;
use App\Imports\UsersImport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class UserController extends Controller
{
    // Menampilkan daftar pengguna (role user) beserta saldo wallet dan jumlah setoran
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

    // Menampilkan detail profil, transaksi wallet, setoran, dan pesanan pengguna
    public function show(User $user): View
    {
        abort_unless($user->role === 'user', 404);
        $user->load(['wallet.transactions', 'submissions.category', 'orders.product']);

        return view('admin.users.show', compact('user'));
    }

    // Mengubah status akun pengguna antara active dan suspended
    public function toggle(User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 403);
        $user->update([
            'status' => $user->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', 'Status pengguna ' . $user->name . ' diperbarui menjadi ' . $user->status . '.');
    }

    // Mengunduh daftar pengguna dalam format Excel
    public function export(Request $request)
    {
        return Excel::download(
            new UsersExport($request->only(['status', 'search'])),
            'ecosystema-pengguna-' . now()->format('Ymd') . '.xlsx'
        );
    }

    // Mengunduh template Excel untuk import pengguna baru
    public function template()
    {
        return Excel::download(
            new UsersTemplateExport,
            'ecosystema-template-pengguna.xlsx'
        );
    }

    // Mengimpor data pengguna baru dari file Excel/CSV
    public function import(ImportUsersRequest $request): RedirectResponse
    {
        $import = new UsersImport;

        try {
            DB::transaction(function () use ($import, $request) {
                Excel::import($import, $request->file('file'));
            });
        } catch (ExcelValidationException $e) {
            $messages = collect($e->failures())
                ->take(5)
                ->map(fn ($failure) => 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors()))
                ->all();

            return back()->withErrors($messages);
        }

        if ($import->getImportedCount() === 0) {
            return back()->withErrors(['file' => 'File tidak berisi data pengguna yang dapat diimpor.']);
        }

        return back()->with('success', $import->getImportedCount() . ' pengguna baru berhasil diimpor dari Excel.');
    }
}
