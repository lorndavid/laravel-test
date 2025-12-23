@extends('layouts.app')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="mb-4 text-center">
                <h4 class="fw-bold text-dark"><i class="fa-solid fa-gears text-secondary me-2"></i> ការកំណត់ព័ត៌មានកម្មវិធី</h4>
                <p class="text-muted small">សូមបញ្ចូលឈ្មោះម្ចាស់កម្មវិធី ដើម្បីបង្ហាញនៅទំព័រដើម</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    
                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="fa-solid fa-check-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    <form action="{{ url('/settings') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-primary"><i class="fa-solid fa-mars"></i> ឈ្មោះកូនកម្លោះ</label>
                                <input type="text" name="groom_name" class="form-control form-control-lg bg-light" 
                                       placeholder="បញ្ចូលឈ្មោះ..." 
                                       value="{{ $setting->groom_name ?? '' }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-danger"><i class="fa-solid fa-venus"></i> ឈ្មោះកូនក្រមុំ</label>
                                <input type="text" name="bride_name" class="form-control form-control-lg bg-light" 
                                       placeholder="បញ្ចូលឈ្មោះ..." 
                                       value="{{ $setting->bride_name ?? '' }}">
                            </div>

                            <div class="col-12">
                                <hr class="text-muted my-2">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold"><i class="fa-solid fa-phone text-success"></i> លេខទូរស័ព្ទទំនាក់ទំនង</label>
                                <input type="text" name="phone" class="form-control" 
                                       placeholder="012 345 678" 
                                       value="{{ $setting->phone ?? '' }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold"><i class="fa-solid fa-map-location-dot text-info"></i> អាសយដ្ឋាន / ទីតាំងកម្មវិធី</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="ផ្ទះលេខ... ផ្លូវ... ឃុំ/សង្កាត់...">{{ $setting->address ?? '' }}</textarea>
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-warning text-white btn-lg px-5 shadow-sm rounded-pill">
                                    <i class="fa-solid fa-save me-2"></i> រក្សាទុកការកែប្រែ
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection