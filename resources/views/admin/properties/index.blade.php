@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>4 Column
                    <small class="text-muted">Welcome to Compass</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('properties.create') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-plus"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Compass</a></li>
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Property</a></li>
                    <li class="breadcrumb-item active">List</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Search/Card -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>Search</h2>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('properties.index') }}">
                            <div class="row clearfix">
                                <!-- Status / Purpose -->
                                <div class="col-sm-3">
                                    <select name="purpose" class="form-control show-tick">
                                        <option value="">Any Status</option>
                                        <option value="sale" {{ request('purpose')=='sale'?'selected':'' }}>For Sale</option>
                                        <option value="rent" {{ request('purpose')=='rent'?'selected':'' }}>For Rent</option>
                                    </select>
                                </div>

                                <!-- Type placeholder (not used yet) -->
                                <div class="col-sm-3">
                                    <select class="form-control show-tick">
                                        <option>Any Type</option>
                                        <option>Apartments</option>
                                        <option>Houses</option>
                                        <option>Commercial</option>
                                        <option>Garages</option>
                                        <option>Lots</option>
                                    </select>
                                </div>

                                <!-- State/State placeholders -->
                                <div class="col-sm-3">
                                    <select class="form-control show-tick">
                                        <option>-- All States --</option>
                                        <option>Alaska</option>
                                        <option>California</option>
                                        <option>Colorado</option>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <select class="form-control show-tick">
                                        <option>-- All States --</option>
                                        <option>Alaska</option>
                                        <option>California</option>
                                        <option>Colorado</option>
                                    </select>
                                </div>

                                <!-- City placeholder -->
                                <div class="col-sm-2">
                                    <select class="form-control show-tick">
                                        <option>-- All Cities --</option>
                                        <option>New York</option>
                                        <option>Los Angeles</option>
                                        <option>Chicago</option>
                                        <option>Houston</option>
                                        <option>Phoenix</option>
                                        <option>San Antonio</option>
                                        <option>Queens</option>
                                    </select>
                                </div>

                                <!-- Beds -->
                                <div class="col-sm-2">
                                    <select name="beds" class="form-control show-tick">
                                        <option value="">-- Beds --</option>
                                        @for($i=1;$i<=6;$i++)
                                            <option value="{{ $i }}" {{ request('beds')==$i?'selected':'' }}>{{ $i }}+</option>
                                        @endfor
                                    </select>
                                </div>


                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-round btn-primary waves-effect">Search</button>
                                    <a href="{{ route('properties.index') }}" class="btn btn-round btn-default waves-effect">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Column Grid -->
        <div class="row clearfix">
            @forelse($properties as $p)
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card property_list">
                        <div class="property_image">
                            <img class="img-thumbnail img-fluid"
                                 src="{{ $p->cover_url ?? asset('assets/images/image-gallery/1.jpg') }}"
                                 alt="cover">
                            @if($p->purpose === 'sale')
                                <span class="badge badge-danger">For Sale</span>
                            @else
                                <span class="badge badge-warning">For Rent</span>
                            @endif
                        </div>
                        <div class="body">
                            <div class="property-content">
                                <div class="detail">
                                    <h5 class="text-success m-t-0 m-b-0">
                                        {{ $p->price ? '$'.number_format($p->price, 0) : '—' }}
                                    </h5>
                                    <h4 class="m-t-0">
                                        <a href="{{ route('properties.show', $p) }}" class="col-blue-grey">
                                            {{ Str::limit($p->name, 40) }}
                                        </a>
                                    </h4>
                                    <p class="text-muted">
                                        <i class="zmdi zmdi-pin m-r-5"></i>
                                        {{ Str::limit($p->address ?? $p->location, 60) }}
                                    </p>
                                    <p class="text-muted m-b-0">
                                        {{ Str::limit($p->description, 120) }}
                                    </p>
                                </div>
                                <div class="property-action m-t-15">
                                    <a href="#" title="Square Feet"><i class="zmdi zmdi-view-dashboard"></i><span>{{ $p->square_ft ?? 0 }}</span></a>
                                    <a href="#" title="Bedroom"><i class="zmdi zmdi-hotel"></i><span>{{ $p->bedrooms ?? 0 }}</span></a>
                                    <a href="#" title="Parking space"><i class="zmdi zmdi-car-taxi"></i><span>{{ $p->car_parking ?? 0 }}</span></a>
                                    <a href="#" title="Year Built"><i class="zmdi zmdi-home"></i><span>{{ $p->year_built ?? '—' }}</span></a>
                                </div>

                                <div class="d-flex justify-content-between m-t-15">
                                    <a class="btn btn-sm btn-primary" href="{{ route('properties.edit', $p) }}">
                                        <i class="zmdi zmdi-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('properties.destroy', $p) }}" method="POST" onsubmit="return confirm('Delete this property?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="zmdi zmdi-delete"></i> Delete
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No properties found.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $properties->links() }}
        </div>
    </div>
</section>
@endsection
