<div class="flex flex-col items-center justify-center bg-gray-100 p-4">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <div x-data="{
        isDownloading: false,
        async downloadCard() {
            this.isDownloading = true;
    
            const card = document.getElementById('id-card-wrapper');
            if (!card) {
                alert('Elemen ID Card tidak ditemukan!');
                this.isDownloading = false;
                return;
            }
    
            try {
                console.log('Memulai proses render...');
    
                const canvas = await html2canvas(card, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    removeContainer: true,
                    onclone: (clonedDoc) => {
                        // Ambil semua elemen di dalam dokumen kloning
                        const all = clonedDoc.querySelectorAll('*');
                        
                        all.forEach(el => {
                            const style = window.getComputedStyle(el);

                            // 1. Perbaiki warna oklch (yang sering tidak terbaca html2canvas)
                            if (style.color.includes('oklch')) {
                                el.style.color = '#000000';
                            }
                            if (style.backgroundColor.includes('oklch')) {
                                el.style.backgroundColor = '#ffffff';
                            }
                            if (style.borderColor.includes('oklch')) {
                                el.style.borderColor = '#e5e7eb';
                            }

                            // 2. Perbaiki transform (agar posisi tidak geser saat render)
                            // Pastikan variabel menggunakan 'clonedDoc' atau 'el' yang sedang di-loop
                            if (style.transform && style.transform !== 'none') {
                                el.style.transform = 'none';
                            }
                        });
                    }
                });
    
    
                console.log('Render selesai, menyiapkan file...');
    
                const link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'ID-Card-{{ $record->name }}-{{ $record->back_number }}.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
    
            } catch (e) {
                console.error('Detail Error:', e);
                alert('Gagal: ' + e.message);
            } finally {
                this.isDownloading = false;
            }
    
        }
    }"     style="
        display: inline-block; 
    width: auto;           
    margin: 0 auto;  
        flex-direction:column;
        align-items:center;
        justify-content:center;
        width:100%;
    ">

        <div id="id-card-wrapper"
            style="
        width: 350px;
        height: 500px;
        border-radius: 20px;
        overflow: hidden;
        background-color: #ffffff;
        color: #1e293b;
        position: relative;
        border: 1px solid #e2e8f0;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        filter: none;
    ">



            {{-- HEADER --}}
            <div
                style="
            background-color: #800000; 
            height: 120px;
            padding: 20px;
            clip-path: polygon(0 0, 100% 0, 100% 70%, 75% 100%, 0 100%);
        ">
                <span style="color: #ffffff; font-weight: bold; font-size: 14px;">
                    {{ $record->team->name }}
                </span>

                {{-- LOGO BANTENG --}}
    <img src="{{ asset('logo-pdi.png') }}" 
         alt="Logo"
         style="
            position: absolute;
            top: 18px;
            right: 18px;
            width: 72px;
            height: 72px;
            object-fit: contain;
            z-index: 10;
         "
         crossorigin="anonymous">
            </div>

            {{-- PHOTO --}}
            <div
                style="
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        z-index: 20;
    ">
                <div
                    style="
            width: 150px;
            height: 190px;
            background-color: #f1f5f9;
            border: 5px solid #ffffff;
            border-radius: 8px;
            overflow: hidden;
        ">
                    @php
                        $gambar = $record->getFirstMedia('foto');
                    @endphp
                    @if ($gambar)
                        <img src="{{ route('media.show', $gambar) }}"
                            style="width: 100%; height: 100%; object-fit: cover; display:block;"
                            crossorigin="anonymous">
                    @endif
                </div>
            </div>


            {{-- CONTENT --}}
            <div style="padding: 180px 20px 20px 20px; text-align:center;">
                <h2 style="font-size: 22px; font-weight: 800; color: #000000;">
                    {{ $record->name }}
                </h2>
                 <p style="color: #800000; font-weight: 700; letter-spacing: 2px;">{{ $record->position }}</p>

                {{-- <div style="margin-top: 20px; border-top: 1px solid #cbd5e1; padding-top: 15px; text-align: left;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">NIK</span>
                        <span style="font-weight: 700;">{{ $record->nik }}</span>
                    </div>
                </div>
                <div style="display:flex; justify-content:space-between; align-items: center;">
                    <span style="color:#64748b; font-weight: 500;">NO. PUNGGUNG</span>
                    <span style="font-weight:900; font-size: 24px; color: #800000;">
                        {{ $record->back_number }}
                    </span>
                </div> --}}
            </div>

            {{-- FOOTER - Warna Maroon --}}
            <div
                style="
                    position:absolute;
                    bottom:0;
                    left:0;
                    right:0;
                    height: 50px;
                    background-color: #800000; /* Maroon */
                    clip-path: polygon(25% 0, 100% 0, 100% 100%, 0 100%, 0 40%);
                ">
            </div>
        </div>

        <div style="width:100%; margin-top:24px; padding:0 20px 30px 20px;">
    <button 
        @click="downloadCard()"
        :disabled="isDownloading"
        style="
            width:100%;
            padding:16px 20px;
            background-color:#6D9E51;
            color:#ffffff;
            font-weight:600;
            font-size:16px;
            border:none;
            border-radius:12px;
            cursor:pointer;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            transition:all 0.3s ease;
        "
        onmouseover="this.style.backgroundColor='#BCD9A2'"
        onmouseout="this.style.backgroundColor='#6D9E51'"
    >
        <span x-show="!isDownloading">Download ID Card (PNG)</span>
        <span x-show="isDownloading">Memproses...</span>
    </button>
</div>
    </div>
</div>
