@extends('layouts.app')

@section('title', 'User Detail')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <a href="{{ route('users.index') }}" class="btn btn-light mb-3">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
        <h2 style="color: #0f172a;"><i class="bi bi-person-circle"></i> User Detail</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-body" style="padding: 2rem;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 style="color: #0f172a; font-weight: 600; margin: 0;"><i class="bi bi-person-fill"></i> User Information</h5>
                    <div>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteUser({{ $user->id }})">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                        <form id="delete-form-{{ $user->id }}" 
                              action="{{ route('users.destroy', $user->id) }}" 
                              method="POST" 
                              style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-person"></i> Full Name:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $user->name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-envelope"></i> Email:</strong>
                    </div>
                    <div class="col-md-8">
                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-phone"></i> Phone:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($user->phone)
                            <a href="tel:{{ $user->phone }}">{{ $user->phone }}</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-geo-alt"></i> Address:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($user->address)
                            {{ $user->address }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="bi bi-heart"></i> Hobbies:</strong>
                    </div>
                    <div class="col-md-8">
                        @if($user->hobbies->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($user->hobbies as $hobby)
                                    <span class="badge bg-primary badge-hobby">
                                        <i class="bi bi-heart-fill"></i> {{ $hobby->hobby_name }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">No hobbies added</span>
                        @endif
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-4">
                        <strong><i class="bi bi-calendar"></i> Created At:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $user->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <strong><i class="bi bi-clock-history"></i> Last Updated:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $user->updated_at->format('d M Y, H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            document.getElementById('delete-form-' + userId).submit();
        }
    }
</script>
@endpush