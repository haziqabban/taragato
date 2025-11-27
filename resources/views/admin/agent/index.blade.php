@extends('layouts.app')

@section('content')
<section class="">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>All Agents
                    <small class="text-muted">Welcome to Compass</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">                
                <a href="{{ route('agents.create') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-plus"></i>
                </a>
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}"><i class="zmdi zmdi-home"></i> Compass</a>
                    </li>
                    <li class="breadcrumb-item active">All Agents</li>
                </ul>                
            </div>
        </div>
    </div>

    <div class="container-fluid">        
        <div class="row clearfix">
            @forelse ($agents as $agent)
                <div class="col-lg-4 col-md-6">
                    <div class="card agent">
                        <div class="agent-avatar">
                            <a href="#">
                                <img src="{{ $agent->avatar ? asset('storage/' . $agent->avatar) : asset('assets/images/lg/avatar1.jpg') }}" 
                                     class="img-fluid" alt="{{ $agent->first_name }}">
                            </a>
                        </div>
                        <div class="agent-content">
                            <div class="agent-name">
                                <h4><a href="#">{{ $agent->first_name }} {{ $agent->last_name }}</a></h4>
                                <span>{{ $agent->city ?? 'Not specified' }}</span>
                                <ul class="list-unstyled team-info m-b-0">
                                    <li class="m-r-15"><small>Team</small></li>
                                    <li><img src="{{ asset('assets/images/xs/avatar8.jpg') }}" alt="Avatar"></li>
                                    <li><img src="{{ asset('assets/images/xs/avatar9.jpg') }}" alt="Avatar"></li>
                                </ul>
                            </div>

                            <ul class="agent-contact-details">
                                <li><i class="zmdi zmdi-phone"></i><span>{{ $agent->phone_number ?? 'N/A' }}</span></li>
                                <li><i class="zmdi zmdi-email"></i>{{ $agent->email }}</li>
                            </ul>

                            <ul class="social-icons">
                                @if($agent->facebook)
                                    <li><a class="facebook" href="{{ $agent->facebook }}"><i class="zmdi zmdi-facebook"></i></a></li>
                                @endif
                                @if($agent->twitter)
                                    <li><a class="twitter" href="{{ $agent->twitter }}"><i class="zmdi zmdi-twitter"></i></a></li>
                                @endif
                                @if($agent->google)
                                    <li><a class="gplus" href="{{ $agent->google }}"><i class="zmdi zmdi-google-plus"></i></a></li>
                                @endif
                                @if($agent->linkedin)
                                    <li><a class="linkedin" href="{{ $agent->linkedin }}"><i class="zmdi zmdi-linkedin"></i></a></li>
                                @endif
                            </ul>

                            <div class="text-right m-t-10">
                                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-sm btn-primary"><i class="zmdi zmdi-edit"></i></a>
                                <form action="{{ route('agents.destroy', $agent->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="zmdi zmdi-delete"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-info">No agents found.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
