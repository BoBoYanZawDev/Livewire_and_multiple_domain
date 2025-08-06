<div class="container">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <div class="mb-3">
        <input type="text" class="form-control" placeholder="search..." wire:model.live="search">
      </div>
      <a href="{{ route('users.create') }}" wire:navigate class="btn btn-primary mb-3 px-3">Create</a>
      <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
        Add User
      </button>

    </div>
    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td>
              {{$users->firstItem() + $loop->index}}
            </td>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->created_at}}</td>
            <td> <button class="btn btn-sm btn-warning"
                wire:click="editUser({{ $user->id }})"
                data-bs-toggle="modal"
                data-bs-target="#editModal">
                Edit
              </button></td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="5">
              {{$users->links()}}
            </td>
          </tr>
      </table>
    </div>
  </div>
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
    aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog">
      <div class="modal-content">
        <form wire:submit.prevent="updateUser">
          <div class="modal-header">
            <h5 class="modal-title">Edit User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"
              aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label>Name</label>
              <input type="text" wire:model.defer="name" class="form-control">
              @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" wire:model.defer="email" class="form-control">
              @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary"
              data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @if (session()->has('success'))
  <div class="alert alert-success mt-3">
    {{ session('success') }}
  </div>
  @endif
  <!-- Add User Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog">
      <div class="modal-content">
        <form wire:submit.prevent="createUser">
          <div class="modal-header">
            <h5 class="modal-title" id="addModalLabel">Add New User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label>Name</label>
              <input type="text" class="form-control" wire:model.defer="newName">
              @error('newName') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" class="form-control" wire:model.defer="newEmail">
              @error('newEmail') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
              <label>passwrod</label>
              <input type="passwrod" class="form-control" wire:model.defer="passwrod">
              @error('passwrod') <small class="text-danger">{{ $passwrod }}</small> @enderror
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Add</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>
<script>
  console.log('Script loaded');
  document.addEventListener('livewire:init', () => {
    console.log('Livewire initialized');
    Livewire.hook('message.processed', (message, component) => {
      console.log('Livewire message processed');
    });
  });
  window.addEventListener('close-modal', () => {
    const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
    if (modal) modal.hide();
  });
</script>