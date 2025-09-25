@extends('layouts.app')

@section('main')
    <div class="container">
        <div class="row my-5">
            <div class="col-md-3">
                @include('layouts.sidebar')
            </div>
            <div class="col-md-9">
                @include('layouts.message')
                <div class="card border-0 shadow">
                    <div class="card-header  text-white">
                        Profile
                    </div>
                    <div class="card-body">
                        <form action="{{ route('account.changePassword') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Current Password</label>
                                <input type="password" class="form-control"
                                    placeholder="Current Password" name="curr_password" id="curr_password" />
                                @error('curr_password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">New Password</label>
                                <input type="password" class="form-control"
                                    placeholder="New Password" name="password" id="password" />
                                @error('password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control"
                                    placeholder="Confirm New Password" name="password_confirmation" id="password_confirmation" />
                            </div>
                            
                            <button class="btn btn-primary mt-2">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
