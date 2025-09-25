@extends('layouts.master-without_nav')

@section('title')Log In CBB ERP @endsection

@section('content')

<!--begin::Wrapper-->
<div class="w-lg-500px p-10 p-lg-15 mx-auto">
    @if (session('status'))
    <!--begin::Alert-->
    <div class="alert alert-primary">
        <span class="svg-icon svg-icon-2hx svg-icon-primary me-3">...</span>
        <div class="d-flex flex-column">
            <span>{{ session('status') }}.</span>
        </div>
    </div>
    <!--end::Alert-->
    @endif

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif


    <form action="{{ route('login') }}" method="POST">
        @csrf
        <!--begin::Heading-->
        <div class="text-center mb-10">
            <div class="text-center mb-10">
                <a href="{{ url('/') }}" class="mb-12">
                    <img alt="Logo" src="{{ asset('assets/media/logos/logo.png') }}" class="h-40px" />
                </a></br>
            </div>
        </div>
        <div class="fv-row mb-10">
            <label class="form-label fs-6 fw-bolder text-dark">Username</label>
            <input class="form-control form-control-lg form-control-solid @error('username') is-invalid @enderror" type="text" name="username" autocomplete="off" value="{{ old('username') }}" />
            @error('username')
            <div id="validationServerUsernameFeedback" class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
        <div class="fv-row mb-10">
            <label class="form-label fs-6 fw-bolder text-dark">Password</label>
            <div class="input-group">
                <input class="form-control form-control-lg form-control-solid" type="password" id="password" name="password" autocomplete="off" value="{{ old('password') }}" />
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password">
                    <i class="fa fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="fv-row mb-10">
            <a href="/forgot-password" class="link-primary fs-6 fw-bolder">Lupa Password ?</a>
        </div>

        <div class="text-center">
            <!--begin::Submit button-->
            <button type="submit" class="btn btn-lg btn-primary w-100 mb-5">Login</button>

        </div>
        <!--end::Actions-->
    </form>
</div>
<!--end::Wrapper-->

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetInput = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                targetInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>



@endsection
