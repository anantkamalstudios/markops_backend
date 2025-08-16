@extends('layouts.app')
<style>
    .custom-hover {
        transition: background-color 0.3s, color 0.3s, transform 0.3s;
    }

    .custom-hover:hover {
        background-color: #2a2f5b;

        color: #fff;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
</style>

@section('content')
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Cms Menu</h4>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <a href="{{ route('cms.hero.view') }}" class="btn btn-black custom-hover w-100">Hero</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.clients.view') }}" class="btn btn-black custom-hover w-100">Clients</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.about.view') }}" class="btn btn-black custom-hover w-100">About Us</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.howitwork.view') }}" class="btn btn-black custom-hover w-100">How It
                                Work</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.performance.view') }}"
                                class="btn btn-black custom-hover w-100">Performance Marketing</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.whyuseourapp.view') }}" class="btn btn-black custom-hover w-100">Why Use
                                Our App</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.track.view') }}" class="btn btn-black custom-hover w-100">Track</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.faq.view') }}" class="btn btn-black custom-hover w-100">FAQ</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.testimonial.view') }}"
                                class="btn btn-black custom-hover w-100">Testimonial</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.plan.view') }}" class="btn btn-black custom-hover w-100">Our Pricing</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.blog.view') }}" class="btn btn-black custom-hover w-100">Our Blog</a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cms.competitor.view') }}" class="btn btn-black custom-hover w-100">Competitor</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
