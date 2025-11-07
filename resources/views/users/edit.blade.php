@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <a href="{{ route('users.index') }}" class="btn btn-light mb-3">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
        <h2 style="color: #0f172a;"><i class="bi bi-pencil-square"></i> Edit User</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-body" style="padding: 2rem;">
                <h5 class="mb-4" style="color: #0f172a; font-weight: 600;"><i class="bi bi-pencil-fill"></i> Edit User Information</h5>
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
                               placeholder="Enter full name"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}" 
                               placeholder="user@example.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', $user->phone) }}" 
                               placeholder="081234567890">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="3" 
                                  placeholder="Enter full address">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-heart"></i> Hobbies
                        </label>
                        <div id="hobbies-container">
                            @if(old('hobbies'))
                                @foreach(old('hobbies') as $index => $hobby)
                                    <div class="hobby-item mb-2">
                                        <div class="input-group">
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="hobbies[]" 
                                                   value="{{ $hobby }}" 
                                                   placeholder="Enter hobby">
                                            <button type="button" class="btn btn-danger remove-hobby" onclick="removeHobby(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @elseif($user->hobbies->count() > 0)
                                @foreach($user->hobbies as $hobby)
                                    <div class="hobby-item mb-2">
                                        <div class="input-group">
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="hobbies[]" 
                                                   value="{{ $hobby->hobby_name }}" 
                                                   placeholder="Enter hobby">
                                            <button type="button" class="btn btn-danger remove-hobby" onclick="removeHobby(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="hobby-item mb-2">
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control" 
                                               name="hobbies[]" 
                                               placeholder="Enter hobby">
                                        <button type="button" class="btn btn-danger remove-hobby" onclick="removeHobby(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addHobby()">
                            <i class="bi bi-plus-circle"></i> Add More Hobby
                        </button>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function addHobby() {
        const container = document.getElementById('hobbies-container');
        const hobbyItem = document.createElement('div');
        hobbyItem.className = 'hobby-item mb-2';
        hobbyItem.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control" name="hobbies[]" placeholder="Enter hobby">
                <button type="button" class="btn btn-danger remove-hobby" onclick="removeHobby(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(hobbyItem);
    }

    function removeHobby(button) {
        const container = document.getElementById('hobbies-container');
        if (container.children.length > 1) {
            button.closest('.hobby-item').remove();
        } else {
            alert('At least one hobby field is required!');
        }
    }
</script>
@endpush