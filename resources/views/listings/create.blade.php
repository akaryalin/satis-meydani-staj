<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>İlan Ver - Satış Meydanı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Sürükle bırak alanı üzerine gelince yanacak animasyon */
        .drag-active { background-color: #dbeafe !important; border-color: #2563eb !important; transform: scale(1.01); }
        .step-active .step-icon { background-color: #3B5999; color: white; border-color: white; }
        .step-completed .step-icon { background-color: #10b981; color: white; border-color: white; }
        .step-inactive .step-icon { background-color: #e2e8f0; color: #94a3b8; border-color: white; }
    </style>
</head>
<body class="bg-[#edf0f5] font-sans pb-10">

    {{-- ÜST BAR --}}
    <div style="background-color: #3B5999;" class="h-[60px] w-full flex items-center justify-between px-10 shadow">
        <a href="/" class="text-white font-black text-2xl no-underline tracking-tighter">satışmeydanı</a>
        <a href="/" class="text-white text-sm hover:underline font-bold"><i class="fas fa-arrow-left mr-1"></i> İptal Et ve Ana Sayfaya Dön</a>
    </div>

    <div class="max-w-4xl mx-auto mt-10 bg-white border border-[#d8dfea] rounded-xl p-8 shadow-sm">
        
        <h2 class="text-2xl font-black text-[#1d2a5b] mb-2">Ücretsiz İlan Ver</h2>
        <p class="text-sm text-gray-500 mb-8">Aracınızı veya ürününüzü binlerce kişiye ulaştırmak için aşağıdaki adımları tamamlayın.</p>

        {{-- 🚀 İLERLEME ÇUBUĞU (PROGRESS BAR) --}}
        <div class="relative flex justify-between items-center mb-10 px-4">
            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 z-0"></div>
            <div id="progress-line" class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-[#3B5999] z-0 transition-all duration-500 w-0"></div>
            
            <div class="step-indicator step-active relative z-10 flex flex-col items-center" id="indicator-1">
                <div class="step-icon w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm border-4 shadow-sm transition-colors duration-300">1</div>
                <span class="text-[11px] font-bold mt-2 uppercase tracking-wider text-[#3B5999]" id="text-1">Kategori</span>
            </div>
            
            <div class="step-indicator step-inactive relative z-10 flex flex-col items-center" id="indicator-2">
                <div class="step-icon w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm border-4 shadow-sm transition-colors duration-300">2</div>
                <span class="text-[11px] font-bold mt-2 uppercase tracking-wider text-gray-400" id="text-2">Bilgiler</span>
            </div>
            
            <div class="step-indicator step-inactive relative z-10 flex flex-col items-center" id="indicator-3">
                <div class="step-icon w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm border-4 shadow-sm transition-colors duration-300">3</div>
                <span class="text-[11px] font-bold mt-2 uppercase tracking-wider text-gray-400" id="text-3">Fotoğraflar</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <ul class="list-disc pl-4 text-sm font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data" id="listingForm">
            @csrf
            
            <div id="step-1" class="step-content block animate-[fadeIn_0.5s_ease-in-out]">
                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori Seçin <span class="text-red-500">*</span></label>
                    <select name="category_id" id="categorySelect" required class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] bg-gray-50 hover:bg-white transition shadow-sm">
                        <option value="" data-main="">Lütfen listeden bir alt kategori seçin...</option>
                        @foreach($categories as $mainCategory)
                            <optgroup label="{{ $mainCategory->icon }} {{ $mainCategory->name }}">
                                @foreach($mainCategory->subcategories as $sub)
                                    <option value="{{ $sub->id }}" data-main="{{ $mainCategory->name }}">
                                        -- {{ $sub->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- DİNAMİK ÖZELLİKLER KUTUSU --}}
                <div id="dynamicFieldsContainer"></div>

                {{-- MARKA & MODEL BÖLÜMÜ --}}
                <div class="mb-5 grid grid-cols-1 md:grid-cols-2 gap-4 bg-blue-50/50 p-5 rounded border border-blue-100 shadow-inner">
                    <div>
                        <label class="block text-sm font-bold text-[#1d2a5b] mb-1">Marka</label>
                        <select name="details[Marka]" id="brandSelect" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] bg-gray-100" disabled>
                            <option value="">Önce Kategori Seçin...</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#1d2a5b] mb-1">Model</label>
                        <select name="details[Model]" id="modelSelect" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] bg-gray-100" disabled>
                            <option value="">Önce Marka Seçin...</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="step-2" class="step-content hidden animate-[fadeIn_0.5s_ease-in-out]">
                {{-- İLAN BAŞLIĞI --}}
                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2">İlan Başlığı <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="draftTitle" required placeholder="Örn: Sahibinden Temiz ve Sorunsuz" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] shadow-sm">
                </div>

                {{-- FİYAT VE DİNAMİK KONUM --}}
                <div class="mb-5 flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Fiyat (TL) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" id="draftPrice" required placeholder="Örn: 1500" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] shadow-sm">
                    </div>
                    
                    <div class="w-full md:w-3/4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Konum (İl, İlçe, Mahalle) <span class="text-red-500">*</span></label>
                        <div class="flex gap-2">
                            <select id="ilSelect" class="w-1/3 border border-gray-300 p-3 rounded bg-white focus:outline-none focus:border-[#3B5999] shadow-sm">
                                <option value="">İl Seçin...</option>
                            </select>
                            <select id="ilceSelect" class="w-1/3 border border-gray-300 p-3 rounded bg-gray-100 focus:outline-none focus:border-[#3B5999] shadow-sm" disabled>
                                <option value="">Önce İl Seçin</option>
                            </select>
                            <input type="text" id="mahalleInput" class="w-1/3 border border-gray-300 p-3 rounded focus:outline-none focus:border-[#3B5999] shadow-sm" placeholder="Mahalle yazın...">
                        </div>
                        <input type="hidden" name="location" id="locationInput" required>
                    </div>
                </div>

                {{-- AÇIKLAMA (YAPAY ZEKA ENTEGRELİ + TÜYO KUTUSU) --}}
                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2">İlan Açıklaması <span class="text-red-500">*</span></label>
                    
                    {{-- YENİ: YAPAY ZEKAYA TÜYO ALANI --}}
                    <div class="bg-purple-50 p-3 rounded-lg border border-purple-200 mb-3 shadow-sm">
                        <label class="block text-xs font-bold text-purple-800 uppercase mb-2">🤖 Yapay Zekaya Tüyo Ver (İsteğe Bağlı)</label>
                        <div class="flex flex-col md:flex-row gap-2">
                            <input type="text" id="aiHints" placeholder="Örn: Hatasız, tramer yok, pazarlık payı var, acil..." class="flex-1 text-sm p-2.5 border border-purple-200 rounded focus:outline-none focus:border-purple-500 bg-white">
                            
                            <button type="button" id="btnAiWizard" class="group flex justify-center items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-xs font-black py-2.5 px-4 rounded transition-all whitespace-nowrap shadow">
                                <span class="group-hover:animate-spin">✨</span> 
                                <span>AI ile Yazdır</span>
                                <svg id="aiLoading" class="animate-spin h-3 w-3 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <textarea id="draftDesc" name="description" rows="6" class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:border-[#3b5998] text-sm resize-none" placeholder="İlan detaylarını buraya girin veya yapay zekadan yardım alın..." required></textarea>
                </div>
            </div>

            <div id="step-3" class="step-content hidden animate-[fadeIn_0.5s_ease-in-out]">
                <div class="mb-8">
                    <label class="block text-[#1d2a5b] text-base font-bold mb-2">📸 İlan Fotoğrafları</label>
                    
                    <div id="drop-zone" class="w-full p-10 border-2 border-dashed border-[#3B5999] rounded-xl bg-blue-50/50 text-center cursor-pointer transition-all duration-200 hover:bg-blue-50" onclick="document.getElementById('hidden-file-input').click()">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-3xl text-blue-500 mx-auto mb-4 shadow-sm"><i class="fas fa-cloud-upload-alt"></i></div>
                        <span class="block text-[#1d2a5b] text-lg font-bold mb-1">Fotoğrafları Buraya Sürükleyin</span>
                        <span class="block text-sm text-gray-500 mb-2">veya bilgisayarınızdan seçmek için tıklayın.</span>
                        <span class="inline-block bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold mt-2">Maksimum 10 Fotoğraf</span>
                    </div>

                    <input type="file" id="hidden-file-input" multiple accept="image/jpeg, image/png, image/jpg" class="hidden" onchange="handleFiles(this.files)">
                    <input type="file" name="images[]" id="real-image-input" multiple class="hidden">
                    
                    <div id="image-preview" class="flex flex-wrap gap-3 mt-4 min-h-[120px] p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div class="text-gray-400 text-sm w-full text-center mt-8 font-medium" id="empty-text">Henüz fotoğraf seçilmedi. İlk seçilen kapak fotoğrafı olur.</div>
                    </div>
                </div>
                
                {{-- TASLAK BİLDİRİM ALANI --}}
                <div id="autoSaveStatus" class="text-xs text-gray-500 font-bold text-center mb-4 h-5 transition-all"></div>
            </div>

            <div class="mt-8 flex justify-between border-t border-gray-200 pt-6">
                <button type="button" id="btnPrev" class="hidden bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg transition-colors" onclick="changeStep(-1)">
                    <i class="fas fa-arrow-left mr-2"></i> Geri Dön
                </button>
                
                <button type="button" id="btnNext" class="bg-[#3B5999] hover:bg-[#2d4373] text-white font-bold py-3 px-8 rounded-lg shadow-md transition-colors ml-auto flex items-center" onclick="changeStep(1)">
                    Sonraki Adım <i class="fas fa-arrow-right ml-2"></i>
                </button>

                <button type="submit" id="btnSubmit" class="hidden bg-[#ffe838] hover:bg-[#ffd600] text-black font-black py-3 px-10 rounded-lg shadow-md transition-transform hover:scale-105 border border-[#dcb808] ml-auto">
                    <i class="fas fa-rocket mr-2"></i> İlanı Yayına Al
                </button>
            </div>
            
        </form>
    </div>

    {{-- SİHİRLİ JAVASCRIPT KODLARI --}}
    <script>
        /* =======================================================
           🚀 AŞAMALI FORM (PROGRESS BAR) KONTROL MOTORU
           ======================================================= */
        let currentStep = 1;
        const totalSteps = 3;

        function changeStep(direction) {
            const stepContainer = document.getElementById('step-' + currentStep);
            
            if (direction === 1) {
                const inputs = stepContainer.querySelectorAll('[required]');
                let isValid = true;
                
                for (let i = 0; i < inputs.length; i++) {
                    if (!inputs[i].checkValidity()) {
                        inputs[i].reportValidity();
                        isValid = false;
                        break;
                    }
                }
                if (!isValid) return; 
            }

            currentStep += direction;
            updateFormUI();
        }

        function updateFormUI() {
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById('step-' + i).classList.add('hidden');
                document.getElementById('step-' + i).classList.remove('block');
                
                const indicator = document.getElementById('indicator-' + i);
                const text = document.getElementById('text-' + i);
                
                if (i < currentStep) {
                    indicator.className = "step-indicator step-completed relative z-10 flex flex-col items-center";
                    indicator.querySelector('.step-icon').innerHTML = '<i class="fas fa-check"></i>';
                    text.className = "text-[11px] font-bold mt-2 uppercase tracking-wider text-emerald-500";
                } else if (i === currentStep) {
                    indicator.className = "step-indicator step-active relative z-10 flex flex-col items-center";
                    indicator.querySelector('.step-icon').innerHTML = i;
                    text.className = "text-[11px] font-bold mt-2 uppercase tracking-wider text-[#3B5999]";
                } else {
                    indicator.className = "step-indicator step-inactive relative z-10 flex flex-col items-center";
                    indicator.querySelector('.step-icon').innerHTML = i;
                    text.className = "text-[11px] font-bold mt-2 uppercase tracking-wider text-gray-400";
                }
            }

            document.getElementById('step-' + currentStep).classList.remove('hidden');
            document.getElementById('step-' + currentStep).classList.add('block');

            const progressLine = document.getElementById('progress-line');
            if(currentStep === 1) progressLine.style.width = '0%';
            if(currentStep === 2) progressLine.style.width = '50%';
            if(currentStep === 3) progressLine.style.width = '100%';

            document.getElementById('btnPrev').style.display = currentStep === 1 ? 'none' : 'block';
            
            if (currentStep === totalSteps) {
                document.getElementById('btnNext').classList.add('hidden');
                document.getElementById('btnSubmit').classList.remove('hidden');
            } else {
                document.getElementById('btnNext').classList.remove('hidden');
                document.getElementById('btnSubmit').classList.add('hidden');
            }
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }


        /* =======================================================
           🚀 1. KATEGORİYE GÖRE DİNAMİK ÖZELLİKLER & MARKALAR
           ======================================================= */
        document.getElementById('categorySelect').addEventListener('change', function() {
            var categoryId = this.value; 
            var container = document.getElementById('dynamicFieldsContainer');
            let brandSelect = document.getElementById('brandSelect');
            let modelSelect = document.getElementById('modelSelect');
            
            container.innerHTML = '<div class="text-center text-[#3b5998] font-bold py-4 animate-pulse">⚙️ Kategoriye özel özellikler yükleniyor...</div>';
            
            brandSelect.innerHTML = '<option value="">⚙️ Markalar Yükleniyor...</option>';
            brandSelect.disabled = true;
            brandSelect.classList.add('bg-gray-100'); brandSelect.classList.remove('bg-white');
            
            modelSelect.innerHTML = '<option value="">Önce Marka Seçin...</option>';
            modelSelect.disabled = true;
            modelSelect.classList.add('bg-gray-100'); modelSelect.classList.remove('bg-white');

            if (!categoryId) {
                container.innerHTML = '';
                brandSelect.innerHTML = '<option value="">Önce Kategori Seçin...</option>';
                return;
            }

            fetch('/api/categories/' + categoryId + '/features')
                .then(response => response.json())
                .then(features => {
                    if (features.length === 0) {
                        container.innerHTML = '';
                    } else {
                        var html = '<div class="mb-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-white p-5 rounded border border-blue-100 shadow-sm">';
                        html += '<div class="col-span-full"><h3 class="text-[#1d2a5b] font-bold border-b border-blue-50 pb-2 mb-2 text-sm uppercase tracking-wider">Kategoriye Özel Detaylar</h3></div>';
                        
                        features.forEach(function(feature) {
                            html += '<div>';
                            let requiredStar = feature.is_required ? ' <span class="text-red-500">*</span>' : '';
                            html += '<label class="block text-xs font-bold text-[#1d2a5b] mb-1">' + feature.name + requiredStar + '</label>';
                            
                            let options = [];
                            if(feature.options) {
                                try { options = typeof feature.options === 'string' ? JSON.parse(feature.options) : feature.options; } catch(e) {}
                            }

                            let isRequired = feature.is_required ? 'required' : '';
                            
                            if (feature.type === 'select' && options.length > 0) {
                                html += '<select name="features[' + feature.id + ']" class="w-full border border-gray-300 p-2.5 rounded bg-white focus:border-[#3B5999] focus:outline-none shadow-sm" ' + isRequired + '>';
                                html += '<option value="">Seçiniz...</option>';
                                options.forEach(function(opt) { html += '<option value="' + opt + '">' + opt + '</option>'; });
                                html += '</select>';
                            } else if (feature.type === 'number') {
                                html += '<input type="number" name="features[' + feature.id + ']" class="w-full border border-gray-300 p-2.5 rounded focus:border-[#3B5999] focus:outline-none shadow-sm" placeholder="Sayı girin..." ' + isRequired + '>';
                            } else {
                                html += '<input type="text" name="features[' + feature.id + ']" class="w-full border border-gray-300 p-2.5 rounded focus:border-[#3B5999] focus:outline-none shadow-sm" placeholder="Yazın..." ' + isRequired + '>';
                            }
                            html += '</div>';
                        });
                        html += '</div>';
                        container.innerHTML = html; 
                    }
                })
                .catch(err => { console.error('Hata:', err); container.innerHTML = ''; });

            fetch('/api/categories/' + categoryId + '/brands')
                .then(response => response.json())
                .then(brands => {
                    brandSelect.innerHTML = '<option value="">Marka Seçin...</option>';
                    if(brands.length === 0) {
                        brandSelect.innerHTML = '<option value="">Bu kategoriye ait marka bulunamadı.</option>';
                    } else {
                        brands.forEach(brand => {
                            brandSelect.innerHTML += '<option value="' + brand.name + '" data-id="' + brand.id + '">' + brand.name + '</option>';
                        });
                        brandSelect.disabled = false;
                        brandSelect.classList.remove('bg-gray-100'); brandSelect.classList.add('bg-white');
                    }
                })
                .catch(err => console.error("Marka çekme hatası: ", err));
        });

        /* =======================================================
           🚀 2. MARKA SEÇİLİNCE MODELLERİ GETİREN RADAR 
           ======================================================= */
        document.getElementById('brandSelect').addEventListener('change', function() {
            let modelSelect = document.getElementById('modelSelect');
            let selectedOption = this.options[this.selectedIndex];
            let brandId = selectedOption.getAttribute('data-id');

            if (!brandId) {
                modelSelect.innerHTML = '<option value="">Önce Marka Seçin...</option>';
                modelSelect.disabled = true;
                modelSelect.classList.add('bg-gray-100'); modelSelect.classList.remove('bg-white');
                return;
            }

            modelSelect.disabled = false;
            modelSelect.classList.remove('bg-gray-100'); modelSelect.classList.add('bg-white');
            modelSelect.innerHTML = '<option value="">⚙️ Modeller Yükleniyor...</option>';

            fetch('/api/brands/' + brandId + '/models')
                .then(response => response.json())
                .then(models => {
                    modelSelect.innerHTML = '<option value="">Model Seçiniz...</option>';
                    if(models.length === 0) {
                        modelSelect.innerHTML = '<option value="">Model bulunamadı.</option>';
                    } else {
                        models.forEach(model => {
                            modelSelect.innerHTML += '<option value="' + model.name + '">' + model.name + '</option>';
                        });
                    }
                })
                .catch(err => {
                    console.error('Model çekme hatası:', err);
                    modelSelect.innerHTML = '<option value="">Hata oluştu!</option>';
                });
        });

        /* =======================================================
           🚀 3. TÜRKİYE İL VE İLÇE API SİSTEMİ 
           ======================================================= */
        fetch('https://turkiyeapi.dev/api/v1/provinces')
            .then(res => res.json())
            .then(result => {
                let data = result.data;
                data.sort((a, b) => a.name.localeCompare(b.name, 'tr'));
                const ilSelect = document.getElementById('ilSelect');
                
                data.forEach(item => {
                    let option = document.createElement('option');
                    option.value = item.name; option.textContent = item.name;
                    ilSelect.appendChild(option);
                });

                document.getElementById('ilSelect').addEventListener('change', function() {
                    const ilceSelect = document.getElementById('ilceSelect');
                    ilceSelect.innerHTML = '<option value="">İlçe Seçin...</option>';
                    if(this.value) {
                        const secilenIl = data.find(i => i.name === this.value);
                        let ilceler = secilenIl.districts.sort((a, b) => a.name.localeCompare(b.name, 'tr'));
                        ilceler.forEach(ilce => {
                            let option = document.createElement('option');
                            option.value = ilce.name; option.textContent = ilce.name;
                            ilceSelect.appendChild(option);
                        });
                        ilceSelect.disabled = false; ilceSelect.classList.remove('bg-gray-100'); ilceSelect.classList.add('bg-white');
                    } else {
                        ilceSelect.disabled = true; ilceSelect.classList.add('bg-gray-100'); ilceSelect.classList.remove('bg-white');
                    }
                    updateLocation();
                });

                document.getElementById('ilceSelect').addEventListener('change', updateLocation);
                document.getElementById('mahalleInput').addEventListener('input', updateLocation);

                function updateLocation() {
                    let il = document.getElementById('ilSelect').value;
                    let ilce = document.getElementById('ilceSelect').value;
                    let mahalle = document.getElementById('mahalleInput').value.trim();
                    document.getElementById('locationInput').value = (il && ilce) ? il + ", " + ilce + (mahalle ? ", " + mahalle + " Mah." : "") : "";
                }
            });

        /* =======================================================
           🚀 4. SÜRÜKLE BIRAK VE HAFIZALI FOTOĞRAF MOTORU 
           ======================================================= */
        const dataTransfer = new DataTransfer();
        const dropZone = document.getElementById('drop-zone');

        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('drag-active'); });
        dropZone.addEventListener('dragleave', (e) => { e.preventDefault(); dropZone.classList.remove('drag-active'); });
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('drag-active');
            handleFiles(e.dataTransfer.files); 
        });

        function handleFiles(files) {
            for (let i = 0; i < files.length; i++) {
                if (dataTransfer.items.length < 10) {
                    if(files[i].type.startsWith('image/')) {
                        dataTransfer.items.add(files[i]);
                    } else {
                        alert('Lütfen sadece resim dosyası yükleyin!');
                    }
                } else {
                    alert('En fazla 10 fotoğraf yükleyebilirsiniz!');
                    break;
                }
            }
            document.getElementById('hidden-file-input').value = ""; 
            updateGallery();
        }

        function removeImage(index) {
            dataTransfer.items.remove(index);
            updateGallery();
        }

        function updateGallery() {
            document.getElementById('real-image-input').files = dataTransfer.files;
            let preview = document.getElementById('image-preview');
            let emptyText = document.getElementById('empty-text');
            
            preview.querySelectorAll('.photo-container').forEach(e => e.remove());

            if(dataTransfer.items.length > 0) {
                emptyText.classList.add('hidden'); 
                Array.from(dataTransfer.files).forEach((file, index) => {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        let div = document.createElement('div');
                        div.className = 'photo-container relative w-24 h-24 border border-[#d8dfea] rounded-lg shadow-sm bg-white overflow-hidden group';
                        div.innerHTML = `
                            <img src="${e.target.result}" class="w-full h-full object-cover rounded-md group-hover:scale-110 transition-transform">
                            <div class="absolute top-0 left-0 bg-blue-600 bg-opacity-90 text-white text-[10px] px-2 py-0.5 rounded-br-lg font-bold ${index === 0 ? '' : 'hidden'}">Kapak</div>
                            <button type="button" onclick="removeImage(${index})" class="absolute top-1 right-1 w-6 h-6 bg-red-500 bg-opacity-90 text-white rounded-full text-xs font-bold hover:bg-red-700 flex items-center justify-center transition shadow"><i class="fas fa-times"></i></button>
                        `;
                        preview.appendChild(div);
                    }
                    reader.readAsDataURL(file);
                });
            } else {
                emptyText.classList.remove('hidden'); 
            }
        }

        /* =======================================================
           🚀 5. OTOMATİK TASLAK (AUTO-SAVE) MOTORU 
           ======================================================= */
        const draftKey = 'ilan_taslak_verisi';
        const statusBox = document.getElementById('autoSaveStatus');
        
        const textInputs = [
            document.getElementById('draftTitle'),
            document.getElementById('draftPrice'),
            document.getElementById('draftDesc'),
            document.getElementById('mahalleInput')
        ];

        function loadDraft() {
            const savedData = localStorage.getItem(draftKey);
            if(savedData) {
                const data = JSON.parse(savedData);
                let restored = false;

                if(data.title) { document.getElementById('draftTitle').value = data.title; restored = true; }
                if(data.price) { document.getElementById('draftPrice').value = data.price; restored = true; }
                if(data.desc) { document.getElementById('draftDesc').value = data.desc; restored = true; }
                if(data.mahalle) { document.getElementById('mahalleInput').value = data.mahalle; restored = true; }

                if(restored) {
                    statusBox.innerHTML = '<span class="text-emerald-600"><i class="fas fa-cloud-download-alt mr-1"></i> Kaldığınız yerden devam ediyorsunuz. Taslak geri yüklendi.</span>';
                    setTimeout(() => statusBox.innerHTML = '', 5000); 
                }
            }
        }

        function saveDraft() {
            const data = {
                title: document.getElementById('draftTitle').value,
                price: document.getElementById('draftPrice').value,
                desc: document.getElementById('draftDesc').value,
                mahalle: document.getElementById('mahalleInput').value
            };
            localStorage.setItem(draftKey, JSON.stringify(data));
            
            const now = new Date();
            const time = String(now.getHours()).padStart(2, '0') + ":" + String(now.getMinutes()).padStart(2, '0');
            statusBox.innerHTML = `<i class="fas fa-save mr-1"></i> Taslak kaydedildi (${time})`;
        }

        textInputs.forEach(input => {
            if(input) { input.addEventListener('input', saveDraft); }
        });

        document.getElementById('listingForm').addEventListener('submit', function() {
            localStorage.removeItem(draftKey);
        });

        document.addEventListener("DOMContentLoaded", function() {
            loadDraft();

            /* =======================================================
               🚀 6. YAPAY ZEKA İLAN AÇIKLAMA SİHİRBAZI 
               ======================================================= */
            const btnAi = document.getElementById('btnAiWizard');
            const spinner = document.getElementById('aiLoading');
            const descField = document.getElementById('draftDesc'); 

            if(btnAi && descField) {
                btnAi.addEventListener('click', function() {
                    
                    btnAi.disabled = true;
                    btnAi.classList.add('opacity-75', 'cursor-not-allowed');
                    spinner.classList.remove('hidden');

                    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                    const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

                    if(!token) {
                        alert("Güvenlik token'ı bulunamadı! Sayfanın en üstünde csrf-token meta etiketi olmalıdır.");
                        btnAi.disabled = false;
                        btnAi.classList.remove('opacity-75', 'cursor-not-allowed');
                        spinner.classList.add('hidden');
                        return;
                    }

                    // Kullanıcının verilerini topluyoruz
                    const ilanBasligi = document.getElementById('draftTitle').value || 'Yeni İlan';
                    const ilanTuyolari = document.getElementById('aiHints') ? document.getElementById('aiHints').value : '';
                    
                    // YENİ: Formdan seçilen Marka ve Modeli de alıyoruz
                    const secilenMarka = document.getElementById('brandSelect') ? document.getElementById('brandSelect').value : '';
                    const secilenModel = document.getElementById('modelSelect') ? document.getElementById('modelSelect').value : '';

                    fetch("{{ route('ai.generate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ 
                            action: "generate",
                            title: ilanBasligi,
                            hints: ilanTuyolari,
                            brand: secilenMarka,    // YENİ: Markayı gönder
                            model: secilenModel     // YENİ: Modeli gönder
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            descField.value = data.description;
                            descField.dispatchEvent(new Event('input')); // Auto-Save tetikleyici
                        } else {
                            alert("Yapay zeka metni oluşturamadı, bir sorun oluştu.");
                        }
                    })
                    .catch(error => console.error("Hata:", error))
                    .finally(() => {
                        btnAi.disabled = false;
                        btnAi.classList.remove('opacity-75', 'cursor-not-allowed');
                        spinner.classList.add('hidden');
                    });
                });
            }
        });
    </script>
    <button id="chatbotToggle" class="fixed bottom-6 right-6 w-14 h-14 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:scale-110 transition-transform z-50">
    <i class="fas fa-comment-dots text-2xl"></i>
</button>

<div id="chatbotWindow" class="fixed bottom-24 right-6 w-80 md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 hidden flex flex-col z-50 overflow-hidden" style="height: 500px;">
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-4 text-white flex justify-between items-center shadow-md">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-black">SM</div>
            <div>
                <h3 class="font-bold text-sm">Akıllı Asistan</h3>
                <span class="text-[10px] text-blue-100 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-400"></span> Çevrimiçi</span>
            </div>
        </div>
        <button id="chatbotClose" class="text-white hover:text-gray-200"><i class="fas fa-times"></i></button>
    </div>

    <div id="chatMessages" class="flex-1 p-4 overflow-y-auto bg-gray-50 flex flex-col gap-3 text-sm">
        <div class="bg-white p-3 rounded-tr-xl rounded-bl-xl rounded-br-xl shadow-sm border border-gray-100 self-start max-w-[85%] text-gray-700">
            Merhaba! Ben Satış Meydanı Akıllı Asistanı 👋 <br><br> Size en hızlı şekilde yardımcı olabilmem için lütfen aşağıdan bir konu seçin:
        </div>
    </div>

    <div id="chatTyping" class="px-4 pb-2 hidden">
        <div class="bg-gray-200 text-gray-500 text-xs px-3 py-1.5 rounded-full inline-block animate-pulse">
            Asistan yazıyor...
        </div>
    </div>

    <div id="chatOptions" class="p-3 bg-white border-t border-gray-100 flex flex-col gap-2">
        <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="İlan Verme ve Düzenleme İşlemleri">📝 İlan Verme ve Düzenleme</button>
        <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="Üyelik ve Hesap İşlemleri">🔐 Üyelik ve Hesap İşlemleri</button>
        <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="Güvenli Alışveriş ve Şikayet">🛡️ Güvenli Alışveriş ve Şikayet</button>
        <button class="chat-option-btn bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-left text-xs font-bold p-2.5 rounded transition border border-gray-200" data-topic="İlanımı Nasıl Daha Hızlı Satarım?">🚀 İlanımı Nasıl Hızlı Satarım?</button>
        
        <button id="liveSupportBtn" class="hidden mt-2 bg-gradient-to-r from-red-500 to-orange-500 text-white text-center text-xs font-black p-2.5 rounded shadow-sm hover:scale-[1.02] transition-transform">
            👤 Müşteri Temsilcisine Bağlan
        </button>
    </div>
</div>

</body>
</html>