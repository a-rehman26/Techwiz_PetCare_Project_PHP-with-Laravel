@extends('Layouts.app')

@section('title', 'Adopter Page')

<style>
    #pet-form {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    #pet-form .form-box input,
    #pet-form .form-box select {
        width: 100%;
        padding: 14px 18px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    #pet-form .form-box input:focus,
    #pet-form .form-box select:focus {
        border-color: #ff7f50;
        /* match theme color */
        box-shadow: 0 0 8px rgba(255, 127, 80, 0.3);
        outline: none;
    }

    #pet-form .submit-btn2 {
        background: #ff7f50;
        /* primary button color */
        border: none;
        padding: 14px 32px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        transition: 0.3s;
    }

    #pet-form .submit-btn2:hover {
        background: #e6693d;
        /* darker hover */
        transform: translateY(-2px);
    }

    /* Dropdown styling */
    #pet-form .select-itms select {
        appearance: none;
        background: #f9f9f9;
        cursor: pointer;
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
    <main>
        <div class="slider-area2 slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center pt-50">
                            <h2>Adopter Information</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container my-5">
            @if ($errors->any())
                <div class="alert alert-danger" id="error">
                    @foreach ($errors->all() as $error)
                        <ul>
                            <li>{{ $error }}</li>
                        </ul>
                    @endforeach
                </div>
            @endif
            <form id="pet-form" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="form-box user-icon mb-30">
                            <input type="text" name="adopter_name" placeholder="Adopter Name" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="form-box user-icon mb-30">
                            <input type="email" name="adopter_email" placeholder="Adopter Email" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="form-box user-icon mb-30">
                            <input type="text" name="adopter_phone" placeholder="Adopter Phone" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="form-box user-icon mb-30">
                            <input type="text" name="message" placeholder="Message" required>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="submit-info text-center">
                            <button class="btn submit-btn2" type="submit">Submit Interest</button>
                        </div>
                    </div>
                </div>

                <div class="shape-dog text-center">
                    <img src="assets/img/gallery/shape1.png" alt="">
                </div>
            </form>
        </div>
    </main>

    <script>
        setTimeout(function () {
            $("#msg").fadeOut("slow")
        }, 3000)
        setTimeout(function () {
            $("#error").fadeOut("slow")
        }, 60000)
    </script>

@endsection