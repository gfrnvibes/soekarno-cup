@php
    $site = \App\Models\SiteSetting::current();
    $gambar = $record->getFirstMedia('foto') ?? $record->getFirstMedia('foto_formal');
    $teamName = $record->team?->name ?? '-';
    $backNumber = $record->back_number ?? '-';
    $fileSlug = \Illuminate\Support\Str::slug($record->name . '-' . $backNumber);
    $qrDataUri = $record->id ? \App\Services\QrCodeService::dataUri(\App\Services\QrCodeService::verifyUrl('player', (int) $record->id)) : null;
@endphp

<div class="flex flex-col items-center justify-center p-4" style="background-color: #18181b;">
    <div x-data="{
        isDownloading: false,
        async downloadCard() {
            this.isDownloading = true;
            const card = this.$refs.idCard;
            if (!card) {
                alert('Elemen ID Card tidak ditemukan!');
                this.isDownloading = false;
                return;
            }
            if (typeof html2canvas === 'undefined') {
                alert('Library html2canvas belum termuat. Silakan refresh halaman.');
                this.isDownloading = false;
                return;
            }
            try {
                const canvas = await html2canvas(card, {
                    scale: 3,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#09090b',
                    logging: false,
                    onclone: (clonedDoc) => {
                        clonedDoc.querySelectorAll('link[rel=stylesheet], style').forEach((node) => node.remove());
                        const resetStyle = clonedDoc.createElement('style');
                        resetStyle.textContent = '*, *::before, *::after { box-sizing: border-box; border-style: solid; border-width: 0; } body { margin: 0; background: #09090b; }';
                        clonedDoc.head.appendChild(resetStyle);
                    },
                });
                const link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'ID-Card-Pemain-{{ $fileSlug }}.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } catch (e) {
                console.error('ID Card export error:', e);
                alert('Gagal mengunduh ID Card: ' + e.message);
            } finally {
                this.isDownloading = false;
            }
        }
    }" style="width: 100%; display: flex; flex-direction: column; align-items: center;">

        {{-- SHARP BOLD-RED ATHLETIC ID CARD --}}
        <div x-ref="idCard"
            style="
                width: 340px;
                height: 556px;
                background-color: #09090b;
                color: #ffffff;
                position: relative;
                overflow: hidden;
                border: 2px solid #dc2626;
                box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
                font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
            ">

            {{-- Subtle Tactical Grid Overlay --}}
            <div style="
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
                background-size: 28px 28px;
                pointer-events: none;
            "></div>

            {{-- Top Bold Crimson Header --}}
            <div style="
                position: relative;
                height: 112px;
                background: linear-gradient(135deg, #991b1b 0%, #dc2626 55%, #450a0a 100%);
                padding: 16px 18px;
                border-bottom: 3px solid #f59e0b;
            ">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 9px; font-weight: 800; letter-spacing: 2.2px; text-transform: uppercase; color: #fcd34d;">
                            OFFICIAL ACCREDITATION
                        </div>
                        <div style="font-size: 20px; font-weight: 900; letter-spacing: 1px; text-transform: uppercase; color: #ffffff; line-height: 1.1; margin-top: 2px;">
                            {{ $site->site_name }}
                        </div>
                    </div>
                    <img src="{{ asset('logo-pdi.png') }}" alt="Logo" crossorigin="anonymous"
                        style="width: 48px; height: 48px; object-fit: contain;">
                </div>
            </div>

            {{-- Portrait Frame with Sharp Corner Brackets --}}
            <div style="position: relative; margin-top: -42px; display: flex; justify-content: center; z-index: 10;">
                <div style="position: relative; width: 152px; height: 184px; padding: 4px; background-color: #09090b; border: 2px solid #dc2626;">
                    {{-- Corner L-Accents --}}
                    <div style="position: absolute; top: -4px; left: -4px; width: 16px; height: 16px; border-top: 4px solid #f59e0b; border-left: 4px solid #f59e0b;"></div>
                    <div style="position: absolute; bottom: -4px; right: -4px; width: 16px; height: 16px; border-bottom: 4px solid #f59e0b; border-right: 4px solid #f59e0b;"></div>

                    <div style="width: 100%; height: 100%; background-color: #18181b; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                        @if ($gambar)
                            <img src="{{ route('media.show', $gambar) }}" alt="{{ $record->name }}" crossorigin="anonymous"
                                style="width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;">
                        @else
                            <div style="color: #71717a; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                NO PHOTO
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Role Tag & Identity --}}
            <div style="position: relative; z-index: 10; padding: 14px 20px 0 20px; text-align: center;">
                <span style="
                    display: inline-block;
                    padding: 3px 12px;
                    background-color: #dc2626;
                    color: #ffffff;
                    font-size: 10px;
                    font-weight: 800;
                    letter-spacing: 2.5px;
                    text-transform: uppercase;
                ">
                    PEMAIN
                </span>

                <div style="
                    margin-top: 10px;
                    font-size: 20px;
                    font-weight: 900;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    color: #ffffff;
                    line-height: 1.15;
                ">
                    {{ $record->name }}
                </div>

                {{-- Team & Back Number Grid --}}
                <div style="
                    margin-top: 16px;
                    display: flex;
                    align-items: stretch;
                    border: 1px solid #27272a;
                    background-color: #111114;
                ">
                    <div style="
                        flex: 1;
                        padding: 10px 12px;
                        text-align: left;
                        border-left: 3px solid #dc2626;
                    ">
                        <div style="font-size: 9px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; color: #a1a1aa;">
                            NAMA TIM
                        </div>
                        <div style="font-size: 14px; font-weight: 800; text-transform: uppercase; color: #ffffff; margin-top: 3px; line-height: 1.2;">
                            {{ $teamName }}
                        </div>
                    </div>

                    <div style="
                        width: 88px;
                        padding: 10px 8px;
                        background-color: #dc2626;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                    ">
                        <div style="font-size: 8px; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase; color: #fef2f2;">
                            NO. PUNGGUNG
                        </div>
                        <div style="font-size: 26px; font-weight: 900; color: #ffffff; line-height: 1.05; margin-top: 2px;">
                            #{{ $backNumber }}
                        </div>
                    </div>
                </div>

                {{-- QR Verification Strip --}}
                @if ($qrDataUri)
                    <div style="margin-top: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 6px 10px; background-color: #111114; border: 1px solid #27272a;">
                        <div style="text-align: left;">
                            <div style="font-size: 8px; font-weight: 800; letter-spacing: 1.6px; text-transform: uppercase; color: #f59e0b;">SCAN VERIFIKASI</div>
                            <div style="font-size: 10px; color: #a1a1aa; margin-top: 2px;">Keaslian Akreditasi Resmi</div>
                        </div>
                        <img src="{{ $qrDataUri }}" alt="QR Verify" style="width: 52px; height: 52px; background: #ffffff; padding: 2px; display: block;">
                    </div>
                @endif
            </div>

            {{-- Bottom Sharp Red Broadcast Strip --}}
            <div style="
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 36px;
                background: linear-gradient(90deg, #991b1b 0%, #dc2626 70%, #b91c1c 100%);
                border-top: 2px solid #f59e0b;
                padding: 0 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            ">
                <span style="font-size: 9px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #ffffff;">
                    {{ $site->site_name }}
                </span>
                <span style="font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #fcd34d;">
                    SPORTIVITAS • NASIONALISME
                </span>
            </div>
        </div>

        {{-- Download Button --}}
        <div style="width: 340px; margin-top: 16px;">
            <button type="button" @click="downloadCard()" :disabled="isDownloading"
                style="
                    width: 100%;
                    padding: 13px 18px;
                    background-color: #dc2626;
                    color: #ffffff;
                    font-weight: 800;
                    font-size: 13px;
                    letter-spacing: 1.5px;
                    text-transform: uppercase;
                    border: none;
                    cursor: pointer;
                    transition: background-color 0.2s ease;
                "
                onmouseover="this.style.backgroundColor='#b91c1c'"
                onmouseout="this.style.backgroundColor='#dc2626'">
                <span x-show="!isDownloading">Download ID Card (PNG)</span>
                <span x-show="isDownloading">Memproses PNG...</span>
            </button>
        </div>
    </div>
</div>
