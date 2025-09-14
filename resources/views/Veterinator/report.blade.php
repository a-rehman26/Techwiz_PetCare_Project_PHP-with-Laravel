@extends('veterinator.layouts.app')
<style>
    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 25px;
        max-width: 700px;
        margin: 20px auto;
    }

    .card h4 {
        font-size: 22px;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #f1f1f1;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
        display: block;
    }

    textarea.form-control {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px;
        width: 100%;
        transition: border-color 0.3s ease;
        font-size: 14px;
        resize: vertical;
    }

    textarea.form-control:focus {
        outline: none;
        border-color: #4e73df;
        /* blue highlight */
        box-shadow: 0 0 6px rgba(78, 115, 223, 0.3);
    }

    .btn-primary {
        background: #4e73df;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 15px;
        font-weight: 500;
        color: #fff;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .btn-primary:hover {
        background: #3751c5;
    }
</style>
@section('title', 'Appointments')
@section('main')

    <main class="main-content">
        <div class="dashboard-header">
            <h1>Welcome,
                @if (session("veterinatorname"))
                    {{ session("veterinatorname") }}
                @endif
            </h1>
            <div class="user-info">
                <span>Veterinarian</span>
            </div>
        </div>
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

        <div class="card shadow-lg p-4">
            <h4 class="mb-3">Create Medical Report for {{ $name }}</h4>
            @if ($errors->any())
                <div class="alert alert-danger" id="error">
                    @foreach ($errors->all() as $error)
                        <ul>
                            <li>{{ $error }}</li>
                        </ul>
                    @endforeach
                </div>
            @endif
            <form action="{{ url('/veterinator/reports') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <div class="mb-3">
                    <label class="form-label">Symptoms</label>
                    <textarea name="symptoms" class="form-control" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Past Treatments</label>
                    <textarea name="past_treatments" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lab Results</label>
                    <textarea name="lab_results" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prescriptions</label>
                    <textarea name="prescriptions" class="form-control" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" class="form-control" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Follow-up Actions</label>
                    <textarea name="follow_up" class="form-control" rows="2"></textarea>
                </div>

                <div class="text-center my-3">
                    <button type="submit" class="btn btn-warning">Save Report</button>
                </div>

            </form>
        </div>

    </main>
@endsection