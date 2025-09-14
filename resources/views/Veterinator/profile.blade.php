@extends('Veterinator.layouts.app')

@section('title', 'Profile Page')

<style>
    .signup-area {
        background: #eef7f9;
        padding: 80px 0;
    }


    .form-wrapper {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.08);
    }

    .form-tittle h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #333;
    }

    .form-tittle p {
        font-size: 15px;
        color: #777;
    }

    .form-box input {
        width: 100%;
        padding: 15px 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.3s;
    }

    .form-box input:focus {
        border-color: #ff5e14;
        /* theme orange */
        box-shadow: 0 0 8px rgba(255, 94, 20, 0.3);
        outline: none;
    }

    .submit-btn2 {
        background: #ff5e14;
        color: #fff;
        padding: 14px 20px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        transition: 0.3s;
    }

    .submit-btn2:hover {
        background: #e14b0f;
    }

    .text-center p {
        margin-top: 15px;
        color: #666;
    }

    .text-center a {
        color: #ff5e14;
        font-weight: 600;
        text-decoration: none;
    }

    .text-center a:hover {
        text-decoration: underline;
    }
</style>

@section('main')

    @if(session("success"))
        <div id="msg" class="alert alert-success position-absolute" style="top: 100px; right: 2px">
            {{ session("success") }}
        </div>
    @endif

    @if(session("reject"))
        <div id="msg" class="alert alert-danger position-absolute" style="top: 100px; right: 2px">
            {{ session("reject") }}
        </div>
    @endif

    <div class="signup-area section-padding30">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-6 col-md-8">
                    <div class="form-wrapper">
                        <!-- Section Title -->
                        <div class="form-tittle text-center mb-40">
                            <h2>Update Account Profile</h2>
                            <div class="container">
                                @if ($errors->any())
                                    <div class="alert alert-danger" id="error">
                                        @foreach ($errors->all() as $error)
                                            <ul>
                                                <li>{{ $error }}</li>
                                            </ul>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <form action="{{ url('/veterinator/editprofile',$vet?->id ?? '') }}" method="POST">
                            @csrf
                            <div class="form-box user-icon mb-30">
                                <input type="text" name="name" value="{{ $vet?->name ?? '' }}" required>
                            </div>
                            <div class="form-box email-icon mb-30">
                                <input type="email" name="email" value="{{ $vet?->email ?? '' }}" required>
                            </div>
                            <div class="form-box password-icon mb-30">
                                <input type="text" name="specialization" value="{{ $vetdata?->specialization ?? '' }}" required>
                            </div>
                            <div class="form-box password-icon mb-30">
                                <input type="text" name="experience" value="{{ $vetdata?->experience ?? '' }}" required>
                            </div>
                            <div class="form-box password-icon mb-30">
                                <input type="text" name="available_slots" value="{{ $vetdata?->available_slots ?? '' }}" required>
                            </div>
                            <div class="form-box address-icon mb-30">
                                <input type="text" name="contact" value="{{ $vet?->contact ?? '' }}" required>
                            </div>
                            <div class="form-box address-icon mb-30">
                                <input type="text" name="address" value="{{ $vet?->address ?? '' }}" required>
                            </div>
                            <div class="submit-info text-center">
                                <button class="btn submit-btn2 w-100" type="submit">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Signup Form Section End -->

@endsection