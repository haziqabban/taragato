@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Add Property
                    <small class="text-muted">Welcome to Compass</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('properties.index') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-format-list-bulleted"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Compass</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('properties.index') }}">Property</a></li>
                    <li class="breadcrumb-item active">Add Property</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">Please fix the errors below.</div>
        @endif

        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Basic Info --}}
            <div class="card">
                <div class="header">
                    <h2><strong>Basic</strong> Information <small>Enter core details</small></h2>
                </div>
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input name="name" type="text" class="form-control" placeholder="Property Name" value="{{ old('name') }}" required>
                                @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input name="location" type="text" class="form-control" placeholder="Property Location" value="{{ old('location') }}">
                                @error('location')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <textarea name="description" rows="4" class="form-control no-resize" placeholder="Property Description">{{ old('description') }}</textarea>
                                @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Property For + Price + Address + Specs --}}
            <div class="card">
                <div class="header">
                    <h2><strong>Property</strong> For <small>Rent or Sale</small></h2>
                </div>
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-sm-6">
                            <div class="radio inlineblock m-r-25">
                                <input type="radio" name="purpose" id="purpose_rent" value="rent" {{ old('purpose','rent')=='rent'?'checked':'' }}>
                                <label for="purpose_rent">For Rent</label>
                            </div>
                            <div class="radio inlineblock">
                                <input type="radio" name="purpose" id="purpose_sale" value="sale" {{ old('purpose')=='sale'?'checked':'' }}>
                                <label for="purpose_sale">For Sale</label>
                            </div>
                            @error('purpose')<small class="text-danger d-block">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input name="price" type="number" step="0.01" class="form-control" placeholder="Price / Rent" value="{{ old('price') }}">
                                @error('price')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <textarea name="address" rows="2" class="form-control no-resize" placeholder="Property Address">{{ old('address') }}</textarea>
                                @error('address')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row clearfix">
                        <div class="col-lg-3 col-sm-6">
                            <div class="form-group">
                                <input name="bedrooms" type="number" class="form-control" placeholder="Bedrooms" value="{{ old('bedrooms') }}">
                                @error('bedrooms')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="form-group">
                                <input name="square_ft" type="number" class="form-control" placeholder="Square ft" value="{{ old('square_ft') }}">
                                @error('square_ft')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="form-group">
                                <input name="car_parking" type="number" class="form-control" placeholder="Car Parking" value="{{ old('car_parking') }}">
                                @error('car_parking')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="form-group">
                                <input name="year_built" type="number" class="form-control" placeholder="Year Built" value="{{ old('year_built') }}">
                                @error('year_built')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dimensions --}}
            <div class="card">
                <div class="header">
                    <h2><strong>Dimensions</strong> <small>Optional room sizes</small></h2>
                </div>
                <div class="body">
                    <div class="row">
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_dining"  type="text" class="form-control m-b-15" placeholder="Dining Room"  value="{{ old('dim_dining')  }}"></div>
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_kitchen" type="text" class="form-control m-b-15" placeholder="Kitchen"      value="{{ old('dim_kitchen') }}"></div>
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_living"  type="text" class="form-control m-b-15" placeholder="Living Room"  value="{{ old('dim_living')  }}"></div>
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_master"  type="text" class="form-control m-b-15" placeholder="Master Bedroom" value="{{ old('dim_master')  }}"></div>
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_bed2"    type="text" class="form-control m-b-15" placeholder="Bedroom 2"      value="{{ old('dim_bed2')    }}"></div>
                        <div class="col-lg-2 col-md-4 col-sm-6"><input name="dim_other"   type="text" class="form-control m-b-15" placeholder="Other Room"     value="{{ old('dim_other')   }}"></div>
                    </div>
                </div>
            </div>

            {{-- Amenities + Media --}}
            <div class="card">
                <div class="header">
                    <h2><strong>General</strong> Amenities <small>Pick all that apply</small></h2>
                </div>
                <div class="body">
                    <div class="row">
                        @php
                            $amenityOptions = [
                                'pool' => 'Swimming pool', 'terrace' => 'Terrace', 'ac' => 'Air conditioning',
                                'internet' => 'Internet', 'balcony' => 'Balcony', 'cable_tv' => 'Cable TV',
                                'computer' => 'Computer', 'dishwasher' => 'Dishwasher', 'near_green' => 'Near Green Zone',
                                'near_church' => 'Near Church', 'near_estate' => 'Near Estate', 'coffee_pot' => 'Coffee pot',
                            ];
                        @endphp
                        <div class="col-sm-12">
                            @foreach($amenityOptions as $key => $label)
                                <div class="checkbox inlineblock m-r-20">
                                    <input id="am_{{ $key }}" type="checkbox" name="amenities[]" value="{{ $key }}"
                                           {{ in_array($key, old('amenities', [])) ? 'checked' : '' }}>
                                    <label for="am_{{ $key }}">{{ $label }}</label>
                                </div>
                            @endforeach
                            @error('amenities')<small class="text-danger d-block">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="row clearfix m-t-15">
                        <div class="col-md-6">
                            <label class="d-block">Cover Image</label>
                            <input type="file" class="form-control" name="cover_image" accept="image/*">
                            @error('cover_image')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="d-block">Gallery (multiple)</label>
                            <input type="file" class="form-control" name="gallery[]" accept="image/*" multiple>
                            @error('gallery')<small class="text-danger d-block">{{ $message }}</small>@enderror
                            @error('gallery.*')<small class="text-danger d-block">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-12">
                            <div class="form-check m-t-15">
                                <input type="checkbox" name="active" id="active" class="form-check-input" value="1" {{ old('active',1) ? 'checked' : '' }}>
                                <label for="active" class="form-check-label">Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-right m-t-20">
                        <button type="submit" class="btn btn-primary btn-round">Submit</button>
                        <a href="{{ route('properties.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                    </div>
                </div>
            </div>

        </form>
    </div>
</section>
@endsection
