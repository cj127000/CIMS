@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
    <div class="card">
        <div class="card-header bg-white py-3">
            <h3 class="mb-0">Submit a Report</h3>
            <p class="text-muted small mb-0">All incidents are handled with confidentiality.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold">Department *</label>
                    <select name="department_id" class="form-select" required>
                        <option value=""> Select Department </option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}" {{ old('department_id') == $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description *</label>
                    <textarea name="description" rows="5" class="form-control" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Priority *</label>
                    <select name="priority" class="form-select" required>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }} selected>Medium</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Supporting files (optional, max 5MB each)</label>
                    <input type="file" name="attachments[]" class="form-control" multiple accept="image/*,.pdf,.doc,.docx">
                    <div class="form-text">You can upload multiple files.</div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
