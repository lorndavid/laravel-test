@extends('layouts.app')

@section('content')
<div class="container-fluid">
    
    <div class="glass-header d-flex justify-content-between align-items-center flex-wrap gap-2 animate__animated animate__fadeInDown">
        <div>
            <h4 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-list-check text-warning me-2"></i>កត់ត្រាចំណងដៃ</h4>
            <p class="text-muted small mb-0 mt-1">
                <i class="fa-solid fa-heart text-danger"></i> 
                {{ $setting->groom_name ?? 'កូនកម្លោះ' }} & {{ $setting->bride_name ?? 'កូនក្រមុំ' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/export-excel') }}" class="btn btn-success btn-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </a>
            <a href="{{ url('/export-pdf') }}" class="btn btn-danger btn-sm d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100 border-bottom border-4 border-warning position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-2 opacity-10"><i class="fa-solid fa-money-bill fa-3x text-warning"></i></div>
                <small class="text-muted text-uppercase fw-bold">សរុបប្រាក់រៀល</small>
                <h3 class="fw-bold text-dark mt-2 mb-0" id="totalRiel">{{ number_format($guests->sum('amount_riel')) }} ៛</h3>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100 border-bottom border-4 border-success position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-2 opacity-10"><i class="fa-solid fa-dollar-sign fa-3x text-success"></i></div>
                <small class="text-muted text-uppercase fw-bold">សរុបប្រាក់ដុល្លារ</small>
                <h3 class="fw-bold text-success mt-2 mb-0" id="totalUsd">${{ number_format($guests->sum('amount_usd'), 2) }}</h3>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm text-center p-3 h-100 bg-primary text-white position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-2 opacity-25"><i class="fa-solid fa-users fa-3x text-white"></i></div>
                <small class="text-white-50 text-uppercase fw-bold">ភ្ញៀវសរុប</small>
                <h3 class="fw-bold mt-2 mb-0" id="totalCount">{{ $guests->count() }} នាក់</h3>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4 animate__animated animate__zoomIn">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold"><i class="fa-solid fa-user-plus me-2 text-primary"></i> បញ្ចូលភ្ញៀវថ្មី</h6>
        </div>
        <div class="card-body p-4 pt-0">
            <form id="guestForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="small text-muted mb-1">ឈ្មោះភ្ញៀវ <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="name" id="nameInput" class="form-control form-control-lg bg-light border-start-0" placeholder="វាយឈ្មោះភ្ញៀវ..." required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="small text-muted mb-1">អាសយដ្ឋាន</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-map-marker-alt"></i></span>
                            <input type="text" name="address" class="form-control bg-light border-start-0" placeholder="ភូមិ, ឃុំ...">
                        </div>
                     </div>

                    <div class="col-6 col-md-3">
                        <label class="small text-muted mb-1">ប្រាក់រៀល</label>
                        <input type="number" name="amount_riel" class="form-control form-control-lg bg-light" placeholder="0">
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="small text-muted mb-1">ប្រាក់ដុល្លារ ($)</label>
                        <input type="number" step="0.01" name="amount_usd" class="form-control form-control-lg bg-light" placeholder="0.00">
                    </div>

                    <div class="col-md-1 d-grid">
                        <button type="submit" class="btn btn-warning btn-lg text-white shadow-sm" title="រក្សាទុក (Enter)">
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm animate__animated animate__fadeInUp animate__delay-1s">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">ប្រតិបត្តិការចុងក្រោយ</h6>
            <div class="text-muted small"><i class="fa-regular fa-clock me-1"></i> កំពុងកត់ត្រា...</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">ឈ្មោះភ្ញៀវ</th>
                       <th>អាសយដ្ឋាន</th> <th>ប្រាក់រៀល</th>
                        <th>ប្រាក់ដុល្លារ</th>
                        <th>កាលបរិច្ឆេទ</th>
                        <th class="text-end pe-4">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody id="guestTableBody">
                    @foreach($guests as $guest)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-light text-warning me-2 rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $guest->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted small">{{ $guest->address ?? '-' }}</td>
                        <td>
                            @if($guest->amount_riel > 0)
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">{{ number_format($guest->amount_riel) }} ៛</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if($guest->amount_usd > 0)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">${{ number_format($guest->amount_usd, 2) }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $guest->created_at->format('h:i A | d/m/Y') }}</td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light text-danger rounded-circle"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // មុខងារ AJAX សម្រាប់បញ្ចូលទិន្នន័យដោយមិន Refresh
    document.getElementById('guestForm').addEventListener('submit', function(e) {
        e.preventDefault(); // ឃាត់មិនឱ្យ Refresh

        let formData = new FormData(this);
        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // បង្ហាញ Loading នៅលើប៊ូតុង
        let submitBtn = this.querySelector('button[type="submit"]');
        let originalBtnContent = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
        submitBtn.disabled = true;

        fetch("{{ route('guests.store') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // ត្រឡប់ប៊ូតុងមកសភាពដើមវិញ
            submitBtn.innerHTML = originalBtnContent;
            submitBtn.disabled = false;

            if(data.status === 'success') {
                // 1. បង្ហាញ Toast Message
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'បានកត់ត្រា ' + data.data.name
                });

                // 2. Reset Form និងដាក់ Focus ទៅប្រអប់ឈ្មោះវិញភ្លាម
                document.getElementById('guestForm').reset();
                document.getElementById('nameInput').focus();

                // 3. Update ចំនួនលុយសរុប (Totals)
                // យើងប្រើ Animation តូចមួយពេលលេខប្តូរ
                updateCounter('totalRiel', data.totals.riel);
                updateCounter('totalUsd', data.totals.usd);
                
                // Update ចំនួនភ្ញៀវ (ដោយយកចំនួនចាស់ + 1)
                let countEl = document.getElementById('totalCount');
                let currentCount = parseInt(countEl.innerText);
                countEl.innerText = (currentCount + 1) + ' នាក់';

                // 4. បង្កើត Row ថ្មីសម្រាប់តារាង
                let rielBadge = data.data.raw_riel > 0 
                    ? `<span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">${data.data.amount_riel}</span>` 
                    : `<span class="text-muted small">-</span>`;
                
                let usdBadge = data.data.raw_usd > 0 
                    ? `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">${data.data.amount_usd}</span>` 
                    : `<span class="text-muted small">-</span>`;

                let newRow = `
                    <tr class="animate__animated animate__fadeInDown table-success">
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-light text-warning me-2 rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <span class="fw-bold text-dark">${data.data.name}</span>
                            </div>
                        </td>
                        <td class="text-muted small">${data.data.address}</td>
                        <td>${rielBadge}</td>
                        <td>${usdBadge}</td>
                        <td class="text-muted small">${data.data.date}</td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light text-danger rounded-circle"><i class="fa-solid fa-trash-can"></i></button>
                        </td>
                    </tr>
                `;
                
                // បញ្ចូល Row ថ្មីទៅខាងលើគេ
                document.getElementById('guestTableBody').insertAdjacentHTML('afterbegin', newRow);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.innerHTML = originalBtnContent;
            submitBtn.disabled = false;
            Swal.fire({ icon: 'error', title: 'មានបញ្ហា', text: 'សូមព្យាយាមម្តងទៀត' });
        });
    });

    // Function ជំនួយសម្រាប់ Update លេខ
    function updateCounter(id, newValue) {
        let el = document.getElementById(id);
        el.style.opacity = 0;
        setTimeout(() => {
            el.innerText = newValue;
            el.style.opacity = 1;
        }, 200);
    }
</script>
@endpush