@extends('layouts.adminlayout')

@section('content')
<div>
    <h2>Welcome, Admin</h2>
    <p>You can manage users, generate reports, and control configurations.</p>
    <div class="row g-3 mt-4">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card border-primary text-center">
            <div class="card-body">
                <h5>Total Users</h5>
                <h3>530</h3>
            </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card border-primary text-center">
            <div class="card-body">
                <h5>Reports</h5>
                <h3>18</h3>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection