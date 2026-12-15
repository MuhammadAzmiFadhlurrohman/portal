<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Invoice {{ $invoice->invoice_number }} — PT Media Solusi Network</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans, Outfit, Inter, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                        heading: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            blue: '#0284c7',
                            cyan: '#0ea5e9',
                            sky: '#38bdf8',
                            navy: '#0f172a',
                        }
                    },
                    boxShadow: {
                        '2xs': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>

    <!-- Iconify CDN -->
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body {
                background: white !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-shadow-none { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
            @page { margin: 1cm; size: auto; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-slate-50 to-sky-50/40 min-h-screen py-5 sm:py-10 px-3 sm:px-5 text-slate-800 antialiased">

    <!-- Action Bar (Hidden on Print) -->
    <div class="max-w-3xl mx-auto mb-4 sm:mb-6 flex flex-wrap items-center justify-between gap-2.5 sm:gap-3 no-print">
        <a href="{{ route('portal.billing.index') }}" class="inline-flex items-center gap-2 text-xs font-heading font-bold text-slate-700 hover:text-sky-600 bg-white/95 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-slate-200/90 shadow-2xs transition-all hover:bg-white hover:border-sky-200 active:scale-95">
            <iconify-icon icon="solar:arrow-left-linear" class="text-sm"></iconify-icon>
            <span>Kembali ke Portal Tagihan</span>
        </a>
        <div class="flex items-center gap-2">
            @if(!$invoice->is_paid)
                <button 
                    type="button" 
                    id="btnPayInvoice"
                    onclick="payWithMidtrans('{{ $invoice->kode_billing_layanan }}')"
                    class="inline-flex items-center gap-1.5 text-xs font-heading font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 px-4 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 transition-all cursor-pointer disabled:opacity-60 active:scale-95"
                >
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L4 6.6V17.4L12 22L20 17.4V6.6L12 2Z" fill="white" fill-opacity="0.2"/>
                        <path d="M12 3.8L18.8 7.7L12 11.6L5.2 7.7L12 3.8Z" fill="white"/>
                        <path d="M5.2 9.2L11.2 12.6V19.8L5.2 16.4V9.2Z" fill="white" fill-opacity="0.8"/>
                        <path d="M12.8 12.6L18.8 9.2V16.4L12.8 19.8V12.6Z" fill="white" fill-opacity="0.95"/>
                    </svg>
                    <span>Bayar Sekarang (Midtrans)</span>
                </button>
            @endif
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 text-xs font-heading font-extrabold text-white bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 px-4 py-2.5 rounded-xl shadow-md shadow-sky-600/20 transition-all cursor-pointer active:scale-95">
                <iconify-icon icon="solar:printer-bold" class="text-base"></iconify-icon>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Official Invoice Container -->
    <div class="max-w-3xl mx-auto bg-white rounded-2xl sm:rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-200/80 print-shadow-none relative overflow-hidden">
        
        <!-- Top Executive Accent Strip -->
        <div class="h-2 w-full bg-gradient-to-r from-slate-900 via-sky-600 to-cyan-400"></div>

        <div class="p-5 sm:p-10 md:p-12 relative">
            <!-- Subtle Background Decorative Glow -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-sky-50/70 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

            <!-- Header -->
            <div class="relative flex flex-col sm:flex-row justify-between items-start gap-5 sm:gap-6 pb-6 sm:pb-8 border-b border-slate-200/80">
                <div>
                    <img src="{{ asset('images/logo/logo-msn.png') }}" alt="PT Media Solusi Network" class="h-10 sm:h-11 w-auto mb-3">
                    <div class="text-xs text-slate-500 space-y-1">
                        <p class="font-heading font-extrabold text-slate-800 tracking-wide text-xs sm:text-sm">PT MEDIA SOLUSI NETWORK</p>
                        <p class="text-slate-500">Internet Service Provider &amp; IT Solutions</p>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 pt-0.5 text-[11px] text-slate-500">
                            <span class="inline-flex items-center gap-1">
                                <iconify-icon icon="solar:map-point-linear" class="text-sky-600 text-xs"></iconify-icon>
                                Bandung, Jawa Barat — Indonesia
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <iconify-icon icon="solar:globe-linear" class="text-sky-600 text-xs"></iconify-icon>
                                www.ptmsn.co.id
                            </span>
                        </div>
                    </div>
                </div>

                <div class="text-left sm:text-right w-full sm:w-auto">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold uppercase tracking-wider {{ $invoice->is_paid ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-rose-50 text-rose-700 border border-rose-200/80' }} mb-2.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $invoice->is_paid ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        <span>{{ $invoice->status_label }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold uppercase tracking-widest text-slate-400">Official Invoice</div>
                    <h1 class="text-lg sm:text-2xl font-black text-slate-900 font-mono tracking-tight mt-0.5">{{ $invoice->invoice_number }}</h1>
                    <div class="mt-2.5 space-y-1 text-xs text-slate-500">
                        <p>Tanggal Terbit: <strong class="font-mono text-slate-700">{{ $invoice->date_create?->format('d/m/Y') ?? date('d/m/Y') }}</strong></p>
                        <p>Jatuh Tempo: <strong class="font-mono text-slate-700">{{ $invoice->due_date?->format('d/m/Y') }}</strong></p>
                    </div>
                </div>
            </div>

            <!-- Bill To & Account Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-6 border-b border-slate-200/80 text-xs">
                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70">
                    <div class="flex items-center gap-1.5 font-mono uppercase font-bold text-slate-400 mb-2 text-[10px] tracking-wider">
                        <iconify-icon icon="solar:user-id-bold" class="text-sky-600 text-sm"></iconify-icon>
                        <span>Ditagihkan Kepada</span>
                    </div>
                    <div class="font-heading font-extrabold text-slate-900 text-sm sm:text-base">{{ $customer->name }}</div>
                    <div class="mt-2 space-y-1 text-slate-600">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">ID Pelanggan:</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-white border border-slate-200 font-mono font-bold text-slate-800 text-[11px]">{{ $customer->customer_id }}</span>
                        </div>
                        <div>Telepon: <span class="font-medium text-slate-700">{{ $customer->phone ?: '-' }}</span></div>
                        <div class="leading-relaxed">Alamat: <span class="text-slate-700">{{ $customer->address ?: '-' }}</span></div>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 sm:text-right flex flex-col justify-between">
                    <div>
                        <div class="flex items-center sm:justify-end gap-1.5 font-mono uppercase font-bold text-slate-400 mb-2 text-[10px] tracking-wider">
                            <iconify-icon icon="solar:calendar-mark-bold" class="text-sky-600 text-sm"></iconify-icon>
                            <span>Periode &amp; Pembayaran</span>
                        </div>
                        <div class="font-heading font-extrabold text-slate-900 text-sm sm:text-base">{{ $invoice->period }}</div>
                        <div class="text-slate-600 mt-2">Metode Bayar: <span class="font-semibold text-slate-700">{{ $invoice->payment_method ?: 'Online Payment / Midtrans' }}</span></div>
                    </div>
                    @if($invoice->paid_at)
                        <div class="mt-3 pt-2.5 border-t border-slate-200/80 inline-flex items-center sm:justify-end gap-1.5 text-emerald-700 font-semibold text-[11px]">
                            <iconify-icon icon="solar:check-circle-bold" class="text-emerald-500 text-sm shrink-0"></iconify-icon>
                            <span>Dibayar pada {{ $invoice->paid_at->format('d/m/Y H:i') }} WIB</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            @php
                $prorate = $invoice->prorate_info ?? ['is_prorate' => false];
            @endphp
            <div class="py-6">
                <div class="rounded-2xl border border-slate-200/80 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-slate-500 font-mono uppercase text-[10px] tracking-wider">
                                    <th class="py-3 px-4">Deskripsi Layanan</th>
                                    <th class="py-3 px-4 text-center whitespace-nowrap">Durasi / Periode</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Harga</th>
                                    <th class="py-3 px-4 text-right whitespace-nowrap">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr>
                                    <td class="py-4 px-4">
                                        <div class="font-heading font-bold text-slate-900 text-sm">{{ $invoice->package_name }} ({{ $invoice->package_speed }})</div>
                                        <div class="text-slate-500 text-[11px] mt-0.5 leading-relaxed">Koneksi Internet Dedicated Fiber Optic Unlimited Tanpa Batas Kuota (FUP)</div>
                                    </td>
                                    <td class="py-4 px-4 text-center text-slate-700 font-mono whitespace-nowrap">
                                        @if(!empty($prorate['is_prorate']))
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $prorate['days_active'] }} Hari Aktif</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">1 Bulan</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-right font-mono text-slate-600 whitespace-nowrap">{{ $prorate['formatted_base'] ?? $invoice->formatted_amount }}</td>
                                    <td class="py-4 px-4 text-right font-mono font-bold text-slate-900 whitespace-nowrap">{{ $prorate['formatted_base'] ?? $invoice->formatted_amount }}</td>
                                </tr>
                                @if(!empty($prorate['is_prorate']))
                                    <tr class="bg-amber-50/50">
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-amber-900 text-xs flex items-center gap-1.5">
                                                <iconify-icon icon="solar:bolt-circle-bold" class="text-amber-500 text-sm"></iconify-icon>
                                                <span>Penyesuaian Prorate Masa Suspend</span>
                                            </div>
                                            <div class="text-amber-700 text-[11px] mt-0.5">Potongan kompensasi hari non-aktif selama terisolir ({{ $prorate['days_suspended'] }} hari)</div>
                                        </td>
                                        <td class="py-3.5 px-4 text-center text-amber-800 font-mono text-xs whitespace-nowrap">-{{ $prorate['days_suspended'] }} Hari</td>
                                        <td class="py-3.5 px-4 text-right font-mono text-rose-600 whitespace-nowrap">- {{ $prorate['formatted_discount'] }}</td>
                                        <td class="py-3.5 px-4 text-right font-mono font-bold text-rose-600 whitespace-nowrap">- {{ $prorate['formatted_discount'] }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Summary Totals -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-200/80">
                <div class="hidden sm:block">
                    @if($invoice->is_paid)
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-emerald-500/30 bg-emerald-50/60 text-emerald-700">
                            <iconify-icon icon="solar:verified-check-bold" class="text-xl text-emerald-600"></iconify-icon>
                            <div>
                                <div class="font-mono font-black text-xs tracking-widest uppercase">LUNAS / PAID</div>
                                <div class="text-[10px] text-emerald-600/90 font-medium">Pembayaran telah terverifikasi sistem</div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="w-full sm:w-80 p-4 sm:p-5 rounded-2xl bg-slate-50/90 border border-slate-200/80 space-y-2.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Normal</span>
                        <span class="font-mono font-semibold text-slate-800">{{ $prorate['formatted_base'] ?? $invoice->formatted_amount }}</span>
                    </div>
                    @if(!empty($prorate['is_prorate']))
                        <div class="flex justify-between text-rose-600">
                            <span>Potongan Suspend</span>
                            <span class="font-mono font-semibold">- {{ $prorate['formatted_discount'] }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>PPN / Biaya Admin</span>
                        <span class="font-mono font-semibold text-slate-800">Rp 0</span>
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                        <span class="font-heading font-bold text-slate-900 text-sm">Total Tagihan</span>
                        <span class="font-mono font-black text-xl text-sky-600">{{ $invoice->formatted_total }}</span>
                    </div>
                </div>
            </div>

            <!-- Bank Transfer Details (For Manual Payment) -->
            <div class="mt-6 text-xs">
                <div class="flex items-center gap-1.5 font-mono uppercase font-bold text-slate-400 mb-3 text-[10px] tracking-wider">
                    <iconify-icon icon="solar:card-transfer-bold" class="text-sky-600 text-sm"></iconify-icon>
                    <span>Rekening Resmi Pembayaran Transfer Bank</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($bankAccounts as $bank)
                        <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-heading font-bold text-slate-800 text-xs">{{ $bank['bank_name'] }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 truncate">a.n. {{ $bank['account_name'] }}</div>
                            </div>
                            <div class="font-mono text-sky-700 bg-sky-50 border border-sky-200/80 px-2.5 py-1 rounded-lg font-extrabold text-xs sm:text-sm shrink-0">
                                {{ $bank['account_number'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer / Notes -->
            <div class="mt-6 pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-[11px] text-slate-500 leading-relaxed">
                <div class="space-y-1">
                    <p class="font-heading font-bold text-slate-700">Catatan Pembayaran:</p>
                    <p>1. Pembayaran tagihan dapat dilakukan melalui MyMSN (Customer Self-Care) resmi PT MSN via QRIS, Virtual Account Bank (BCA, Mandiri, BRI, BNI), atau Transfer Bank Langsung.</p>
                    <p>2. Tagihan ini merupakan bukti sah penagihan dari PT Media Solusi Network dan diterbitkan secara elektronik oleh sistem.</p>
                </div>
                <div class="shrink-0 text-left sm:text-right">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 font-mono text-[10px] font-semibold">
                        <iconify-icon icon="solar:shield-check-bold" class="text-sky-600 text-xs"></iconify-icon>
                        Dokumen Elektronik Sah
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if(!$invoice->is_paid)
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            async function payWithMidtrans(kodeBilling) {
                const btn = document.getElementById('btnPayInvoice');
                const originalContent = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<iconify-icon icon="solar:spinner-line" class="animate-spin inline-block mr-1.5" width="16"></iconify-icon><span>Menghubungkan Pembayaran...</span>';
                }

                const endpoint = `{{ route('portal.billing.pay.direct') }}`;

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            kode_billing: kodeBilling
                        })
                    });

                    const data = await response.json();

                    if (data.success && data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }

                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = originalContent;
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: data.message || 'Gagal membuat sesi pembayaran Midtrans.',
                        confirmButtonColor: '#0ea5e9'
                    });
                } catch (err) {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = originalContent;
                    }
                    console.error('Midtrans Request Error:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gangguan Jaringan',
                        text: 'Terjadi kesalahan saat menghubungi server pembayaran.',
                        confirmButtonColor: '#0ea5e9'
                    });
                }
            }
        </script>
    @endif

</body>
</html>

