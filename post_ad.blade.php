@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('post-ad.css') }}?v={{ time() }}">
@endpush

@section('content')
    <main class="container">
        <div class="form-container">
            <div class="form-card">
                <h2 style="font-size: 2rem; margin-bottom: 1rem;">Post Your Car</h2>
                <p style="color: #9ca3af; margin-bottom: 2rem;">Add details to reach genuine buyers across Pakistan.</p>

                <form class="ad-form" method="POST" action="{{ route('ads.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">

                        <div class="form-section span-2">
                            <div class="section-title">Basic Details</div>
                            <div class="section-subtitle">Tell buyers what you’re selling.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ad Title *</label>
                            <input type="text" class="form-input" name="title" required placeholder="e.g. Toyota Corolla GLi 2020">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Price (PKR) *</label>
                            <input type="number" class="form-input" name="price" required placeholder="e.g. 4500000">
                        </div>

                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="hidden" name="city" id="city-input" required>
                            <div class="custom-dropdown" id="city-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('city-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select City</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-search">
                                        <input type="text" placeholder="Search city..." onkeyup="filterOptions('city-dropdown', this.value)">
                                    </div>
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Lahore', 'Lahore', this)">Lahore</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Karachi', 'Karachi', this)">Karachi</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Islamabad', 'Islamabad', this)">Islamabad</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Rawalpindi', 'Rawalpindi', this)">Rawalpindi</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Faisalabad', 'Faisalabad', this)">Faisalabad</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Peshawar', 'Peshawar', this)">Peshawar</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Multan', 'Multan', this)">Multan</div>
                                        <div class="custom-option" onclick="selectOption('city-dropdown', 'Other', 'Other', this)">Other</div>
                                    </div>
                                </div>
                            </div>
                            <input type="text" name="city_other" id="city-other" class="form-input" placeholder="Specify City" style="display: none; margin-top: 10px;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Brand *</label>
                            <input type="hidden" name="brand" id="brand-input" required>
                            <div class="custom-dropdown" id="brand-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('brand-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Brand</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-search">
                                        <input type="text" placeholder="Search brand..." onkeyup="filterOptions('brand-dropdown', this.value)">
                                    </div>
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Toyota', 'Toyota', this)">Toyota</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Honda', 'Honda', this)">Honda</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Suzuki', 'Suzuki', this)">Suzuki</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Kia', 'Kia', this)">Kia</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Hyundai', 'Hyundai', this)">Hyundai</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Changan', 'Changan', this)">Changan</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'MG', 'MG', this)">MG</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Audi', 'Audi', this)">Audi</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'BMW', 'BMW', this)">BMW</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Mercedes', 'Mercedes', this)">Mercedes</div>
                                        <div class="custom-option" onclick="selectOption('brand-dropdown', 'Other', 'Other', this)">Other</div>
                                    </div>
                                </div>
                            </div>
                            <input type="text" name="brand_other" id="brand-other" class="form-input" placeholder="Specify Brand" style="display: none; margin-top: 10px;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Model *</label>
                            <input type="text" class="form-input" name="model" required placeholder="e.g. Corolla, Civic, City">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Year *</label>
                            <input type="hidden" name="year" id="year-input" required>
                            <div class="custom-dropdown" id="year-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('year-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Year</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        @for($i = date('Y'); $i >= 1990; $i--)
                                            <div class="custom-option" onclick="selectOption('year-dropdown', '{{ $i }}', '{{ $i }}', this)">{{ $i }}</div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section span-2" style="margin-top: 0.5rem;">
                            <div class="section-title">Car Specifications</div>
                            <div class="section-subtitle">Help buyers compare and trust your listing.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mileage (KM) *</label>
                            <input type="number" class="form-input" name="mileage" required placeholder="e.g. 50000">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fuel Type *</label>
                            <input type="hidden" name="fuel_type" id="fuel-input" required>
                            <div class="custom-dropdown" id="fuel-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('fuel-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Fuel</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('fuel-dropdown', 'Petrol', 'Petrol', this)">Petrol</div>
                                        <div class="custom-option" onclick="selectOption('fuel-dropdown', 'Diesel', 'Diesel', this)">Diesel</div>
                                        <div class="custom-option" onclick="selectOption('fuel-dropdown', 'Hybrid', 'Hybrid', this)">Hybrid</div>
                                        <div class="custom-option" onclick="selectOption('fuel-dropdown', 'Electric', 'Electric', this)">Electric</div>
                                        <div class="custom-option" onclick="selectOption('fuel-dropdown', 'CNG', 'CNG', this)">CNG</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Transmission *</label>
                            <input type="hidden" name="transmission" id="transmission-input" required>
                            <div class="custom-dropdown" id="transmission-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('transmission-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Transmission</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('transmission-dropdown', 'Automatic', 'Automatic', this)">Automatic</div>
                                        <div class="custom-option" onclick="selectOption('transmission-dropdown', 'Manual', 'Manual', this)">Manual</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Body Type</label>
                            <input type="hidden" name="body_type" id="body-input" required>
                            <div class="custom-dropdown" id="body-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('body-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Body Type</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Sedan', 'Sedan', this)">Sedan</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Hatchback', 'Hatchback', this)">Hatchback</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'SUV', 'SUV', this)">SUV</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Crossover', 'Crossover', this)">Crossover</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Minivan', 'Minivan', this)">Minivan</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Double Cabin', 'Double Cabin', this)">Double Cabin</div>
                                        <div class="custom-option" onclick="selectOption('body-dropdown', 'Van', 'Van', this)">Van</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Engine Capacity (cc)</label>
                            <input type="number" class="form-input" name="engine_capacity" placeholder="e.g. 1300" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Assembly</label>
                            <input type="hidden" name="assembly" id="assembly-input" required>
                            <div class="custom-dropdown" id="assembly-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('assembly-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Assembly</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('assembly-dropdown', 'Local', 'Local', this)">Local</div>
                                        <div class="custom-option" onclick="selectOption('assembly-dropdown', 'Imported', 'Imported', this)">Imported</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Registered In</label>
                            <input type="hidden" name="registered_in" id="registered-input" required>
                            <div class="custom-dropdown" id="registered-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('registered-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Region</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Unregistered', 'Unregistered', this)">Unregistered</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Lahore', 'Lahore', this)">Lahore</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Karachi', 'Karachi', this)">Karachi</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Islamabad', 'Islamabad', this)">Islamabad</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Punjab', 'Punjab', this)">Punjab</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Sindh', 'Sindh', this)">Sindh</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'KPK', 'KPK', this)">KPK</div>
                                        <div class="custom-option" onclick="selectOption('registered-dropdown', 'Federal', 'Federal', this)">Federal</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Car Color</label>
                            <input type="hidden" name="color" id="color-input" required>
                            <div class="custom-dropdown" id="color-dropdown" style="width: 100%;">
                                <div class="custom-dropdown-trigger pro-input" onclick="toggleDropdown('color-dropdown')">
                                    <span class="selected-text" style="color: #9ca3af;">Select Color</span>
                                    <span class="arrow">▼</span>
                                </div>
                                <div class="custom-dropdown-options">
                                    <div class="custom-dropdown-list">
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'White', 'White', this)">White</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Black', 'Black', this)">Black</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Silver', 'Silver', this)">Silver</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Grey', 'Grey', this)">Grey</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Blue', 'Blue', this)">Blue</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Red', 'Red', this)">Red</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Gold', 'Gold', this)">Gold</div>
                                        <div class="custom-option" onclick="selectOption('color-dropdown', 'Other', 'Other', this)">Other</div>
                                    </div>
                                </div>
                            </div>
                            <input type="text" name="color_other" id="color-other" class="form-input" placeholder="Specify Color" style="display: none; margin-top: 10px;">
                        </div>

                        <div class="form-section span-2" style="margin-top: 0.5rem;">
                            <div class="section-title">Seller Contact</div>
                            <div class="section-subtitle">Your details for serious buyers.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Seller Name *</label>
                            <input type="text" class="form-input" name="seller_name" required placeholder="Enter your name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-input" name="email" required placeholder="your.email@example.com">
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-input" name="phone" required placeholder="03001234567">
                        </div>

                        <div class="form-section span-2" style="margin-top: 0.5rem;">
                            <div class="section-title">Description</div>
                            <div class="section-subtitle">Condition, features, maintenance, anything buyers should know.</div>
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label">Description *</label>
                            <textarea class="form-textarea" name="description" required rows="5" placeholder="Describe your car (condition, features, maintenance history, etc.)"></textarea>
                        </div>

                        <div class="form-section span-2" style="margin-top: 0.5rem;">
                            <div class="section-title">Photos</div>
                            <div class="section-subtitle">Upload clear photos for faster selling.</div>
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label" style="display: flex; justify-content: space-between;">
                                <span>Car Photos</span>
                                <span style="font-weight: 500; color: #38bdf8;">High quality = faster selling</span>
                            </label>
                            
                            <div class="file-upload-container">
                                <div class="file-upload-trigger" id="drop-zone" onclick="document.getElementById('file-input').click()">
                                    <input type="file" class="file-input-hidden" name="images[]" id="file-input" accept="image/*" multiple style="display: none;" onchange="handleFileSelect(this)">
                                    <div class="upload-row">
                                        <div class="upload-row-left">
                                            <div class="upload-row-title">
                                                <svg class="upload-row-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                                <span>Choose photos</span>
                                            </div>
                                            <div class="upload-row-meta" id="upload-meta">PNG/JPG • Unlimited photos • Drag & Drop supported</div>
                                        </div>
                                        <div class="upload-row-action">Browse</div>
                                    </div>
                                </div>

                                <div class="upload-hint">First image will be the main cover photo.</div>
                                
                                <div class="image-preview-grid" id="image-preview-grid">
                                    <!-- Dynamic Previews Will Appear Here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('home') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-publish">Publish Ad</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        function handleFileSelect(input) {
            const grid = document.getElementById('image-preview-grid');
            const metaEl = document.getElementById('upload-meta');

            // Clear previous previews
            grid.innerHTML = ''; 
            
            if (input.files) {
                const files = Array.from(input.files);

                // Update meta text
                if (metaEl) {
                    metaEl.textContent = `Selected ${files.length} photo${files.length === 1 ? '' : 's'} • Drag & Drop supported`;
                }

                // Process all files (unlimited)
                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const card = document.createElement('div');
                        card.className = 'preview-card';
                        card.innerHTML = `
                            <img src="${e.target.result}" class="preview-img">
                            <div class="preview-remove"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></div>
                        `;
                        grid.appendChild(card);
                    }
                    reader.readAsDataURL(file);
                });
            }
        }
        
        // Drag and Drop Logic
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const adForm = document.querySelector('form.ad-form');

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#38bdf8';
                dropZone.style.background = 'rgba(56, 189, 248, 0.1)';
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '';
                dropZone.style.background = '';
            }, false);
        });
        
        dropZone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files; // Standard assignment
            handleFileSelect(fileInput);
        });

        // No file limit - allow unlimited uploads
    </script>
    
    <script>
        // --- Custom Dropdown Logic (Reused) --- //

        function toggleDropdown(id) {
            // Close all other dropdowns
            document.querySelectorAll('.custom-dropdown-options').forEach(el => {
                if (el.parentElement.id !== id) {
                    el.style.display = 'none';
                    el.parentElement.querySelector('.custom-dropdown-trigger').classList.remove('active');
                    el.parentElement.style.zIndex = ''; // Reset z-index for others
                }
            });

            const dropdown = document.getElementById(id);
            const options = dropdown.querySelector('.custom-dropdown-options');
            const trigger = dropdown.querySelector('.custom-dropdown-trigger');

            if (options.style.display === 'block' || options.style.visibility === 'visible') {
                options.style.display = 'none';
                options.style.visibility = 'hidden';
                options.style.opacity = '0';
                trigger.classList.remove('active');
                dropdown.style.zIndex = ''; // Reset z-index on close
            } else {
                options.style.display = 'block';
                options.style.visibility = 'visible';
                options.style.opacity = '1';
                trigger.classList.add('active');
                dropdown.style.zIndex = '1001'; // Bring to front
                const searchInput = options.querySelector('input');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.value = ''; // Clear search when opening
                }
                
                // Show all options when opening (including "Other")
                dropdown.querySelectorAll('.custom-option').forEach(opt => {
                    opt.style.display = 'flex';
                    opt.style.visibility = 'visible';
                });
                
                // Restore selected state when reopening
                const selectedValue = dropdown.getAttribute('data-selected-value');
                if (selectedValue) {
                    dropdown.querySelectorAll('.custom-option').forEach(opt => {
                        opt.classList.remove('selected');
                        opt.style.background = '';
                        opt.style.color = '';
                        opt.style.fontWeight = '';
                        opt.style.boxShadow = '';
                        const onclickAttr = opt.getAttribute('onclick');
                        if (onclickAttr && onclickAttr.includes("'" + selectedValue + "'")) {
                            opt.classList.add('selected');
                            if (document.body.classList.contains('light-theme')) {
                                opt.style.background = 'linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, rgba(255, 255, 255, 0.6) 100%)';
                                opt.style.color = '#1e293b';
                            } else {
                                opt.style.background = 'linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, rgba(255, 255, 255, 0.4) 100%)';
                                opt.style.color = '#ffffff';
                            }
                            opt.style.fontWeight = '600';
                            opt.style.boxShadow = 'none';
                        }
                    });
                }
            }
        }

        function selectOption(dropdownId, value, text, element) {
            const dropdown = document.getElementById(dropdownId);
            const triggerText = dropdown.querySelector('.selected-text');
            const hiddenInput = document.getElementById(dropdownId.replace('-dropdown', '-input')) || dropdown.querySelector('input[type="hidden"]');
            
            // Handle "Other" Selection
            const otherInput = document.getElementById(dropdownId.replace('-dropdown', '-other'));
            
            triggerText.innerText = text;
            triggerText.style.color = '#fff';
            if (document.body.classList.contains('light-theme')) triggerText.style.color = '#0f172a';

            if (hiddenInput) hiddenInput.value = value;
            
            // Show/Hide "Specify Other" input
            if(otherInput) {
                if(value === 'Other' || value === 'Unregistered') {
                     if(value === 'Other') otherInput.style.display = 'block';
                     else otherInput.style.display = 'none';
                } else {
                    otherInput.style.display = 'none';
                }
            }

            // Remove selected class from all options
            dropdown.querySelectorAll('.custom-option').forEach(opt => {
                opt.classList.remove('selected');
                opt.style.background = '';
                opt.style.color = '';
            });
            
            // Add selected class to clicked option
            const selectedElement = element || (event && event.target);
            if (selectedElement) {
                selectedElement.classList.add('selected');
                // Force apply selected styles with visible gradient matching the design
                if (document.body.classList.contains('light-theme')) {
                    selectedElement.style.background = 'linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, rgba(255, 255, 255, 0.6) 100%)';
                    selectedElement.style.color = '#1e293b';
                } else {
                    selectedElement.style.background = 'linear-gradient(90deg, #60a5fa 0%, #818cf8 50%, rgba(255, 255, 255, 0.4) 100%)';
                    selectedElement.style.color = '#ffffff';
                }
                selectedElement.style.fontWeight = '600';
                selectedElement.style.boxShadow = 'none';
            }
            
            // Store selected value to restore on reopen
            dropdown.setAttribute('data-selected-value', value);

            toggleDropdown(dropdownId); // Close
        }

        function filterOptions(dropdownId, query) {
            const dropdown = document.getElementById(dropdownId);
            const options = dropdown.querySelectorAll('.custom-option');
            query = query.toLowerCase().trim();

            if (query === '') {
                // Show all options when search is empty
                options.forEach(option => {
                    option.style.display = 'flex';
                });
            } else {
                // Filter options based on search query
                options.forEach(option => {
                    const text = option.innerText.toLowerCase();
                    if (text.includes(query)) {
                        option.style.display = 'flex';
                    } else {
                        option.style.display = 'none';
                    }
                });
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.custom-dropdown')) {
                document.querySelectorAll('.custom-dropdown-options').forEach(el => {
                    el.style.display = 'none';
                    el.style.visibility = 'hidden';
                    el.style.opacity = '0';
                });
                document.querySelectorAll('.custom-dropdown-trigger').forEach(el => {
                    el.classList.remove('active');
                });
                document.querySelectorAll('.custom-dropdown').forEach(el => {
                    el.style.zIndex = ''; // Reset all z-indexes
                });
            }
        });

        // Initialize: Close all dropdowns on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.custom-dropdown-options').forEach(el => {
                el.style.display = 'none';
                el.style.visibility = 'hidden';
                el.style.opacity = '0';
            });
            document.querySelectorAll('.custom-dropdown-trigger').forEach(el => {
                el.classList.remove('active');
            });
            document.querySelectorAll('.custom-dropdown').forEach(el => {
                el.style.zIndex = '';
            });
        });

        // Also ensure dropdowns are closed immediately (before DOMContentLoaded)
        (function() {
            document.querySelectorAll('.custom-dropdown-options').forEach(el => {
                el.style.display = 'none';
                el.style.visibility = 'hidden';
                el.style.opacity = '0';
            });
            document.querySelectorAll('.custom-dropdown-trigger').forEach(el => {
                el.classList.remove('active');
            });
        })();
    </script>
@endpush