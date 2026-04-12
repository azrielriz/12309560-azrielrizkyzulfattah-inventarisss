@extends('layouts.dashboard')

@section('title', 'Lending Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="card-title fw-bold mb-1">Lending Table</h5>
                        <p class="text-muted mb-0 small">Data of Lendings</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('staff.lendings.export') }}" class="btn text-white px-4 rounded-2 shadow-sm" style="background-color: #7952b3;">Export Excel</a>
                        <a href="{{ route('staff.lendings.create') }}" class="btn btn-success text-white px-4 rounded-2 shadow-sm"><i class="bi bi-plus-lg"></i> Add</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="fw-medium border-0 rounded-start">#</th>
                                <th class="fw-medium border-0">Item</th>
                                <th class="fw-medium border-0">Total</th>
                                <th class="fw-medium border-0">Name</th>
                                <th class="fw-medium border-0">Ket.</th>
                                <th class="fw-medium border-0">Date</th>
                                <th class="fw-medium border-0">Return Date</th>
                                <th class="fw-medium border-0 text-center">Edited By</th>
                                <th class="fw-medium border-0 rounded-end text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($lendings as $lending)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lending->item->name }}</td>
                                <td>{{ $lending->total_lent }}</td>
                                <td>{{ $lending->name }}</td>
                                <td>{{ $lending->keterangan ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($lending->date)->format('d F, Y') }}</td>
                                <td>
                                    @if($lending->returned)
                                        <span class="badge rounded-pill shadow-sm text-info bg-transparent border border-info px-3 py-2 fw-normal">
                                            {{ \Carbon\Carbon::parse($lending->return_date)->format('d F, Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center fw-semibold text-lowercase">
                                    {{ $lending->user_name }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if(!$lending->returned)
                                            <form action="{{ route('staff.lendings.update', $lending->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-warning text-white btn-sm px-3 rounded shadow-sm">Returned</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('staff.lendings.destroy', $lending->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm px-3 rounded shadow-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No lending data available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
