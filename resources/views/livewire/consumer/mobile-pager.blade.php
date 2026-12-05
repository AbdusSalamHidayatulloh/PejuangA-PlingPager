@php
    $storeName = $this->storeProfile?->store_name ?? 'Toko PlingPager';
    $currentRound = $order->pickup_count + ($order->status === 'completed' ? 0 : 1);
@endphp

<div wire:poll.3s="refreshOrder"
    x-data="plingPagerNotifier({
        orderCode: @js($order->order_code),
        customerName: @js($order->customer_name),
        storeName: @js($storeName),
        initialStatus: @js($order->status),
        initialCallCount: {{ (int) $order->call_count }},
        isRecurring: {{ $order->is_recurring_pickup ? 'true' : 'false' }},
        initialRound: {{ max(1, (int) $currentRound) }},
    })"
    @pager-alert.window="triggerAlert($event.detail)"
    class="pt-2 pb-6">

    {{-- Logo Bar --}}
    <div class="mb-3.5 flex justify-center">
        <div class="inline-flex items-center rounded-full bg-white px-4 py-1.5 shadow-sm">
            <x-pling-logo :size="20" text-class="text-sm font-extrabold" />
        </div>
    </div>

    <div class="mx-auto w-full max-w-sm rounded-3xl border border-slate-200/70 bg-white p-5 shadow-lg shadow-slate-900/5">
        {{-- Header Toko --}}
        <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[#155592]/10 text-base font-extrabold text-[#155592]">
                    {{ strtoupper(mb_substr($storeName, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-base font-extrabold text-slate-900">
                        {{ $storeName }}
                    </h1>
                    <p class="text-[11px] font-medium text-slate-400">Kode Pesanan: {{ $order->order_code }}</p>
                </div>
            </div>

            @if ($order->is_recurring_pickup)
                <span class="shrink-0 rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-[10px] font-bold text-indigo-700">
                    Berulang · Tahap {{ max(1, $currentRound) }}
                </span>
            @endif
        </div>

        {{-- Banner Aktivasi Notifikasi & Getar HP --}}
        <div class="mt-3.5">
            <button type="button"
                @click="enableAlerts()"
                class="flex w-full items-center justify-between gap-2 rounded-2xl border px-3.5 py-2.5 text-left text-xs transition active:scale-[0.99]"
                :class="alertEnabled ? 'border-emerald-200 bg-emerald-50/70 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-900 hover:bg-amber-100/80'">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-xl"
                        :class="alertEnabled ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white'">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="font-bold truncate" x-text="alertEnabled ? 'Notifikasi, Suara & Getar Aktif' : 'Aktifkan Notifikasi & Getar HP'">Aktifkan Notifikasi &amp; Getar HP</p>
                        <p class="text-[10px] opacity-80 truncate" x-text="alertEnabled ? 'HP akan bergetar & berbunyi saat pesanan siap' : 'Ketuk di sini agar HP bergetar saat pesanan selesai'">Ketuk di sini agar HP bergetar saat pesanan selesai</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-lg px-2 py-1 text-[10px] font-extrabold"
                    :class="alertEnabled ? 'bg-emerald-600/10 text-emerald-700' : 'bg-amber-600 text-white'"
                    x-text="alertEnabled ? 'Aktif' : 'Aktifkan'">Aktifkan</span>
            </button>
        </div>

        {{-- Popup Banner Peringatan Saat Pesanan Siap / Selesai --}}
        <div x-show="showBanner" x-cloak x-transition
            class="mt-3.5 rounded-2xl border-2 border-emerald-400 bg-emerald-50 p-4 shadow-md animate-pulse">
            <div class="flex items-start gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-xs">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-black text-emerald-950" x-text="bannerTitle"></p>
                    <p class="mt-0.5 text-xs font-medium text-emerald-800" x-text="bannerBody"></p>
                    <button type="button" @click="dismissAlert()"
                        class="mt-3 w-full rounded-xl bg-emerald-600 py-2 text-xs font-extrabold text-white shadow-xs transition hover:bg-emerald-700 active:scale-95">
                        Oke, Saya Mengerti
                    </button>
                </div>
            </div>
        </div>

        {{-- Status Pesanan --}}
        <div class="mt-4">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Pesanan Anda</p>
                <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600">
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                    </span>
                    OTOMATIS
                </span>
            </div>

            <div class="mt-3 flex justify-center">
                <span wire:key="status-{{ $order->status }}"
                    class="rounded-full border px-6 py-2 text-sm font-extrabold tracking-wide shadow-2xs {{ $this->statusMeta['class'] }}">
                    {{ $this->statusMeta['label'] }}
                </span>
            </div>

            @if ($order->is_recurring_pickup && $order->pickup_count > 0)
                <p class="mt-2 text-center text-[11px] font-semibold text-indigo-600">
                    Sudah diambil {{ $order->pickup_count }} kali
                </p>
            @endif

            {{-- Langkah Progres --}}
            @if($order->status !== 'cancelled')
                <div class="mt-5 flex items-start">
                    @foreach(['Diterima', 'Diproses', 'Siap Diambil'] as $i => $stepLabel)
                        @php
                            $stepNumber = $i + 1;
                            $currentStep = $this->statusMeta['step'];
                            $isDone = $stepNumber < $currentStep || $order->status === 'completed';
                            $isCurrent = $stepNumber === $currentStep && $order->status !== 'completed';
                        @endphp
                        @if($i > 0)
                            <div class="mx-1 mt-[13px] h-0.5 flex-1 rounded-full {{ $stepNumber <= $currentStep || $order->status === 'completed' ? 'bg-[#155592]' : 'bg-slate-200' }}"></div>
                        @endif
                        <div class="flex w-20 flex-col items-center gap-1.5">
                            <span class="flex size-7 items-center justify-center rounded-full text-[11px] font-extrabold transition
                                {{ $isDone ? 'bg-[#155592] text-white' : ($isCurrent ? 'bg-amber-500 text-white ring-4 ring-amber-500/20' : 'bg-slate-100 text-slate-400') }}">
                                @if($isDone)
                                    <svg class="size-4" fill="currentColor"><use href="#i-check"/></svg>
                                @else
                                    {{ $stepNumber }}
                                @endif
                            </span>
                            <span class="text-center text-[10px] font-bold leading-tight {{ $isDone || $isCurrent ? 'text-slate-800' : 'text-slate-400' }}">{{ $stepLabel }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-center text-xs font-semibold text-rose-600">
                    Pesanan ini dibatalkan. Silakan hubungi toko untuk informasi lebih lanjut.
                </p>
            @endif
        </div>

        {{-- Struk Digital --}}
        <div class="mt-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Struk Digital</p>
            <div class="mt-2 rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5">
                <p class="text-sm font-extrabold text-slate-900">{{ $order->customer_name }}</p>
                <p class="text-[11px] font-medium text-slate-500">Kode Pesanan: {{ $order->order_code }}</p>

                <div class="mt-3 border-t border-slate-200 pt-2.5">
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                        <span>Item Pesanan</span>
                        <span>Harga</span>
                    </div>
                    <ol class="mt-1.5 space-y-2">
                        @foreach($order->orderItems as $item)
                            <li class="text-xs leading-snug text-slate-800">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-bold">
                                        <span class="text-[#155592]">{{ $item->quantity }}×</span>
                                        {{ $item->product?->name ?? 'Menu dihapus' }}
                                    </span>
                                    <span class="shrink-0 font-semibold text-slate-700">Rp {{ number_format($item->price_at_time * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-[10px] text-slate-400">@ Rp {{ number_format($item->price_at_time, 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ol>
                    @if($order->notes)
                        <p class="mt-2 rounded-lg bg-amber-50 px-2.5 py-1.5 text-[11px] font-medium text-amber-800 border border-amber-100">
                            <span class="font-bold">Catatan:</span> {{ $order->notes }}
                        </p>
                    @endif
                </div>

                <div class="mt-3 space-y-1.5 border-t border-slate-200 pt-2.5 text-xs">
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500">
                        <span>Biaya Layanan</span>
                        <span class="font-semibold">Rp {{ number_format(\App\Livewire\Consumer\MobilePager::PLATFORM_FEE, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-2 text-xs font-extrabold text-slate-900">
                        <span>Total Pembayaran</span>
                        <span class="text-sm font-black text-[#155592]">Rp {{ number_format($this->grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-3.5">
                    <a href="{{ route('consumer.pager.receipt', $order->order_code) }}" target="_blank"
                        class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#155592] py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#114678] active:scale-95">
                        <svg class="size-4" fill="currentColor"><use href="#i-receipt"/></svg>
                        Unduh Struk Digital
                    </a>
                </div>
            </div>
        </div>

        {{-- WhatsApp --}}
        <a href="{{ $this->whatsappUrl }}" target="_blank" rel="noopener"
            class="mt-3.5 flex w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:brightness-105 active:scale-[0.99]">
            <svg class="size-4" fill="currentColor"><use href="#i-whatsapp"/></svg>
            Terima Notifikasi via WhatsApp
        </a>
    </div>

    <p class="mt-4 text-center text-[11px] font-medium text-slate-500">
        Didukung oleh <span class="font-bold text-[#155592]">PlingPager</span> · Status diperbarui otomatis
    </p>
</div>

<script>
    function plingPagerNotifier(config) {
        return {
            orderCode: config.orderCode,
            customerName: config.customerName,
            storeName: config.storeName,
            alertEnabled: false,
            showBanner: false,
            bannerTitle: '',
            bannerBody: '',
            audioCtx: null,
            vibrateTimer: null,
            titleTimer: null,
            originalTitle: document.title,

            init() {
                const saved = localStorage.getItem('plingpager_alert_enabled') === '1';
                const notifGranted = typeof Notification !== 'undefined' && Notification.permission === 'granted';
                this.alertEnabled = saved || notifGranted;

                if (config.initialStatus === 'ready') {
                    const ackKey = `plingpager_ack_${this.orderCode}`;
                    const currentSig = `${config.initialStatus}:${config.initialCallCount}`;
                    if (localStorage.getItem(ackKey) !== currentSig) {
                        this.showBanner = true;
                        this.bannerTitle = config.isRecurring
                            ? `Pengambilan Tahap #${config.initialRound} Siap!`
                            : 'Pesanan Siap Diambil!';
                        this.bannerBody = `Pesanan ${this.orderCode} atas nama ${this.customerName} sudah siap di ${this.storeName}.`;
                    }
                }
            },

            async enableAlerts() {
                this.unlockAudio();

                if (typeof Notification !== 'undefined' && Notification.permission === 'default') {
                    try {
                        await Notification.requestPermission();
                    } catch (e) {}
                }

                this.alertEnabled = true;
                localStorage.setItem('plingpager_alert_enabled', '1');

                // Konfirmasi getar & suara singkat saat diaktifkan
                this.vibrate([120, 80, 120]);
                this.playChime();
            },

            triggerAlert(detail) {
                if (!detail) return;

                const roundText = detail.isRecurring ? ` (Tahap #${detail.round})` : '';
                if (detail.status === 'completed') {
                    this.bannerTitle = 'Pesanan Selesai!';
                    this.bannerBody = `Pesanan ${detail.orderCode}${roundText} telah selesai. Terima kasih!`;
                } else {
                    this.bannerTitle = detail.isRecurring
                        ? `Pengambilan Tahap #${detail.round} Siap!`
                        : 'Pesanan Siap Diambil!';
                    this.bannerBody = `Pesanan ${detail.orderCode} atas nama ${detail.customerName} siap diambil di ${detail.storeName}.`;
                }

                this.showBanner = true;
                localStorage.removeItem(`plingpager_ack_${this.orderCode}`);
                this._lastAlertSig = `${detail.status}:${detail.callCount}`;

                this.startFeedbackLoop();
                this.sendBrowserNotification(this.bannerTitle, this.bannerBody);
            },

            dismissAlert() {
                this.showBanner = false;
                this.stopFeedbackLoop();
                if (this._lastAlertSig) {
                    localStorage.setItem(`plingpager_ack_${this.orderCode}`, this._lastAlertSig);
                } else {
                    localStorage.setItem(`plingpager_ack_${this.orderCode}`, `${config.initialStatus}:${config.initialCallCount}`);
                }
            },

            startFeedbackLoop() {
                this.stopFeedbackLoop();

                const pulse = () => {
                    this.vibrate([350, 150, 350, 150, 500]);
                    this.playChime();
                };

                pulse();

                let repeats = 0;
                this.vibrateTimer = setInterval(() => {
                    repeats++;
                    if (repeats >= 5 || !this.showBanner) {
                        clearInterval(this.vibrateTimer);
                        this.vibrateTimer = null;
                        return;
                    }
                    pulse();
                }, 4000);

                let toggle = false;
                this.titleTimer = setInterval(() => {
                    toggle = !toggle;
                    document.title = toggle ? `🔔 ${this.bannerTitle}` : this.originalTitle;
                }, 1000);
            },

            stopFeedbackLoop() {
                if (this.vibrateTimer) {
                    clearInterval(this.vibrateTimer);
                    this.vibrateTimer = null;
                }
                if (this.titleTimer) {
                    clearInterval(this.titleTimer);
                    this.titleTimer = null;
                }
                document.title = this.originalTitle;
                this.vibrate(0);
            },

            vibrate(pattern) {
                if (typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
                    try {
                        navigator.vibrate(pattern);
                    } catch (e) {}
                }
            },

            unlockAudio() {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                if (!this.audioCtx) {
                    this.audioCtx = new AudioCtx();
                }
                if (this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume().catch(() => {});
                }
            },

            playChime() {
                try {
                    this.unlockAudio();
                    if (!this.audioCtx) return;

                    const now = this.audioCtx.currentTime;
                    const notes = [880, 1108.73, 1318.51]; // A5 -> C#6 -> E6

                    notes.forEach((freq, idx) => {
                        const osc = this.audioCtx.createOscillator();
                        const gain = this.audioCtx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, now + idx * 0.14);

                        gain.gain.setValueAtTime(0.001, now + idx * 0.14);
                        gain.gain.exponentialRampToValueAtTime(0.18, now + idx * 0.14 + 0.03);
                        gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.35);

                        osc.connect(gain);
                        gain.connect(this.audioCtx.destination);

                        osc.start(now + idx * 0.14);
                        osc.stop(now + idx * 0.14 + 0.36);
                    });
                } catch (e) {}
            },

            sendBrowserNotification(title, body) {
                if (typeof Notification === 'undefined' || Notification.permission !== 'granted') {
                    return;
                }

                try {
                    const notif = new Notification(title, {
                        body,
                        tag: `plingpager-${this.orderCode}`,
                        renotify: true,
                        vibrate: [350, 150, 350, 150, 500],
                    });
                    notif.onclick = () => {
                        window.focus();
                        notif.close();
                    };
                } catch (e) {}
            },
        };
    }
</script>
