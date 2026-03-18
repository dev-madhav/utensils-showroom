<?php namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Role, Setting, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};

/* ══════════════════════════════════════ UserController ═══ */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('role')
            ->when($request->search, fn ($q, $s) =>
                $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
            )
            ->when($request->role_id, fn ($q, $r) => $q->where('role_id', $r))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'role_id'               => 'required|exists:roles,id',
            'phone'                 => 'nullable|string|max:15',
            'password'              => 'required|min:8|confirmed',
            'is_active'             => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['password']  = Hash::make($data['password']);

        $user = User::create($data);
        AuditLog::log('user.created', $user);
        return back()->with('success', "User '{$user->name}' created.");
    }

    public function edit(User $user)
    {
        $roles = Role::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => "required|email|unique:users,email,{$user->id}",
            'role_id'   => 'required|exists:roles,id',
            'phone'     => 'nullable|string|max:15',
            'is_active' => 'nullable|boolean',
            'password'  => 'nullable|min:8|confirmed',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = Hash::make($data['password']);

        $user->update($data);
        AuditLog::log('user.updated', $user);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error', 'Cannot delete your own account.');
        AuditLog::log('user.deleted', $user);
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}

/* ══════════════════════════════════════ RoleController ═══ */
class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->latest()->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'required|string|unique:roles,slug',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
        ]);
        $data['permissions'] = $request->permissions ?? [];
        $role = Role::create($data);
        AuditLog::log('role.created', $role);
        return back()->with('success', "Role '{$role->name}' created.");
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active'   => 'nullable|boolean',
        ]);
        $data['permissions'] = $request->permissions ?? [];
        $data['is_active']   = $request->boolean('is_active', true);
        $role->update($data);
        AuditLog::log('role.updated', $role);
        return back()->with('success', 'Role updated.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) return back()->with('error', 'Cannot delete a role that has users.');
        AuditLog::log('role.deleted', $role);
        $role->delete();
        return back()->with('success', 'Role deleted.');
    }
}

/* ═════════════════════════════════ SettingsController ═══ */
class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'company_name', 'company_email', 'company_phone',
            'company_address', 'company_city', 'company_state', 'company_pincode',
            'company_gst', 'company_pan', 'company_cin',
            'invoice_prefix', 'purchase_prefix', 'currency_symbol',
            'low_stock_threshold', 'tax_type',
            'receipt_footer', 'terms_conditions',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field), 'company');
            }
        }

        if ($request->hasFile('company_logo')) {
            $request->validate(['company_logo' => 'image|mimes:jpg,jpeg,png|max:1024']);
            $old = Setting::get('company_logo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('company_logo')->store('settings', 'public');
            Setting::set('company_logo', $path, 'company');
        }

        AuditLog::log('settings.updated');
        return back()->with('success', 'Settings saved successfully!');
    }
}

/* ═════════════════════════════════ AuditLogController ═══ */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->user_id, fn ($q, $u) => $q->where('user_id', $u))
            ->when($request->action,  fn ($q, $a) => $q->where('action', 'like', "%$a%"))
            ->when($request->from_date, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to_date,   fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);
        return view('admin.audit-logs.index', compact('logs', 'users'));
    }
}
