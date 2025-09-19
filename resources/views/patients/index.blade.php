@extends('layouts.app')

@section('title', 'Patient Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users-medical"></i> Patient Management
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> Please check the form for errors.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="{{ route('patients.create') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle"></i> Add New Patient
                        </a>
                        <span class="badge bg-info">Total Patients: {{ $patients->count() }}</span>
                    </div>

                    @if($patients->isEmpty())
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> No patients found. 
                            <a href="{{ route('patients.create') }}" class="alert-link">Add your first patient</a>.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Age</th>
                                        <th>Registered</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($patients as $patient)
                                    <tr>
                                        <td><strong>#{{ $patient->id }}</strong></td>
                                        <td>{{ $patient->first_name }} {{ $patient->last_name }}</td>
                                        <td>{{ $patient->email }}</td>
                                        <td>{{ $patient->phone }}</td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} years
                                            </span>
                                        </td>
                                        <td>{{ $patient->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('patients.show', $patient->id) }}" 
                                                   class="btn btn-info btn-sm" title="View Patient">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('patients.edit', $patient->id) }}" 
                                                   class="btn btn-warning btn-sm" title="Edit Patient">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('patients.destroy', $patient->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" 
                                                            title="Delete Patient"
                                                            onclick="return confirm('Are you sure you want to delete this patient? This action cannot be undone.')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection