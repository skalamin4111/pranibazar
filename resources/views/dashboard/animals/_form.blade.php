{{-- Shared form partial for create and edit --}}
<div class="row g-3">
    <!-- Images -->
    <div class="col-12">
        <label class="form-label fw-semibold">
            Photos {{ $animal ? '(Add more)' : '(Required - up to 8)' }}
            <span class="text-danger">{{ $animal ? '' : '*' }}</span>
        </label>
        <input type="file" name="images[]" id="animal_images" class="visually-hidden @error('images') is-invalid @enderror"
               multiple accept="image/jpeg,image/jpg,image/png,image/webp"
               {{ $animal ? '' : 'required' }}>
        <input type="file" id="animal_camera_image" class="visually-hidden"
               accept="image/*" capture="environment">
        <label for="animal_images" class="d-flex align-items-center justify-content-center text-center border border-2 border-dashed rounded-3 bg-light p-4 mb-2" style="cursor:pointer; min-height: 140px;">
            <span>
                <span class="btn btn-primary mb-2">
                    <i class="bi bi-images me-1"></i> Select Images
                </span>
                <span class="btn btn-outline-primary mb-2 ms-2" onclick="event.preventDefault(); document.getElementById('animal_camera_image').click();">
                    <i class="bi bi-camera me-1"></i> Take Photo
                </span>
                <span class="d-block fw-semibold">Upload multiple animal photos</span>
                <span class="d-block text-muted small">Use camera or gallery. First image becomes the cover.</span>
            </span>
        </label>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="form-text m-0">Max 8 images, 5MB each. Images are compressed after upload.</div>
            <div id="image_preview_count" class="small fw-semibold text-primary"></div>
        </div>
        <div id="image_preview_grid" class="row g-2 mt-2"></div>
        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @error('images.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- Category -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select category</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $animal?->category_id) == $cat->id ? 'selected' : '' }}>
                {{ $cat->icon }} {{ $cat->name }}
            </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Animal Size</label>
        <select name="size" class="form-select">
            <option value="">Select size</option>
            <option value="Small" {{ old('size', $animal?->size) == 'Small' ? 'selected' : '' }}>Small</option>
            <option value="Medium" {{ old('size', $animal?->size) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Large" {{ old('size', $animal?->size) == 'Large' ? 'selected' : '' }}>Large</option>
            <option value="Extra Large" {{ old('size', $animal?->size) == 'Extra Large' ? 'selected' : '' }}>Extra Large</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Body Color</label>
        <input type="text" name="body_color" class="form-control" value="{{ old('body_color', $animal?->body_color) }}" placeholder="e.g. Reddish Brown">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Health Condition</label>
        @php $healthCondition = old('health_condition', $animal?->health_condition ?? 'Medium'); @endphp
        <select name="health_condition" id="animal_health_condition" class="form-select">
            <option value="Lean" {{ $healthCondition == 'Lean' ? 'selected' : '' }}>Lean</option>
            <option value="Medium" {{ $healthCondition == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Fattened" {{ $healthCondition == 'Fattened' ? 'selected' : '' }}>Fattened</option>
        </select>
    </div>

    <!-- Breed -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Breed</label>
        <input type="text" name="breed" class="form-control" value="{{ old('breed', $animal?->breed) }}" placeholder="e.g. Holstein, Shahabadi">
    </div>

    <!-- Price -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Price (৳) <span class="text-danger">*</span></label>
        <input type="number" name="price" id="animal_price" class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $animal?->price) }}" required min="0" step="500" placeholder="e.g. 80000">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Age and Teeth -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Age (Years)</label>
        <input type="number" name="age_years" class="form-control" min="0" max="50"
               value="{{ old('age_years', $animal?->age_years) }}" placeholder="0">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Age (Months)</label>
        <input type="number" name="age_months" class="form-control" min="0" max="11"
               value="{{ old('age_months', $animal?->age_months) }}" placeholder="0">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Teeth Count</label>
        <input type="number" name="teeth_count" class="form-control @error('teeth_count') is-invalid @enderror" min="0" max="32"
               value="{{ old('teeth_count', $animal?->teeth_count) }}" placeholder="e.g. 12">
        @error('teeth_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Measurements -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Length (inch)</label>
        <input type="number" name="length" id="animal_length" class="form-control @error('length') is-invalid @enderror" step="0.01" min="0"
               value="{{ old('length', $animal?->length) }}" placeholder="e.g. 60">
        @error('length')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Chest Girth (inch)</label>
        <input type="number" name="chest_girth" id="animal_chest_girth" class="form-control @error('chest_girth') is-invalid @enderror" step="0.01" min="0"
               value="{{ old('chest_girth', $animal?->chest_girth) }}" placeholder="e.g. 70">
        @error('chest_girth')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Weight (kg)</label>
        <input type="text" id="calculated_weight_kg" class="form-control bg-light" value="{{ old('weight_kg', $animal?->weight_kg) }}" readonly placeholder="Auto calculated">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Weight (mon)</label>
        <input type="text" id="calculated_weight_mon" class="form-control bg-light" value="{{ old('weight_mon', $animal?->weight_mon) }}" readonly placeholder="Auto calculated">
        <div class="form-text">1 mon = 40 kg</div>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Estimated Meat (kg)</label>
        <input type="text" id="estimated_meat_kg" class="form-control bg-light" value="{{ old('estimated_meat_kg', $animal?->estimated_meat_kg) }}" readonly placeholder="Auto calculated">
        <div class="form-text">Lean 50%, Medium 55%, Fattened 60%</div>
    </div>

    <!-- Description -->
    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Describe the animal – health, behavior, farm, etc.">{{ old('description', $animal?->description) }}</textarea>
    </div>

    @if(auth()->user()->isPrivileged())
    <div class="col-12 mt-4">
        <div class="p-3 bg-light border rounded">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-primary"></i> Survey Officer Assessment</h6>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Assign to Farmer/Seller</label>
                    <select name="farmer_id" class="form-select @error('farmer_id') is-invalid @enderror">
                        <option value="">-- None (Personal Listing) --</option>
                        @isset($farmers)
                            @foreach($farmers as $f)
                                <option value="{{ $f->id }}" {{ old('farmer_id', $animal?->farmer_id ?? ($selectedFarmerId ?? '')) == $f->id ? 'selected' : '' }}>
                                    {{ $f->unique_id }} - {{ $f->name }} ({{ $f->mobile_number }})
                                </option>
                            @endforeach
                        @endisset
                    </select>
                    @error('farmer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Platform Charge (৳)</label>
                        <input type="text" id="platform_charge" class="form-control bg-light" value="{{ old('platform_charge', $animal?->platform_charge) }}" readonly placeholder="Auto calculated">
                        <div class="form-text">৳500 + 1% of price</div>
                    </div>
                    <label class="form-label fw-semibold">Farmer Agreement With Platform Charge</label>
                    @php $agreement = old('farmer_agreed_platform_charge', $animal?->farmer_agreed_platform_charge); @endphp
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input @error('farmer_agreed_platform_charge') is-invalid @enderror" type="radio" name="farmer_agreed_platform_charge" id="farmer_agreed_yes" value="1" {{ (string) $agreement === '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="farmer_agreed_yes">Agree</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('farmer_agreed_platform_charge') is-invalid @enderror" type="radio" name="farmer_agreed_platform_charge" id="farmer_agreed_no" value="0" {{ (string) $agreement === '0' ? 'checked' : '' }}>
                            <label class="form-check-label" for="farmer_agreed_no">Disagree</label>
                        </div>
                    </div>
                    @error('farmer_agreed_platform_charge')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-text mt-2 text-primary">Note: Animals posted by Survey Officers or Admins are auto-approved.</div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lengthInput = document.getElementById('animal_length');
        const girthInput = document.getElementById('animal_chest_girth');
        const healthInput = document.getElementById('animal_health_condition');
        const priceInput = document.getElementById('animal_price');
        const kgOutput = document.getElementById('calculated_weight_kg');
        const monOutput = document.getElementById('calculated_weight_mon');
        const meatOutput = document.getElementById('estimated_meat_kg');
        const platformChargeOutput = document.getElementById('platform_charge');
        const imageInput = document.getElementById('animal_images');
        const cameraInput = document.getElementById('animal_camera_image');
        const imagePreviewGrid = document.getElementById('image_preview_grid');
        const imagePreviewCount = document.getElementById('image_preview_count');
        let selectedImageFiles = [];

        function formatWeight(value) {
            return Number.isFinite(value) ? value.toFixed(2) : '';
        }

        function calculateWeight() {
            const length = parseFloat(lengthInput?.value || 0);
            const girth = parseFloat(girthInput?.value || 0);
            const meatRates = {
                Lean: 0.50,
                Medium: 0.55,
                Fattened: 0.60,
            };
            const meatRate = meatRates[healthInput?.value] || meatRates.Medium;

            if (!length || !girth) {
                kgOutput.value = '';
                monOutput.value = '';
                meatOutput.value = '';
                return;
            }

            const kg = (length * girth * girth) / 660;
            kgOutput.value = formatWeight(kg);
            monOutput.value = formatWeight(kg / 40);
            meatOutput.value = formatWeight(kg * meatRate);
        }

        function calculatePlatformCharge() {
            const price = parseFloat(priceInput?.value || 0);
            if (platformChargeOutput) {
                platformChargeOutput.value = price > 0 ? formatWeight(500 + (price * 0.01)) : '';
            }
        }

        lengthInput?.addEventListener('input', calculateWeight);
        girthInput?.addEventListener('input', calculateWeight);
        healthInput?.addEventListener('change', calculateWeight);
        priceInput?.addEventListener('input', calculatePlatformCharge);
        calculateWeight();
        calculatePlatformCharge();

        function syncImageInputFiles() {
            if (!imageInput) {
                return;
            }

            const dataTransfer = new DataTransfer();
            selectedImageFiles.forEach((file) => dataTransfer.items.add(file));
            imageInput.files = dataTransfer.files;
        }

        function renderImagePreviews() {
            if (!imagePreviewGrid) {
                return;
            }

            imagePreviewGrid.innerHTML = '';
            if (imagePreviewCount) {
                imagePreviewCount.textContent = selectedImageFiles.length ? `${selectedImageFiles.length} image${selectedImageFiles.length === 1 ? '' : 's'} selected` : '';
            }

            selectedImageFiles.forEach((file, index) => {
                const column = document.createElement('div');
                column.className = 'col-6 col-sm-4 col-md-3 col-xl-2';

                const previewWrap = document.createElement('div');
                previewWrap.className = 'position-relative border rounded overflow-hidden bg-light shadow-sm';
                previewWrap.style.aspectRatio = '1 / 1';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                img.onload = function () {
                    URL.revokeObjectURL(img.src);
                };

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 py-0 px-1';
                removeButton.innerHTML = '&times;';
                removeButton.setAttribute('aria-label', 'Remove image');
                removeButton.addEventListener('click', function () {
                    selectedImageFiles.splice(index, 1);
                    syncImageInputFiles();
                    renderImagePreviews();
                });

                previewWrap.appendChild(img);
                previewWrap.appendChild(removeButton);

                if (index === 0) {
                    const coverBadge = document.createElement('span');
                    coverBadge.className = 'badge bg-success position-absolute bottom-0 start-0 rounded-0';
                    coverBadge.style.fontSize = '.65rem';
                    coverBadge.textContent = 'Cover';
                    previewWrap.appendChild(coverBadge);
                }

                const meta = document.createElement('div');
                meta.className = 'small text-muted text-truncate mt-1';
                meta.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;

                column.appendChild(previewWrap);
                column.appendChild(meta);
                imagePreviewGrid.appendChild(column);
            });
        }

        function addSelectedImages(fileInput, clearAfter = false) {
            const newFiles = Array.from(fileInput.files || []);
            if (!newFiles.length) {
                return;
            }

            selectedImageFiles = selectedImageFiles.concat(newFiles).slice(0, 8);
            syncImageInputFiles();
            renderImagePreviews();

            if (clearAfter) {
                fileInput.value = '';
            }
        }

        imageInput?.addEventListener('change', function () {
            addSelectedImages(imageInput);
        });

        cameraInput?.addEventListener('change', function () {
            addSelectedImages(cameraInput, true);
        });
    });
</script>
@endpush
