@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
  <div class="container-fluid">
    @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Roles</h3>
      <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">New Role</a>
    </div>

    <form method="get" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search roles...">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
      </div>
    </form>

    <div class="card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Name</th>
                <th>Permissions</th>
                <th style="width: 180px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($roles as $role)
                <tr>
                  <td class="fw-semibold">{{ $role->name }}</td>
                  <td>
                    @if($role->permissions->isEmpty())
                      <span class="text-muted">None</span>
                    @else
                      <span class="text-nowrap">{{ $role->permissions->pluck('name')->implode(', ') }}</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('admin.roles.destroy', $role) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this role?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger" @if($role->name==='admin') disabled @endif>Delete</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No roles found</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      <div class="card-footer">
        {{ $roles->links() }}
      </div>
    </div>
  </div>
@endsection