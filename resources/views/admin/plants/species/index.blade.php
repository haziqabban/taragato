@extends('layouts.app')

@section('content')
<section class="">
    <div class="">

        <div class="block-header">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <h2>Species List
                        <small class="text-muted">Manage all species</small>
                    </h2>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <a href="{{ route('species.create') }}"
                       class="btn btn-primary btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-plus"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Species List</li>
                    </ul>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Filter by plant --}}
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="body">
                        <form method="GET" class="row">
                            <div class="col-md-4">
                                <label>Plant</label>
                                <select name="plant_id" class="form-control">
                                    <option value="">-- All Plants --</option>
                                    @foreach($plants as $plant)
                                        <option value="{{ $plant->id }}"
                                            {{ request('plant_id') == $plant->id ? 'selected' : '' }}>
                                            {{ $plant->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary m-r-10" type="submit">Filter</button>
                                <a href="{{ route('species.index') }}" class="btn btn-default">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- List --}}
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Species</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Species Name</th>
                                    <th>Code</th>
                                    <th>Size</th>
                                    <th>Count</th>
                                    <th>Plant</th>
                                    <th width="140">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($species as $index => $sp)
                                    <tr>
                                        <td>{{ $species->firstItem() + $index }}</td>
                                        <td>{{ $sp->name }}</td>
                                        <td>{{ $sp->code ?? '-' }}</td>
                                        <td>{{ $sp->size ?? '-' }}</td>
                                        <td>{{ $sp->count ?? '-' }}</td>
                                        <td>{{ $sp->plant->name ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('species.edit', $sp->id) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>
                                            <form action="{{ route('species.destroy', $sp->id) }}"
                                                  method="POST"
                                                  style="display:inline-block"
                                                  onsubmit="return confirm('Delete this species?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No species found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $species->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
