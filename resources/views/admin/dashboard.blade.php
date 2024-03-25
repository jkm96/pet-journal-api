@extends('base.index')

@section('content')

    <div class="auth-box col-md-3 container">
        <div class="text-center">
            <p> Logged in successfully</p>
            <a href="{{ url('pulse') }}">
                <button class="btn btn-primary btn-block form-control text-uppercase m-2">
                    Pulse Dashboard
                </button>
            </a>

            <form action="{{ route('admin.pulse-logout') }}" method="post">
                @csrf
                <!-- /.col -->
                <div class="col-md-12 m-2">
                    <button type="submit" class="btn btn-primary btn-block form-control text-uppercase">Logout</button>
                </div>
                <!-- /.col -->
            </form>
        </div>
    </div>
@endsection
