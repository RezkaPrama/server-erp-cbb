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
    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    @if(session('info'))
    <div class="alert alert-info">
        {{ session('info') }}
    </div>
    @endif
    
    <form action="{{ route('login') }}" method="POST" id="loginForm">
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
            <button type="submit" id="loginBtn" class="btn btn-lg btn-primary w-100 mb-5">
                <span class="btn-text">Login</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
        </div>
        <!--end::Actions-->
    </form>
</div>
<!--end::Wrapper-->

<script>
    // Toggle password visibility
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

    // Handle CSRF token refresh and form submission
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        const form = this;
        const submitBtn = document.getElementById('loginBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const spinner = submitBtn.querySelector('.spinner-border');
        
        // Show loading state
        submitBtn.disabled = true;
        btnText.textContent = 'Memproses...';
        spinner.classList.remove('d-none');
        
        // Refresh CSRF token first
        fetch('/refresh-csrf', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Update CSRF token
            const csrfInput = form.querySelector('input[name="_token"]');
            if (csrfInput && data.token) {
                csrfInput.value = data.token;
            }
            
            // Submit form after token refresh
            form.submit();
        })
        .catch(error => {
            console.log('CSRF refresh failed:', error);
            
            // Reset button state
            submitBtn.disabled = false;
            btnText.textContent = 'Login';
            spinner.classList.add('d-none');
            
            // Try to submit anyway (fallback)
            form.submit();
        });
    });

    // Handle page load - check if we came from 419 error
    document.addEventListener('DOMContentLoaded', function() {
        // Check if there's a session expired message
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('expired') === '1') {
            // Show alert or notification
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning alert-dismissible fade show';
            alertDiv.innerHTML = `
                <strong>Sesi Berakhir!</strong> Silakan login kembali untuk melanjutkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const wrapper = document.querySelector('.w-lg-500px');
            wrapper.insertBefore(alertDiv, wrapper.firstChild);
            
            // Remove the expired parameter from URL
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
        }
    });

    // Global error handler for 419 responses
    window.addEventListener('unhandledrejection', function(event) {
        if (event.reason && event.reason.status === 419) {
            alert('Sesi Anda telah berakhir. Halaman akan dimuat ulang.');
            window.location.reload();
        }
    });
</script>
@endsection