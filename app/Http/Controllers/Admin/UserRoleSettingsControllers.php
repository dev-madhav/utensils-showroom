<?php
// =========================================================
// app/Http/Controllers/Admin/UserController.php
// =========================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Role, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')->latest();
        if ($s = $request->search) {
            $query->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%");
        }
        if ($request->role_id) $query->where('role_id', $request->role_id);
        $users = $query->paginate(15)->withQueryString();
        $roles = Role::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'phone'                 => 'nullable|string|max:15',
            'role_id'               => 'required|exists:roles,id',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
            'is_active'             => 'nullable|boolean',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['password_confirmation']);

        $user = User::create($data);
        AuditLog::log('user.created', $user);
        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' created successfully.");
    }

    public function edit(User $user)
    {
        $roles = Role::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'phone'    => 'nullable|string|max:15',
            'role_id'  => 'required|exists:roles,id',
            'is_active'=> 'nullable|boolean',
            'password' => 'nullable|min:8|confirmed',
            'avatar'   => 'nullable|image|max:1024',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        AuditLog::log('user.updated', $user);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        AuditLog::log('user.deleted', $user);
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        AuditLog::log("user.{$status}", $user);
        return back()->with('success', "User {$status} successfully.");
    }
}

// =========================================================
// app/Http/Controllers/Admin/RoleController.php
// =========================================================
namespace App\Http\Controllers\Admin;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->latest()->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $allPermissions = config('showroom.default_permissions.admin');
        return view('admin.roles.create', compact('allPermissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active'   => 'nullable|boolean',
        ]);

        $data['slug']      = \Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        $role = Role::create($data);
        AuditLog::log('role.created', $role);
        return redirect()->route('admin.roles.index')->with('success', "Role '{$role->name}' created.");
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name'        => "required|string|max:255|unique:roles,name,{$role->id}",
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active'   => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $role->update($data);
        AuditLog::log('role.updated', $role);
        return redirect()->route('admin.roles.index')->with('success', 'Role updated.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return back()->with('error', 'Cannot delete role that has users assigned.');
        }
        AuditLog::log('role.deleted', $role);
        $role->delete();
        return back()->with('success', 'Role deleted.');
    }
}

// =========================================================
// app/Http/Controllers/Admin/SettingsController.php
// =========================================================
namespace App\Http\Controllers\Admin;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $textFields = [
            'company_name','company_email','company_phone',
            'company_address','company_city','company_state','company_pincode',
            'company_gst','company_pan','company_cin',
            'invoice_prefix','purchase_prefix','currency_symbol',
            'low_stock_threshold','invoice_footer_text',
        ];
        $toggleFields = ['enable_gst', 'enable_barcode', 'enable_loyalty'];

        foreach ($textFields as $field) {
            if ($request->has($field)) {
                \App\Models\Setting::set($field, $request->input($field), 'company');
            }
        }
        foreach ($toggleFields as $field) {
            \App\Models\Setting::set($field, $request->boolean($field) ? '1' : '0', 'company');
        }

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('settings', 'public');
            \App\Models\Setting::set('company_logo', $path, 'company');
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}

// =========================================================
// app/Http/Controllers/Admin/AuditLogController.php
// =========================================================
namespace App\Http\Controllers\Admin;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\AuditLog::with('user')->latest('created_at');

        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->action)  $query->where('action', 'like', "%{$request->action}%");
        if ($request->from)    $query->whereDate('created_at', '>=', $request->from);
        if ($request->to)      $query->whereDate('created_at', '<=', $request->to);

        $logs  = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name']);
        return view('admin.audit-logs.index', compact('logs', 'users'));
    }
}
