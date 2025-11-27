@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Agent
                    <small class="text-muted">Update agent details</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('agents.index') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-format-list-bulleted"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Compass</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agents.index') }}">Agents</a></li>
                    <li class="breadcrumb-item active">Edit Agent</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">Please fix the errors below.</div>
        @endif

        <form action="{{ route('agents.update', $agent->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- BASIC INFORMATION --}}
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Basic</strong> Information 
                                <small>Update agent personal details</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="first_name" type="text" class="form-control" placeholder="First Name" value="{{ old('first_name', $agent->first_name) }}" required>
                                        @error('first_name')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="last_name" type="text" class="form-control" placeholder="Last Name" value="{{ old('last_name', $agent->last_name) }}">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="phone_number" type="text" class="form-control" placeholder="Phone No." value="{{ old('phone_number', $agent->phone_number) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="date_of_birth" type="date" class="form-control" value="{{ old('date_of_birth', $agent->date_of_birth) }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="age" type="number" class="form-control" placeholder="Age" value="{{ old('age', $agent->age) }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <select name="gender" class="form-control show-tick">
                                        <option value="">-- Gender --</option>
                                        <option value="Male"   @selected(old('gender', $agent->gender) == 'Male')>Male</option>
                                        <option value="Female" @selected(old('gender', $agent->gender) == 'Female')>Female</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="email" type="email" class="form-control" placeholder="Enter Email" value="{{ old('email', $agent->email) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Profile Image</label>
                                        @if ($agent->avatar)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/'.$agent->avatar) }}" alt="avatar" width="64" class="rounded">
                                            </div>
                                        @endif
                                        <input name="avatar" type="file" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <textarea name="bio" rows="4" class="form-control no-resize" placeholder="Description">{{ old('bio', $agent->bio) }}</textarea>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="active" id="active" class="form-check-input" value="1" {{ old('active', $agent->active) ? 'checked' : '' }}>
                                        <label for="active" class="form-check-label">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACCOUNT + SOCIAL INFORMATION --}}
            <div class="row clearfix">
                <div class="col-lg-6 col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Account</strong> Information 
                                <small>Change password if needed</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="password" type="password" class="form-control" placeholder="New Password (optional)">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm Password">
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Social</strong> Information 
                                <small>Update social links</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="facebook" type="url" class="form-control" placeholder="Facebook URL" value="{{ old('facebook', $agent->facebook) }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="twitter" type="url" class="form-control" placeholder="Twitter URL" value="{{ old('twitter', $agent->twitter) }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="google" type="url" class="form-control" placeholder="Google URL" value="{{ old('google', $agent->google) }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="linkedin" type="url" class="form-control" placeholder="LinkedIn URL" value="{{ old('linkedin', $agent->linkedin) }}">
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>

            {{-- SINGLE FINAL UPDATE BUTTON --}}
            <div class="row clearfix">
                <div class="col-lg-12 text-right m-t-10 m-b-20">
                    <button type="submit" class="btn btn-primary btn-round">Update</button>
                    <a href="{{ route('agents.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
