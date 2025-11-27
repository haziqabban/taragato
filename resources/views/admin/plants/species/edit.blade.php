@extends('layouts.app')

@section('content')
<section class="content">
    <div class="container-fluid">

        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Species
                        <small class="text-muted">Update species details</small>
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <a href="{{ route('species.index') }}"
                       class="btn btn-default btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-arrow-left"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('species.index') }}">Species List</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Species</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>Update Species</h2>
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

                        <form method="POST" action="{{ route('species.update', $species->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="plant_id">Plant</label>
                                <select name="plant_id" id="plant_id" class="form-control" required>
                                    <option value="">-- Select Plant --</option>
                                    @foreach($plants as $plant)
                                        <option value="{{ $plant->id }}"
                                            {{ old('plant_id', $species->plant_id) == $plant->id ? 'selected' : '' }}>
                                            {{ $plant->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="name">Species Name</label>
                                <input type="text" name="name" id="name"
                                       class="form-control"
                                       value="{{ old('name', $species->name) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="code">Species Code (optional)</label>
                                <input type="text" name="code" id="code"
                                       class="form-control"
                                       value="{{ old('code', $species->code) }}"
                                       placeholder="e.g. SP-01">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Species</button>
                            <a href="{{ route('species.index') }}" class="btn btn-default">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
