<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Update Password</h2>
        <p class="mt-1 text-sm text-gray-600">Ensure your account is using a long, random password to stay secure.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="current_password" class="form-label">Current Password</label>
            <input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            @error('current_password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password" class="form-label">New Password</label>
            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password">
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            @error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn btn-primary">Update Password</button>
            @if (session('status') === 'password-updated')
                <p class="text-sm text-success">Saved.</p>
            @endif
        </div>
    </form>
</section>
