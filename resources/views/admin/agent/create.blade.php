@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Add Agent
                    <small class="text-muted">Welcome to Compass</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('agents.index') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-format-list-bulleted"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agents.index') }}">Agents</a></li>
                    <li class="breadcrumb-item active">Add Agent</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('agents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- BASIC INFORMATION --}}
            <div class="row clearfix">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2><strong>Basic</strong> Information 
                                <small>Enter agent basic details below</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="first_name" type="text" class="form-control" placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="last_name" type="text" class="form-control" placeholder="Last Name">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input name="phone_number" type="text" class="form-control" placeholder="Phone No.">
                                    </div>
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="date_of_birth" type="date" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="age" type="number" class="form-control" placeholder="Age">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <select name="gender" class="form-control show-tick">
                                        <option value="">-- Gender --</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <input name="email" type="email" class="form-control" placeholder="Enter Email">
                                    </div>
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Profile Image</label>
                                        <input type="file" name="avatar" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <textarea name="bio" rows="4" class="form-control no-resize" placeholder="Description"></textarea>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="active" id="active" class="form-check-input" value="1" checked>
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
                                <small>Enter login credentials</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="password" type="password" class="form-control" placeholder="Password" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm Password" required>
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
                                <small>Optional social links</small>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row clearfix">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="facebook" type="url" class="form-control" placeholder="Facebook URL">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="twitter" type="url" class="form-control" placeholder="Twitter URL">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="google" type="url" class="form-control" placeholder="Google URL">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input name="linkedin" type="url" class="form-control" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>

            {{-- SINGLE FINAL SUBMIT BUTTON --}}
            <div class="row clearfix">
                <div class="col-lg-12 text-right m-t-10 m-b-20">
                    <button type="submit" class="btn btn-primary btn-round">Submit</button>
                    <a href="{{ route('agents.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                </div>
            </div>

        </form>
    </div>
</section>
@endsection
