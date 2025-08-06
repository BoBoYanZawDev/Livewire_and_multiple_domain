<div class="container">
        <h4 class="mb-4">New User</h4>

        <div class="card">
            <div class="card-body">
                <form wire:submit="save"  autocomplete="off">
                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input type="text" class="form-control" id="name" wire:model='name' required>
                    </div>
                    @error('name')
                    <p class="text-danger my-3 text-sm">{{ $message }}</p>
                    @enderror


                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" wire:model='email' required>
                    </div>
                    @error('email')
                    <p class="text-danger my-3 text-sm">{{ $message }}</p>
                    @enderror

                    <div class="mb-3">
                        <label for="item_name" class="form-label">Password</label>
                        <input type="password" class="form-control" id="item_name" name="password" wire:model='password' required>
                    </div>

                    @error('password')
                    <p class="text-danger my-3 text-sm">{{ $message }}</p>
                    @enderror
                    <div class="mb-3">
                        <label for="item_name" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="item_name" name="password_confirmation" wire:model='password_confirmation' required>
                    </div>

                    <button type="submit" class="btn btn-primary  float-end">Save User</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary float-end me-3">Cancel</a>
                </form>
            </div>
        </div>
    </div>