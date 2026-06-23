<form method="post" action="{{ route('profile.destroy') }}">
    @csrf @method('delete')

    <p class="text-muted">Once deleted, all your data will be permanently removed.</p>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password">
        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure? This cannot be undone!')">Delete Account</button>
</form>