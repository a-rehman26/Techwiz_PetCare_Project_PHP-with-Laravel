@extends('AdminPanel.layouts.app')

@section('title', 'Contact Page')

@section('main')

    <div class="row">
        <!-- Pets -->
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h5>Total Pets</h5>
                <h2 class="text-primary">120</h2>
            </div>
        </div>
        <!-- Owners -->
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h5>Total Owners</h5>
                <h2 class="text-success">85</h2>
            </div>
        </div>
        <!-- Appointments -->
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <h5>Appointments</h5>
                <h2 class="text-danger">45</h2>
            </div>
        </div>
    </div>

    <!-- Recent Pets Table -->
    <div class="card p-4">
        <h5>Recent Pets</h5>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Species</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Owner</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Max</td>
                    <td>Dog</td>
                    <td>Labrador</td>
                    <td>3</td>
                    <td>John Doe</td>
                </tr>
                <tr>
                    <td>Bella</td>
                    <td>Cat</td>
                    <td>Persian</td>
                    <td>2</td>
                    <td>Sarah Smith</td>
                </tr>
                <tr>
                    <td>Rocky</td>
                    <td>Dog</td>
                    <td>German Shepherd</td>
                    <td>4</td>
                    <td>Ali Khan</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection