@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold">Admin Statistics</h5>
                <p class="card-text text-muted">A quick overview of your inventory system.</p>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border border-start border-4 border-primary">
                            <h6 class="text-muted mb-1">Total Categories</h6>
                            <h3 class="fw-bold mb-0">12</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border border-start border-4 border-success">
                            <h6 class="text-muted mb-1">Total Items</h6>
                            <h3 class="fw-bold mb-0">245</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border border-start border-4 border-info">
                            <h6 class="text-muted mb-1">Total Users</h6>
                            <h3 class="fw-bold mb-0">38</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
