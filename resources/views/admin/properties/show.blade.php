@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Property Detail
                    <small class="text-muted">Welcome to Compass</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('properties.index') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-format-list-bulleted"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Compass</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('properties.index') }}">Property</a></li>
                    <li class="breadcrumb-item active">Property Detail</li>
                </ul>
            </div>
        </div>
    </div>

    @php
        // ----- Gallery slides -----
        // Prefer $images passed from controller as an array of URLs.
        $fallbacks = [
            asset('assets/images/image-gallery/5.jpg'),
            asset('assets/images/image-gallery/6.jpg'),
            asset('assets/images/image-gallery/12.jpg'),
        ];
        $slides = $images ?? array_filter([$property->cover_url]);
        if (empty($slides)) $slides = $fallbacks;

        // ----- Amenities (array or comma string) -> 3 columns -----
        $amen = $property->amenities ?? [];
        if (is_string($amen)) {
            $amen = array_filter(array_map('trim', explode(',', $amen)));
        }
        $amen = array_values($amen);
        $chunked = collect($amen)->chunk(ceil(max(count($amen),1)/3))->values();

        // Quick helpers
        $priceText = $property->price ? '$'.number_format($property->price, 0) : '—';
        $purpose   = $property->purpose === 'sale' ? 'For Sale' : 'For Rent';
        $purposeBadgeClass = $property->purpose === 'sale' ? 'badge-danger' : 'badge-warning';
        $address = $property->address ?: $property->location;
        $listedDays = optional($property->created_at)->diffInDays(now());
    @endphp

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Left column -->
            <div class="col-lg-8 col-md-12">
                <!-- Gallery -->
                <div class="card">
                    <div class="body">
                        <div id="propGallery" class="carousel slide" data-ride="carousel">
                            <ul class="carousel-indicators">
                                @foreach($slides as $i => $src)
                                    <li data-target="#propGallery" data-slide-to="{{ $i }}" class="{{ $i===0 ? 'active' : '' }}"></li>
                                @endforeach
                            </ul>

                            <div class="carousel-inner">
                                @foreach($slides as $i => $src)
                                    <div class="carousel-item {{ $i===0 ? 'active' : '' }}">
                                        <img src="{{ $src }}" class="img-fluid" alt="slide-{{ $i }}">
                                        @if($property->name)
                                            <div class="carousel-caption">
                                                <h3>{{ $property->name }}</h3>
                                                @if($address)<p>{{ $address }}</p>@endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <a class="carousel-control-prev" href="#propGallery" data-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </a>
                            <a class="carousel-control-next" href="#propGallery" data-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Title + meta -->
                <div class="card property_list">
                    <div class="body">
                        <div class="property-content">
                            <div class="detail">
                                <h5 class="text-success m-t-0 m-b-0">{{ $priceText }}</h5>
                                <h4 class="m-t-0">
                                    <a href="#" class="col-blue-grey">{{ $property->name ?? 'Property' }}</a>
                                </h4>
                                @if($address)
                                    <p class="text-muted">
                                        <i class="zmdi zmdi-pin m-r-5"></i>{{ $address }}
                                    </p>
                                @endif
                                @if($property->description)
                                    <p class="text-muted m-b-0">{{ $property->description }}</p>
                                @endif
                            </div>

                            <div class="property-action m-t-15">
                                <a href="#" title="Square Feet"><i class="zmdi zmdi-view-dashboard"></i><span>{{ $property->square_ft ?? 0 }}</span></a>
                                <a href="#" title="Bedrooms"><i class="zmdi zmdi-hotel"></i><span>{{ $property->bedrooms ?? 0 }}</span></a>
                                <a href="#" title="Parking"><i class="zmdi zmdi-car-taxi"></i><span>{{ $property->car_parking ?? 0 }}</span></a>
                                <a href="#" title="Year Built"><i class="zmdi zmdi-home"></i><span>{{ $property->year_built ?? '—' }}</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Amenities -->
                <div class="card">
                    <div class="header">
                        <h2><strong>General</strong> Amenities <small>Description Text Here...</small></h2>
                        <ul class="header-dropdown">
                            <li class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <i class="zmdi zmdi-more"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right slideUp">
                                    <li><a href="javascript:void(0);">Edit</a></li>
                                    <li><a href="javascript:void(0);">Delete</a></li>
                                    <li><a href="javascript:void(0);">Something else</a></li>
                                </ul>
                            </li>
                            <li class="remove">
                                <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <div class="row clearfix">
                            @forelse($chunked as $col)
                                <div class="col-sm-4">
                                    <ul class="list-unstyled proprerty-features">
                                        @foreach($col as $item)
                                            <li><i class="zmdi zmdi-check-circle text-success m-r-5"></i>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @empty
                                <div class="col-sm-12">
                                    <p class="text-muted">No amenities listed.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="card">
                    <div class="header">
                        <h2><strong>Location</strong> <small>Description text here...</small></h2>
                    </div>
                    <div class="body">
                        @if(!empty($property->map_embed))
                            {!! $property->map_embed !!}
                        @elseif(!empty($property->lat) && !empty($property->lng))
                            <iframe
                                width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                                src="https://maps.google.com/maps?q={{ $property->lat }},{{ $property->lng }}&z=14&output=embed">
                            </iframe>
                        @else
                            {{-- Yandex placeholder (original snippet) --}}
                            <script type="text/javascript" charset="utf-8" async
                                    src="https://api-maps.yandex.ru/services/constructor/1.0/js/?sid=svdezAlqZP2WIeKGiLW4EUnoJvnxVP7i&width=100%&height=400&lang=tr_TR&sourceType=constructor&scroll=true">
                            </script>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right column -->
            <div class="col-lg-4 col-md-12">
                <!-- Agent / Owner card (placeholder fields if you have relation) -->
                <div class="card member-card">
                    <div class="header l-parpl">
                        <h4 class="m-t-10">{{ $property->agent->name ?? 'Agent' }}</h4>
                    </div>
                    <div class="member-img">
                        <a href="#">
                            <img src="{{ $property->agent->avatar_url ?? asset('assets/images/lg/avatar2.jpg') }}"
                                 class="rounded-circle" alt="profile-image">
                        </a>
                    </div>
                    <div class="body">
                        <div class="col-12">
                            <ul class="social-links list-unstyled">
                                <li><a title="facebook" href="#"><i class="zmdi zmdi-facebook"></i></a></li>
                                <li><a title="twitter" href="#"><i class="zmdi zmdi-twitter"></i></a></li>
                                <li><a title="instagram" href="#"><i class="zmdi zmdi-instagram"></i></a></li>
                            </ul>
                            <p class="text-muted">{{ $property->agent->bio ?? ($address ?? '') }}</p>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-4">
                                <h5>{{ $property->agent->files_count ?? 0 }}</h5>
                                <small>Files</small>
                            </div>
                            <div class="col-4">
                                <h5>{{ $property->agent->storage_used ?? '—' }}</h5>
                                <small>Used</small>
                            </div>
                            <div class="col-4">
                                <h5>{{ $property->agent->spent ?? '—' }}</h5>
                                <small>Spent</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inquiry -->
                <div class="card">
                    <div class="header">
                        <h2><strong>Request</strong> Inquiry</h2>
                        <ul class="header-dropdown">
                            <li class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <i class="zmdi zmdi-more"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right slideUp float-right">
                                    <li><a href="javascript:void(0);">Edit</a></li>
                                    <li><a href="javascript:void(0);">Delete</a></li>
                                    <li><a href="javascript:void(0);">Report</a></li>
                                </ul>
                            </li>
                            <li class="remove">
                                <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Name">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Mobile No.">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Email">
                            </div>
                            <div class="form-group">
                                <textarea rows="4" class="form-control no-resize" placeholder="Please type what you want..."></textarea>
                            </div>
                            <button type="button" class="btn btn-primary btn-round">Submit</button>
                            <a href="{{ route('properties.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                        </form>
                    </div>
                </div>

                <!-- Facts table -->
                <div class="card">
                    <div class="header">
                        <h2><strong>Location</strong></h2>
                        <ul class="header-dropdown">
                            <li class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <i class="zmdi zmdi-more"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right slideUp float-right">
                                    <li><a href="{{ route('properties.edit', $property) }}">Edit</a></li>
                                    <li>
                                        <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Delete this property?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit">Delete</button>
                                        </form>
                                    </li>
                                    <li><a href="javascript:void(0);">Report</a></li>
                                </ul>
                            </li>
                            <li class="remove">
                                <a role="button" class="boxs-close"><i class="zmdi zmdi-close"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered m-b-0">
                                <tbody>
                                    <tr>
                                        <th scope="row">Price:</th>
                                        <td>{{ $priceText }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Contract type:</th>
                                        <td><span class="badge {{ $purposeBadgeClass }}">{{ $purpose }}</span></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Bathrooms:</th>
                                        <td>{{ $property->bathrooms ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Square ft:</th>
                                        <td>{{ $property->square_ft ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Garage Spaces:</th>
                                        <td>{{ $property->car_parking ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Land Size:</th>
                                        <td>{{ $property->land_size ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Floors:</th>
                                        <td>{{ $property->floors ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Listed for:</th>
                                        <td>{{ isset($listedDays) ? $listedDays.' days' : '—' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Available:</th>
                                        <td>{{ $property->available_from ? \Illuminate\Support\Carbon::parse($property->available_from)->toFormattedDateString() : 'Immediately' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Pets:</th>
                                        <td>{{ ($property->pets_allowed ?? false) ? 'Pets Allowed' : 'No Pets' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Bedrooms:</th>
                                        <td>{{ $property->bedrooms ?? '—' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /facts -->
            </div><!-- /right col -->
        </div>
    </div>
</section>
@endsection
