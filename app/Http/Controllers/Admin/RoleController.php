<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
	public function index(Request $request)
	{
		$q = $request->string('q')->toString();
		$roles = Role::query()
			->when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))
			->where('guard_name', 'web')
			->orderBy('name')
			->paginate(10)
			->withQueryString();

		return view('admin.roles.index', compact('roles', 'q'));
	}

	public function create()
	{
		$permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
		return view('admin.roles.create', compact('permissions'));
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'name' => ['required','string','max:255', Rule::unique('roles', 'name')->where('guard_name', 'web')],
			'permissions' => ['array'],
			'permissions.*' => ['string','exists:permissions,name'],
		]);

		$role = Role::create([
			'name' => $data['name'],
			'guard_name' => 'web',
		]);

		if (!empty($data['permissions'])) {
			$role->syncPermissions($data['permissions']);
		}

		return redirect()->route('admin.roles.index')->with('status', 'Role created.');
	}

	public function edit(Role $role)
	{
		abort_unless($role->guard_name === 'web', 404);
		$permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
		$rolePermissions = $role->permissions()->pluck('name')->toArray();

		return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
	}

	public function update(Request $request, Role $role)
	{
		abort_unless($role->guard_name === 'web', 404);

		$data = $request->validate([
			'name' => ['required','string','max:255', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id)],
			'permissions' => ['array'],
			'permissions.*' => ['string','exists:permissions,name'],
		]);

		$role->update(['name' => $data['name']]);
		$role->syncPermissions($data['permissions'] ?? []);

		return redirect()->route('admin.roles.index')->with('status', 'Role updated.');
	}

	public function destroy(Role $role)
	{
		abort_unless($role->guard_name === 'web', 404);
		if ($role->name === 'admin') {
			return back()->with('error', 'The admin role cannot be deleted.');
		}

		$role->delete();
		return redirect()->route('admin.roles.index')->with('status', 'Role deleted.');
	}
}