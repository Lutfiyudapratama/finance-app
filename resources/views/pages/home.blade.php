@include('components.navbar')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-animation {
            animation: fadeIn 0.55s ease-out forwards;
        }

        .fade-in {
            animation: fadeIn 0.55s ease-out forwards;
        }

        .fade-in-2 {
            animation: fadeIn 0.55s ease-out 0.12s both;
        }

        .fade-in-3 {
            animation: fadeIn 0.55s ease-out 0.24s both;
        }

        .overflow-x-auto::-webkit-scrollbar {
            height: 4px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: transparent;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #6366f1;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-slate-100 dark:bg-slate-950 antialiased">

    {{-- HERO SECTION --}}
    <section class="bg-gray-800 text-white py-20">
        <div class="container mx-auto px-4 fade-in-animation">
            <h1 class="text-3xl font-bold mb-4">Selamat Datang di Catatan Keuangan Anda</h1>
            <p class="text-lg">Kelola keuangan Anda dengan mudah dan efisien.</p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 py-8">

        {{-- ===================== --}}
        {{-- STAT CARDS            --}}
        {{-- ===================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 fade-in">

            {{-- Total Saldo --}}
            <div
                class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl p-5 text-white shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200">Total Saldo</p>
                    <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold tracking-tight">Rp 5.000.000</p>
                <p class="text-xs text-indigo-200 mt-1">Diperbarui hari ini</p>
            </div>

            {{-- Pemasukan --}}
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Pemasukan</p>
                    <div
                        class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-emerald-500 dark:text-emerald-400 tracking-tight">Rp 3.000.000</p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>

            {{-- Pengeluaran --}}
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Pengeluaran</p>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-rose-500 dark:text-rose-400 tracking-tight">Rp 175.000</p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>

        </div>

        {{-- ===================== --}}
        {{-- PROGRESS ANGGARAN    --}}
        {{-- ===================== --}}
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-5 mb-6 fade-in-2">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Penggunaan Anggaran Bulan Ini
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Rp 175.000 dari Rp 2.000.000</p>
                </div>
                <span
                    class="text-xs font-bold text-indigo-500 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-full">8.75%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500" style="width: 8.75%">
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-2">Masih sangat aman — sisa Rp 1.825.000</p>
        </div>

        {{-- ===================== --}}
        {{-- TABEL TRANSAKSI      --}}
        {{-- ===================== --}}
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden fade-in-3">

            {{-- Header Card --}}
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Riwayat Transaksi</h3>
                <p class="text-xs text-slate-400 mt-0.5">Semua catatan pemasukan & pengeluaran</p>
                <div class="mt-3">
                    <button onclick="openModal()"
                        class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition">

                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>

                        Tambah Transaksi
                    </button>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50 dark:bg-slate-700/50">
                        <tr>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider w-10">
                                No</th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Tanggal</th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Kategori</th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Uang Keluar</th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Uang Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">

                        @php
                            $rows = [
                                [
                                    'no' => 1,
                                    'tgl' => '2023-10-01',
                                    'kat' => 'Makanan',
                                    'warna' => 'orange',
                                    'keluar' => 'Rp 50.000',
                                    'masuk' => null,
                                ],
                                [
                                    'no' => 2,
                                    'tgl' => '2023-10-02',
                                    'kat' => 'Transport',
                                    'warna' => 'blue',
                                    'keluar' => 'Rp 25.000',
                                    'masuk' => null,
                                ],
                                [
                                    'no' => 3,
                                    'tgl' => '2023-10-03',
                                    'kat' => 'Gaji',
                                    'warna' => 'emerald',
                                    'keluar' => null,
                                    'masuk' => 'Rp 3.000.000',
                                ],
                                [
                                    'no' => 4,
                                    'tgl' => '2023-10-04',
                                    'kat' => 'Belanja',
                                    'warna' => 'purple',
                                    'keluar' => 'Rp 100.000',
                                    'masuk' => null,
                                ],
                            ];
                            $badgeMap = [
                                'orange' =>
                                    'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 border-orange-100 dark:border-orange-800/30',
                                'blue' =>
                                    'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-800/30',
                                'emerald' =>
                                    'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800/30',
                                'purple' =>
                                    'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 border-purple-100 dark:border-purple-800/30',
                            ];
                        @endphp

                        @foreach ($rows as $row)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors duration-100">
                                <td class="px-5 py-3.5 text-xs text-slate-400">{{ $row['no'] }}</td>
                                <td class="px-5 py-3.5 text-sm text-slate-600 dark:text-slate-300">{{ $row['tgl'] }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeMap[$row['warna']] }}">
                                        {{ $row['kat'] }}
                                    </span>
                                </td>
                                <td
                                    class="px-5 py-3.5 text-sm font-medium {{ $row['keluar'] ? 'text-rose-500 dark:text-rose-400' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ $row['keluar'] ?? '—' }}
                                </td>
                                <td
                                    class="px-5 py-3.5 text-sm font-medium {{ $row['masuk'] ? 'text-emerald-500 dark:text-emerald-400' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ $row['masuk'] ?? '—' }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>

        <div class="h-8"></div>
    </div>
    <div id="transactionModal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            @include('components.transaksicreate')
        </div>
    </div>
    <script>
        function openModal() {
            document.getElementById('transactionModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('transactionModal').classList.add('hidden');
        }
    </script>
</body>

</html>
