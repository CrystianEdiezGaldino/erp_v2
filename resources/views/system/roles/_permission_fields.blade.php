@php
    $selected = array_map('intval', (array) ($selectedIds ?? []));
@endphp
@foreach($permissionsGrouped as $module => $permissions)
    <div class="mb-4">
        <h6 class="text-uppercase text-muted small mb-2">{{ $module }}</h6>
        <div class="row row-cols-1 row-cols-md-2 g-2">
            @foreach($permissions as $permission)
                <div class="col">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                               id="perm{{ $permission->id }}"
                               {{ in_array((int) $permission->id, $selected, true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="perm{{ $permission->id }}">
                            {{ $permission->display_name }}
                            <small class="text-muted d-block">{{ $permission->name }}</small>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach
