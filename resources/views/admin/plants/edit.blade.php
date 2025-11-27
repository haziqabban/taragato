@extends('layouts.app')

@section('content')
<section class="">
    <div class="">

        <div class="block-header">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <h2>Edit Plant
                        <small class="text-muted">Update plant details</small>
                    </h2>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <a href="{{ route('plants.index') }}"
                       class="btn btn-default btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-arrow-left"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('plants.index') }}">Plant List</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Plant</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>Update Plant</h2>
                    </div>
                    <div class="body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('plants.update', $plant->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="name">Plant Name</label>
                                <input type="text" name="name" id="name"
                                       class="form-control"
                                       value="{{ old('name', $plant->name) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="code">Plant Code (optional)</label>
                                <input type="text" name="code" id="code"
                                       class="form-control"
                                       value="{{ old('code', $plant->code) }}"
                                       placeholder="e.g. PLT-001">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Plant</button>
                            <a href="{{ route('plants.index') }}" class="btn btn-default">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
