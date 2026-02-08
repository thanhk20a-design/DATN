@extends('layouts.app')

@section('title', '403 - Forbidden')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card text-center">
                    <div class="card-body py-5">
                        <h1 class="display-1 text-danger">403</h1>
                        <h2>Forbidden</h2>
                        <p class="lead">Bạn không có quyền truy cập trang này.</p>
                        <p>Oooops! Có vẻ bạn đã đi lạc đường rồi.</p>

                        <div class="mt-5">
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">Quay về Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection