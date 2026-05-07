@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.dashboard')

@section('title', 'Add Farmer/Seller')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Add New Farmer/Seller</h2>
                <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('farmers.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Contact Information</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="mobile_number" class="form-label fw-medium">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" required placeholder="e.g. 01700000000">
                                    @error('mobile_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_number" class="form-label fw-medium">Emergency Contact</label>
                                    <input type="text" class="form-control @error('emergency_contact_number') is-invalid @enderror" id="emergency_contact_number" name="emergency_contact_number" value="{{ old('emergency_contact_number') }}" placeholder="Optional">
                                    @error('emergency_contact_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Location Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="union_number" class="form-label fw-medium">Union Number <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('union_number') is-invalid @enderror" id="union_number" name="union_number" value="{{ old('union_number') }}" required min="1" placeholder="e.g. 5">
                                    @error('union_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="ward_number" class="form-label fw-medium">Ward Number <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('ward_number') is-invalid @enderror" id="ward_number" name="ward_number" value="{{ old('ward_number') }}" required min="1" placeholder="e.g. 3">
                                    @error('ward_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-text mt-2">
                                <i class="bi bi-info-circle"></i> The unique ID will be automatically generated based on the Union and Ward numbers.
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">
                                <i class="bi bi-camera me-2"></i>NID Capture (Auto-fill)
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">NID Front Side</label>
                                    <input type="file" class="form-control" id="nid_front" accept="image/*" capture="environment">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">NID Back Side</label>
                                    <input type="file" class="form-control" id="nid_back" accept="image/*" capture="environment">
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-primary" id="btn-scan-nid">
                                    <i class="bi bi-upc-scan me-2"></i>Scan & Auto-Fill Details
                                </button>
                                <div id="ocr-status" class="form-text text-primary mt-2 d-none">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                    Processing NID... please wait. This may take a moment.
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">Personal Information</h5>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Rahim Uddin">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fathers_name" class="form-label fw-medium">Father's Name</label>
                                    <input type="text" class="form-control @error('fathers_name') is-invalid @enderror" id="fathers_name" name="fathers_name" value="{{ old('fathers_name') }}">
                                    @error('fathers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="mothers_name" class="form-label fw-medium">Mother's Name</label>
                                    <input type="text" class="form-control @error('mothers_name') is-invalid @enderror" id="mothers_name" name="mothers_name" value="{{ old('mothers_name') }}">
                                    @error('mothers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label fw-medium">Date of Birth</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="address" class="form-label fw-medium">Address</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                Save Farmer/Seller
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- OCR Result Modal -->
<div class="modal fade" id="ocrResultModal" tabindex="-1" aria-labelledby="ocrResultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="ocrResultModalLabel">Scan Result</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center pt-4 pb-4">
        <div id="ocr-modal-icon" class="mb-3">
            <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
        </div>
        <h5 id="ocr-modal-title" class="fw-semibold mb-2">Scan Complete</h5>
        <p id="ocr-modal-message" class="text-muted mb-0">Please review the auto-filled details. If any information is missing or incorrect, you can manually edit the fields.</p>
      </div>
      <div class="modal-footer border-top-0 justify-content-center pb-4">
        <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Got it</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://unpkg.com/tesseract.js@v4.1.1/dist/tesseract.min.js"></script>
<script>
    document.getElementById('btn-scan-nid').addEventListener('click', async function() {
        const frontInput = document.getElementById('nid_front');
        const backInput = document.getElementById('nid_back');
        const statusDiv = document.getElementById('ocr-status');

        if (!frontInput.files.length && !backInput.files.length) {
            alert('Please select at least one NID image (Front or Back) to scan.');
            return;
        }

        statusDiv.classList.remove('d-none');
        this.disabled = true;

        try {
            let fieldsFilled = 0;

            // Process Front Image
            if (frontInput.files.length > 0) {
                const frontFile = frontInput.files[0];
                const { data: { text } } = await Tesseract.recognize(frontFile, 'ben+eng');
                
                const cleanStr = (str) => {
                    return str ? str.replace(/^[\s\|\:\-\_\,\;\ঃ]+/, '').replace(/[\s\|\:\-\_\,\;\ঃ]+$/, '').trim() : '';
                };

                // Parse Name (English)
                const nameEngMatch = text.match(/(?:Name\s*[:;]?)\s*([A-Za-z\.\- ]+)/i);
                let nameFilled = false;
                if (nameEngMatch) { 
                    const cleanName = cleanStr(nameEngMatch[1]);
                    if (cleanName.length > 2) {
                        document.getElementById('name').value = cleanName; 
                        fieldsFilled++; 
                        nameFilled = true;
                    }
                }
                
                if (!nameFilled) {
                    // Try to extract Bengali Name
                    const nameBenMatch = text.match(/(?:নাম\s*[:;ঃ]?)\s*([^\n]+)/);
                    if (nameBenMatch) { 
                        const cleanName = cleanStr(nameBenMatch[1]);
                        if (cleanName.length > 2) {
                            document.getElementById('name').value = cleanName; 
                            fieldsFilled++; 
                        }
                    }
                }

                // Parse Father's/Husband's Name
                const fatherMatch = text.match(/(?:পিতা|স্বামী|Father)\s*[:;ঃ]?\s*([^\n]+)/i);
                if (fatherMatch) { 
                    document.getElementById('fathers_name').value = cleanStr(fatherMatch[1]); 
                    fieldsFilled++; 
                }

                // Parse Mother's Name
                const motherMatch = text.match(/(?:মাতা|Mother)\s*[:;ঃ]?\s*([^\n]+)/i);
                if (motherMatch) { 
                    document.getElementById('mothers_name').value = cleanStr(motherMatch[1]); 
                    fieldsFilled++; 
                }

                // Parse DOB
                const dobMatch = text.match(/(?:Date of Birth|DOB)\s*[:;]?\s*([\d\w\s\-\.\/]+)/i);
                if (dobMatch) {
                    const dobStr = cleanStr(dobMatch[1]);
                    // Basic parsing if it matches dd mmm yyyy
                    const parsedDate = new Date(dobStr);
                    if (!isNaN(parsedDate)) {
                        const yyyy = parsedDate.getFullYear();
                        const mm = String(parsedDate.getMonth() + 1).padStart(2, '0');
                        const dd = String(parsedDate.getDate()).padStart(2, '0');
                        document.getElementById('date_of_birth').value = `${yyyy}-${mm}-${dd}`;
                        fieldsFilled++;
                    }
                }
            }

            // Process Back Image
            if (backInput.files.length > 0) {
                const backFile = backInput.files[0];
                const { data: { text } } = await Tesseract.recognize(backFile, 'ben+eng');
                
                // Parse Address
                const addressMatch = text.match(/(?:ঠিকানা|Address)\s*[:;ঃ]?\s*([^\n]+)/i);
                if (addressMatch) { 
                    const cleanStr = (str) => { return str ? str.replace(/^[\s\|\:\-\_\,\;\ঃ]+/, '').replace(/[\s\|\:\-\_\,\;\ঃ]+$/, '').trim() : ''; };
                    document.getElementById('address').value = cleanStr(addressMatch[1]); 
                    fieldsFilled++; 
                }
            }

            const modalIcon = document.getElementById('ocr-modal-icon');
            const modalTitle = document.getElementById('ocr-modal-title');
            const modalMessage = document.getElementById('ocr-modal-message');

            if (fieldsFilled > 0) {
                modalIcon.innerHTML = '<i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>';
                modalTitle.innerText = 'Scan Complete';
                modalTitle.className = 'fw-semibold mb-2 text-success';
                modalMessage.innerText = `Successfully auto-filled ${fieldsFilled} field(s). Please verify the details below and correct any typos.`;
            } else {
                modalIcon.innerHTML = '<i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>';
                modalTitle.innerText = 'No Data Found';
                modalTitle.className = 'fw-semibold mb-2 text-warning';
                modalMessage.innerText = 'We could not detect valid NID information from the provided images. Please ensure the image is clear and try again, or fill the details manually.';
            }

            new bootstrap.Modal(document.getElementById('ocrResultModal')).show();

        } catch (error) {
            console.error('OCR Error:', error);
            const modalIcon = document.getElementById('ocr-modal-icon');
            const modalTitle = document.getElementById('ocr-modal-title');
            const modalMessage = document.getElementById('ocr-modal-message');
            
            modalIcon.innerHTML = '<i class="bi bi-x-circle text-danger" style="font-size: 3rem;"></i>';
            modalTitle.innerText = 'Scan Error';
            modalTitle.className = 'fw-semibold mb-2 text-danger';
            modalMessage.innerText = 'An error occurred while scanning the NID. Please try again or fill the details manually.';
            
            new bootstrap.Modal(document.getElementById('ocrResultModal')).show();
        } finally {
            statusDiv.classList.add('d-none');
            this.disabled = false;
        }
    });
</script>
@endpush
@endsection
