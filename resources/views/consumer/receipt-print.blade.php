<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Digital {{ $order->order_code }} — PlingPager</title>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .receipt { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#EFF3F8] py-8 text-slate-900">
    <div class="mx-auto max-w-sm px-4">
        <div class="no-print mb-4 flex gap-2">
            <button onclick="window.print()"
                class="flex-1 rounded-xl bg-[#155592] py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#114678] active:scale-[0.99]">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('consumer.pager.receipt.txt', $order->order_code) }}"
                class="flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                Unduh .txt
            </a>
        </div>

        <div class="receipt rounded-3xl border border-slate-200/80 bg-white p-6 shadow-lg">
            <div class="text-center">
                <p class="text-lg font-extrabold tracking-tight text-[#155592]">PlingPager</p>
                <p class="mt-1 text-base font-extrabold text-slate-900">{{ $storeProfile?->store_name ?? 'Toko PlingPager' }}</p>
                <p class="text-xs text-slate-500">Struk Digital · {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="my-4 border-t border-dashed border-slate-300"></div>

            @php
                $statusIndo = match ($order->status) {
                    'ready' => 'Siap Diambil',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => 'Sedang Diproses',
                };
            @endphp

            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Pemesan</span><span class="font-bold text-slate-900">{{ $order->customer_name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Kode Pesanan</span><span class="font-bold text-slate-900">{{ $order->order_code }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Status</span><span class="font-bold text-slate-900">{{ $statusIndo }}</span></div>
            </div>

            <div class="my-4 border-t border-dashed border-slate-300"></div>

            <div class="space-y-2.5 text-xs">
                @foreach($order->orderItems as $item)
                    <div>
                        <div class="flex justify-between font-bold text-slate-900">
                            <span>{{ $item->quantity }}× {{ $item->product?->name ?? 'Menu dihapus' }}</span>
                            <span>Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-slate-400">@ Rp {{ number_format($item->price_at_time, 0, ',', '.') }}</p>
                    </div>
                @endforeach
                @if($order->notes)
                    <p class="rounded-lg bg-amber-50 px-2.5 py-1.5 text-[11px] text-amber-800">Catatan: {{ $order->notes }}</p>
                @endif
            </div>

            <div class="my-4 border-t border-dashed border-slate-300"></div>

            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between text-slate-500"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-slate-500"><span>Biaya Layanan</span><span>Rp {{ number_format($platformFee, 0, ',', '.') }}</span></div>
                <div class="mt-2 flex justify-between border-t border-slate-200 pt-2.5 text-sm font-extrabold text-slate-900">
                    <span>Total Pembayaran</span><span class="text-[#155592]">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <p class="mt-6 text-center text-[10px] text-slate-400">
                Pantau langsung: {{ route('consumer.pager', $order->order_code) }}<br>
                Didukung oleh PlingPager
            </p>
        </div>

        <div class="no-print mt-4 text-center">
            <a href="{{ route('consumer.pager', $order->order_code) }}" class="text-xs font-bold text-[#155592] hover:underline">&larr; Kembali ke Pager</a>
        </div>
    </div>
</body>
</html>
