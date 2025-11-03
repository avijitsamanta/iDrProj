@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
  <div class="container-fluid">
    <h3 class="mb-3">Edit Role</h3>

    <div class="card">
      <div class="card-body">
        <form method="post" action="{{ route('admin.roles.update', $role) }}">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Permissions</label>
            <div class="row">
              @foreach($permissions as $permission)
                <div class="col-md-4 mb-2">
                  <div class="form-check">
                    <input class="form-check-input"
                      type="checkbox"
                      name="permissions[]"
                      id="perm_{{ $permission->id }}"
                      value="{{ $permission->name }}"
                      @checked(in_array($permission->name, $rolePermissions))>
                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                  </div>
                </div>
              @endforeach
            </div>
            @error('permissions') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">Back</a>
            <button class="btn btn-primary" type="submit">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection