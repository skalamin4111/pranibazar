@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.dashboard')

@section('title', 'নতুন কৃষক/বিক্রেতা যোগ করুন')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">নতুন কৃষক/বিক্রেতা যোগ করুন</h2>
                <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> তালিকায় ফিরে যান
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('farmers.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">যোগাযোগের তথ্য</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="mobile_number" class="form-label fw-medium">মোবাইল নম্বর <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" required placeholder="যেমন: 01700000000">
                                    @error('mobile_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_number" class="form-label fw-medium">জরুরি যোগাযোগ নম্বর</label>
                                    <input type="text" class="form-control @error('emergency_contact_number') is-invalid @enderror" id="emergency_contact_number" name="emergency_contact_number" value="{{ old('emergency_contact_number') }}" placeholder="ঐচ্ছিক">
                                    @error('emergency_contact_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">ঠিকানা ও অবস্থানের তথ্য</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="union_number" class="form-label fw-medium">ইউনিয়ন <span class="text-danger">*</span></label>
                                    <select class="form-select @error('union_number') is-invalid @enderror" id="union_number" name="union_number" required>
                                        <option value="">ইউনিয়ন নির্বাচন করুন</option>
                                        @foreach($unions as $number => $name)
                                            <option value="{{ $number }}" {{ (string) old('union_number') === (string) $number ? 'selected' : '' }}>
                                                {{ \App\Models\Farmer::formatUnionNumber($number) }} - {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('union_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="ward_number" class="form-label fw-medium">ওয়ার্ড <span class="text-danger">*</span></label>
                                    <select class="form-select @error('ward_number') is-invalid @enderror" id="ward_number" name="ward_number" required>
                                        <option value="">ওয়ার্ড নির্বাচন করুন</option>
                                        @foreach($wards as $ward)
                                            <option value="{{ $ward }}" {{ (string) old('ward_number') === (string) $ward ? 'selected' : '' }}>
                                                ওয়ার্ড {{ $ward }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('ward_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="transport_facility" class="form-label fw-medium">পরিবহন ব্যবস্থা</label>
                                <select class="form-select @error('transport_facility') is-invalid @enderror" id="transport_facility" name="transport_facility">
                                    <option value="">পরিবহন ব্যবস্থা নির্বাচন করুন</option>
                                    @foreach($transportOptions as $value => $label)
                                        <option value="{{ $value }}" {{ old('transport_facility') === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('transport_facility')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-3">
                                <label for="transport_distance_feet" class="form-label fw-medium">মূল রাস্তা থেকে দূরত্ব (ফুট)</label>
                                <input type="number" min="0" step="1" class="form-control @error('transport_distance_feet') is-invalid @enderror" id="transport_distance_feet" name="transport_distance_feet" value="{{ old('transport_distance_feet') }}" placeholder="যেমন: 500">
                                @error('transport_distance_feet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-3">
                                <label for="qurbani_animal_raising_years" class="form-label fw-medium">কৃষক কত বছর ধরে কুরবানির পশু পালন করেন</label>
                                <select class="form-select @error('qurbani_animal_raising_years') is-invalid @enderror" id="qurbani_animal_raising_years" name="qurbani_animal_raising_years">
                                    <option value="">বছর নির্বাচন করুন</option>
                                    @for($year = 1; $year <= 10; $year++)
                                        <option value="{{ $year }}" {{ (string) old('qurbani_animal_raising_years') === (string) $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                                @error('qurbani_animal_raising_years')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text mt-2">
                                <i class="bi bi-info-circle"></i> ইউনিয়ন ও ওয়ার্ড নম্বর অনুযায়ী ইউনিক আইডি স্বয়ংক্রিয়ভাবে তৈরি হবে।
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">
                                <i class="bi bi-camera me-2"></i>এনআইডি ছবি থেকে তথ্য পূরণ
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">এনআইডি সামনের অংশ</label>
                                    <input type="file" class="form-control" id="nid_front" accept="image/*" capture="environment">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium">এনআইডি পেছনের অংশ</label>
                                    <input type="file" class="form-control" id="nid_back" accept="image/*" capture="environment">
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-primary" id="btn-scan-nid">
                                    <i class="bi bi-upc-scan me-2"></i>স্ক্যান করে তথ্য পূরণ করুন
                                </button>
                                <div id="ocr-status" class="form-text text-primary mt-2 d-none">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                    এনআইডি প্রসেস হচ্ছে... অনুগ্রহ করে অপেক্ষা করুন।
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold border-bottom pb-2 mb-3">ব্যক্তিগত তথ্য</h5>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label fw-medium">পূর্ণ নাম <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="যেমন: রহিম উদ্দিন">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label fw-medium">ঠিকানা</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fathers_name" class="form-label fw-medium">পিতার নাম</label>
                                    <input type="text" class="form-control @error('fathers_name') is-invalid @enderror" id="fathers_name" name="fathers_name" value="{{ old('fathers_name') }}">
                                    @error('fathers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="mothers_name" class="form-label fw-medium">মাতার নাম</label>
                                    <input type="text" class="form-control @error('mothers_name') is-invalid @enderror" id="mothers_name" name="mothers_name" value="{{ old('mothers_name') }}">
                                    @error('mothers_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                কৃষক/বিক্রেতা সংরক্ষণ করুন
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
        <h5 class="modal-title fw-bold" id="ocrResultModalLabel">স্ক্যানের ফলাফল</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"></button>
      </div>
      <div class="modal-body text-center pt-4 pb-4">
        <div id="ocr-modal-icon" class="mb-3">
            <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
        </div>
        <h5 id="ocr-modal-title" class="fw-semibold mb-2">স্ক্যান সম্পন্ন হয়েছে</h5>
        <p id="ocr-modal-message" class="text-muted mb-0">স্বয়ংক্রিয়ভাবে পূরণ হওয়া তথ্যগুলো যাচাই করুন। কোনো তথ্য ভুল বা অসম্পূর্ণ হলে নিজে ঠিক করে দিন।</p>
      </div>
      <div class="modal-footer border-top-0 justify-content-center pb-4">
        <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">ঠিক আছে</button>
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
            alert('স্ক্যান করার জন্য অন্তত একটি এনআইডি ছবি নির্বাচন করুন।');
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
                modalTitle.innerText = 'স্ক্যান সম্পন্ন হয়েছে';
                modalTitle.className = 'fw-semibold mb-2 text-success';
                modalMessage.innerText = `সফলভাবে ${fieldsFilled}টি তথ্য পূরণ হয়েছে। অনুগ্রহ করে নিচের তথ্যগুলো যাচাই করে ভুল থাকলে সংশোধন করুন।`;
            } else {
                modalIcon.innerHTML = '<i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>';
                modalTitle.innerText = 'কোনো তথ্য পাওয়া যায়নি';
                modalTitle.className = 'fw-semibold mb-2 text-warning';
                modalMessage.innerText = 'দেওয়া ছবিতে এনআইডির তথ্য শনাক্ত করা যায়নি। ছবি পরিষ্কার কিনা দেখে আবার চেষ্টা করুন, অথবা নিজে তথ্য পূরণ করুন।';
            }

            new bootstrap.Modal(document.getElementById('ocrResultModal')).show();

        } catch (error) {
            console.error('OCR Error:', error);
            const modalIcon = document.getElementById('ocr-modal-icon');
            const modalTitle = document.getElementById('ocr-modal-title');
            const modalMessage = document.getElementById('ocr-modal-message');
            
            modalIcon.innerHTML = '<i class="bi bi-x-circle text-danger" style="font-size: 3rem;"></i>';
            modalTitle.innerText = 'স্ক্যান সমস্যা';
            modalTitle.className = 'fw-semibold mb-2 text-danger';
            modalMessage.innerText = 'এনআইডি স্ক্যান করার সময় সমস্যা হয়েছে। আবার চেষ্টা করুন অথবা নিজে তথ্য পূরণ করুন।';
            
            new bootstrap.Modal(document.getElementById('ocrResultModal')).show();
        } finally {
            statusDiv.classList.add('d-none');
            this.disabled = false;
        }
    });
</script>
@endpush
@endsection
