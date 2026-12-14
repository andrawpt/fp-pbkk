@extends('layouts.guest')

@section('title', 'Jurnal Pola Makan & Rencana Gizi')

@section('content')
{{-- Hero Section --}}
<section class="border-b border-line bg-paper">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-16 lg:py-24 grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
        <div class="lg:col-span-6 space-y-6">
            <p class="np-kicker text-forest np-enter-hero">Monitoring Gizi · Diet · Bulking</p>
            <h1 class="font-bold text-3xl sm:text-5xl tracking-tight text-ink tracking-[-0.025em] np-enter-hero np-delay-1">
                Catat pola makan dan hitung target gizi harianmu tanpa ribet.
            </h1>
            <p class="text-base text-ink-muted max-w-[54ch] leading-relaxed np-enter-hero np-delay-2">
                Dirancang untuk pola makan harian di Indonesia — lengkap dengan 30+ katalog makanan lokal, kalkulator otomatis BMR/TDEE, rekomendasi menu berbasis sisa makro, serta export laporan gizi ke PDF.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1 np-enter-hero np-delay-3">
                <a href="{{ route('register') }}" class="np-btn-primary px-5">
                    Hitung Target Gizi
                </a>
                <a href="{{ route('login') }}" class="np-btn-secondary px-5">
                    Masuk Akun Demo
                </a>
            </div>
            <dl class="grid grid-cols-3 gap-4 pt-4 border-t border-line max-w-md np-enter-hero np-delay-4">
                <div>
                    <dt class="text-xs text-ink-faint">Katalog Lokal</dt>
                    <dd class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">30+</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-faint">Mode Program</dt>
                    <dd class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">3 Mode</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-faint">Laporan Cetak</dt>
                    <dd class="font-bold text-2xl tracking-tight text-ink mt-0.5">PDF A4</dd>
                </div>
            </dl>
        </div>

        {{-- Live Product Preview Frame --}}
        <div class="lg:col-span-6 np-enter-hero np-delay-2">
            <div class="bg-surface border border-line-strong rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 bg-subtle border-b border-line flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-forest"></span>
                        <span class="text-xs font-semibold text-ink">Jurnal Harian · Mode Diet / Cutting</span>
                    </div>
                    <span class="text-xs font-semibold text-carbs bg-carbs-soft px-2 py-0.5 rounded np-num">Defisit −450 kcal</span>
                </div>

                <div class="p-5 sm:p-6 space-y-5">
                    <div>
                        <div class="flex items-baseline justify-between mb-2">
                            <span class="text-xs font-semibold uppercase tracking-[0.05em] text-ink-faint">Asupan Kalori Hari Ini</span>
                            <span class="text-sm font-semibold text-ink np-num">1.520 <span class="text-ink-faint font-normal">/ 2.050 kcal</span></span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-subtle overflow-hidden">
                            <div class="h-full bg-forest rounded-full" style="width: 74%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-lg bg-protein-soft/70 border border-protein/15 p-3">
                            <p class="text-xs font-semibold text-protein">Protein</p>
                            <p class="text-lg font-bold text-ink np-num mt-0.5">128g</p>
                            <p class="text-xs text-ink-faint np-num">Target 160g</p>
                        </div>
                        <div class="rounded-lg bg-carbs-soft/80 border border-carbs/15 p-3">
                            <p class="text-xs font-semibold text-carbs">Karbo</p>
                            <p class="text-lg font-bold text-ink np-num mt-0.5">145g</p>
                            <p class="text-xs text-ink-faint np-num">Target 200g</p>
                        </div>
                        <div class="rounded-lg bg-fat-soft/80 border border-fat/15 p-3">
                            <p class="text-xs font-semibold text-fat">Lemak</p>
                            <p class="text-lg font-bold text-ink np-num mt-0.5">44g</p>
                            <p class="text-xs text-ink-faint np-num">Target 65g</p>
                        </div>
                    </div>

                    <div class="border-t border-line pt-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.05em] text-ink-faint mb-2.5">Catatan Makan Tercatat</p>
                        <ul class="divide-y divide-line text-sm">
                            <li class="py-2 flex items-center justify-between gap-2">
                                <span><strong class="font-medium text-ink">Oatmeal + 2 Telur Rebus</strong> <span class="text-xs text-ink-faint">· Sarapan</span></span>
                                <span class="font-semibold text-ink np-num">345 kcal</span>
                            </li>
                            <li class="py-2 flex items-center justify-between gap-2">
                                <span><strong class="font-medium text-ink">Nasi Merah + Dada Ayam Bakar</strong> <span class="text-xs text-ink-faint">· Siang</span></span>
                                <span class="font-semibold text-ink np-num">410 kcal</span>
                            </li>
                            <li class="py-2 flex items-center justify-between gap-2">
                                <span><strong class="font-medium text-ink">Tempe Panggang + Greek Yogurt</strong> <span class="text-xs text-ink-faint">· Camilan</span></span>
                                <span class="font-semibold text-ink np-num">293 kcal</span>
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-lg bg-forest-soft border border-forest/15 px-3.5 py-2.5 text-xs text-forest">
                        <strong class="font-semibold">Saran Menu Malam:</strong> Sisa protein 32g — tambahkan Dada Ayam Panggang (100g) atau Ikan Kembung Bakar.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Program Modes Section --}}
<section class="bg-surface border-b border-line py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="max-w-xl mb-10">
            <p class="np-kicker text-forest mb-2">Kalkulasi Otomatis</p>
            <h2 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Satu akun untuk tiga fase target tubuh.</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <article class="rounded-xl border border-line bg-paper p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold bg-carbs-soft text-carbs">Defisit Kalori</span>
                    <h3 class="font-bold text-2xl tracking-tight text-ink mt-3">Diet / Cutting</h3>
                    <p class="text-sm text-ink-muted mt-2 leading-relaxed">
                        Target kalori dipangkas 450 kcal dari TDEE dengan prioritas protein tinggi agar massa otot tetap terjaga saat berat badan turun.
                    </p>
                </div>
                <p class="text-xs font-semibold text-ink np-num mt-6 pt-4 border-t border-line">Protein 2.0 g/kg · Lemak 25% · Sisanya Karbohidrat</p>
            </article>

            <article class="rounded-xl border border-line bg-paper p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold bg-forest-soft text-forest">Kalori Seimbang</span>
                    <h3 class="font-bold text-2xl tracking-tight text-ink mt-3">Maintenance</h3>
                    <p class="text-sm text-ink-muted mt-2 leading-relaxed">
                        Menjaga berat badan tetap stabil dengan distribusi makronutrisi seimbang untuk energi harian, kuliah, dan rutinitas kerja.
                    </p>
                </div>
                <p class="text-xs font-semibold text-ink np-num mt-6 pt-4 border-t border-line">Protein 1.6 g/kg · Lemak 27% · TDEE Penuh</p>
            </article>

            <article class="rounded-xl border border-line bg-paper p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold bg-protein-soft text-protein">Surplus Bersih</span>
                    <h3 class="font-bold text-2xl tracking-tight text-ink mt-3">Bulking</h3>
                    <p class="text-sm text-ink-muted mt-2 leading-relaxed">
                        Surplus +350 kcal harian dengan fokus karbohidrat pemulihan dan protein padat untuk mendukung peningkatan massa otot bersih.
                    </p>
                </div>
                <p class="text-xs font-semibold text-ink np-num mt-6 pt-4 border-t border-line">Protein 1.8 g/kg · Lemak 25% · Surplus +350 kcal</p>
            </article>
        </div>
    </div>
</section>

{{-- Workflow Capabilities --}}
<section class="bg-paper py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 grid md:grid-cols-3 gap-8">
        <div class="space-y-2">
            <p class="np-kicker">Pencatatan &amp; Custom Food</p>
            <h3 class="text-lg font-semibold text-ink">Estimasi gizi langsung saat memilih porsi</h3>
            <p class="text-sm text-ink-muted leading-relaxed">
                Cari makanan dari katalog global atau tambahkan masakan rumahan sendiri. Kalori, protein, karbohidrat, lemak, dan serat terhitung otomatis.
            </p>
        </div>
        <div class="space-y-2">
            <p class="np-kicker">Auto Meal Planner</p>
            <h3 class="text-lg font-semibold text-ink">Susun menu seharian dalam satu klik</h3>
            <p class="text-sm text-ink-muted leading-relaxed">
                Generate jadwal makan sarapan hingga makan malam sesuai target kalori harianmu, lalu tandai selesai untuk langsung masuk ke log makan.
            </p>
        </div>
        <div class="space-y-2">
            <p class="np-kicker">Rekap &amp; Laporan PDF</p>
            <h3 class="text-lg font-semibold text-ink">Siap cetak untuk evaluasi mingguan</h3>
            <p class="text-sm text-ink-muted leading-relaxed">
                Filter histori makan berdasarkan rentang tanggal dan unduh laporan PDF rapi berisi tabel asupan, rata-rata harian, hidrasi, dan tren berat badan.
            </p>
        </div>
    </div>
</section>
@endsection
