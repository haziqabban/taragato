@extends('layouts.app')

@section('content')
<section class="">
    <div class="">

        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Plant List
                        <small class="text-muted">Manage all plants</small>
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <a href="{{ route('plants.create') }}"
                       class="btn btn-primary btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-plus"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Plant List</li>
                    </ul>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Plants</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Plant Name</th>
                                    <th>Code</th>
                                    <th>Total Species</th>
                                    <th>Total Entries</th>
                                    <th width="140">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plants as $index => $plant)
                                    <tr>
                                        <td>{{ $plants->firstItem() + $index }}</td>
                                        <td>{{ $plant->name }}</td>
                                        <td>{{ $plant->code ?? '-' }}</td>
                                        <td>{{ $plant->species_count }}</td>
                                        <td>{{ $plant->entries_count }}</td>
                                        <td>
                                            <a href="{{ route('plants.edit', $plant->id) }}"
                                               class="btn btn-sm btn-primary">
                                                Edit
                                            </a>

                                            <form action="{{ route('plants.destroy', $plant->id) }}"
                                                  method="POST"
                                                  style="display:inline-block"
                                                  onsubmit="return confirm('Delete this plant?')">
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
                                        <td colspan="6" class="text-center text-muted">
                                            No plants found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $plants->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
