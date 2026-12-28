@php $akun = $user ?? null; @endphp

@if (session('error')) <div class="alert-error">{{ session('error') }}</div> @endif

@foreach (['name' => 'Nama', 'email' => 'Email', 'no_whatsapp' => 'No. WhatsApp'] as $field => $label)
    <div class="form-group">
        <label for="{{ $field }}">{{ $label }}</label>
        <input type="{{ $field === 'email' ? 'email' : 'text' }}" id="{{ $field }}" name="{{ $field }}"
               value="{{ old($field, $akun?->$field) }}" @required($field !== 'no_whatsapp')>
        @error($field) <span class="error-message">{{ $message }}</span> @enderror
    </div>
@endforeach

<div class="form-group">
    <label for="role">Role</label>
    <select id="role" name="role">
        @foreach (['mahasiswa', 'admin'] as $role)
            <option value="{{ $role }}" @selected(old('role', $akun->role ?? 'mahasiswa') === $role)>
                {{ ucfirst($role) }}
            </option>
        @endforeach
    </select>
    @error('role') <span class="error-message">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="password">Password {{ $akun ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="password" id="password" name="password" @required(!$akun)>
    @error('password') <span class="error-message">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" @required(!$akun)>
</div>

<button type="submit" class="save-button">Simpan</button>
<a href="{{ route('admin.users.index') }}" class="cancel-button">Batal</a>