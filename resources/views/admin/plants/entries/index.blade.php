@extends('layouts.app') 

@section('content')
<section class="">
    <div class="">

        {{-- Page Header --}}
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Plant Entries
                        <small class="text-muted">Manage Plants & Species</small>
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <a href="{{ route('plant-entries.create') }}"
                       class="btn btn-primary btn-icon btn-round float-right m-l-10">
                        <i class="zmdi zmdi-plus"></i>
                    </a>
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                        <li class="breadcrumb-item active">Plant Entries</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Top Stats --}}
        <div class="row clearfix">
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card">
                    <div class="body">
                        <h3 class="number">{{ $stats['total_plants'] }}</h3>
                        <p class="text-muted">Total Plants</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card">
                    <div class="body">
                        <h3 class="number">{{ $stats['total_species'] }}</h3>
                        <p class="text-muted">Total Species</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card">
                    <div class="body">
                        <h3 class="number">{{ $stats['total_entries'] }}</h3>
                        <p class="text-muted">Total Entries</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Plant-wise Summary --}}
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Plant Summary</h2>
                    </div>
                    <div class="body table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Plant</th>
                                    <th>Total Species</th>
                                    <th>Total Entries</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($plantsSummary as $index => $plant)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $plant->name }}</td>
                                        <td>{{ $plant->species_count }}</td>
                                        <td>{{ $plant->entries_count }}</td>
                                    </tr>
                                @endforeach
                                @if($plantsSummary->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No data yet.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters + Listing --}}
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Plant Entries List</h2>
                    </div>
                    <div class="body">

                        {{-- Filters --}}
                        <form method="GET" class="row mb-3">
                            <div class="col-md-3">
                                <label>Plant</label>
                                <select name="plant_id" id="filter_plant" class="form-control">
                                    <option value="">-- All Plants --</option>
                                    @foreach($plants as $plant)
                                        <option value="{{ $plant->id }}"
                                            {{ request('plant_id') == $plant->id ? 'selected' : '' }}>
                                            {{ $plant->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Species</label>
                                <select name="species_id" id="filter_species" class="form-control">
                                    <option value="">-- All Species --</option>
                                    @foreach($species as $sp)
                                        <option value="{{ $sp->id }}"
                                            {{ request('species_id') == $sp->id ? 'selected' : '' }}>
                                            {{ $sp->name }} ({{ $sp->plant->name }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Entry Code</label>
                                <input type="text" name="entry_code" value="{{ request('entry_code') }}"
                                       class="form-control" placeholder="e.g. ROS-0001">
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary m-r-10" type="submit">Filter</button>
                                <a href="{{ route('plant-entries.index') }}" class="btn btn-default">Reset</a>
                            </div>
                        </form>

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Entry Code</th>
                                        <th>Plant</th>
                                        <th>Species</th>
                                        <th>Remaing Count</th>
                                        <th>Location</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($entries as $i => $entry)
                                        <tr>
                                            <td>{{ $entries->firstItem() + $i }}</td>
                                            <td><strong>{{ $entry->entry_code }}</strong></td>
                                            <td>{{ $entry->plant->name ?? '-' }}</td>
                                            <td>{{ $entry->species->name ?? '-' }}</td>
                                            <td>{{ $entry->remaining_count ?? '-' }}</td>
                                            <td>{{ $entry->location ?? '-' }}</td>
                                            <td>{{ $entry->created_at->format('d-M-Y H:i') }}</td>
                                        </tr>
                                    @endforeach

                                    @if($entries->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No entries found.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        {{ $entries->appends(request()->query())->links() }}

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
