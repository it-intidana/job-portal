@extends('layout.main.main')
@section('content')
<div class="container-md">
    <div class="d-flex justify-content-center">
        <div class="col-12 align-self-center">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-5 mx-auto">
                        <div class="card">
                            <div class="card-body p-0 auth-header-box">
                                <div class="text-center p-3">
                                    <h4 class="mt-3 mb-1 fw-semibold text-dark font-18">Oops! Sorry page does not found
                                    </h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="ex-page-content text-center">
                                    <img src="{{asset('images/404.png')}}" alt="0" class="img-fluid">
                                    <h1 class="mt-5 mb-4">404!</h1>
                                    <h5 class="font-16 text-muted mb-5">Something went wrong</h5>
                                </div>
                                <a class="btn btn-primary w-100" href="{{route('index')}}">Back to Home <i
                                        class="fas fa-redo ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection