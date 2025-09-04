@extends('layout.master')
@section('content')
    <div class="mt-22 md:mt-30">
        <div class="md:flex">
            <div class="hidden self-center text-primary rounded-xl w-[35%] mx-auto font-bold md:block">
                <h1 class="text-center text-5xl w-full">Infografis Desa Tandassura</h1>
            </div>
            <div class="flex flex-wrap justify-center gap-5 cursor-pointer md:w-[60%]">
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/group.png') }}" class="w-10 h-10">
                    <span
                        class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">Penduduk</span>
                </div>
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/analytics.png') }}" class="w-10 h-10">
                    <span
                        class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">Stunting</span>
                </div>
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/budget.png') }}" class="w-10 h-10">
                    <span
                        class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">ApbDes</span>
                </div>
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/box.png') }}" class="w-10 h-10">
                    <span
                        class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">Bansos</span>
                </div>
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/village (1).png') }}" class="w-10 h-10">
                    <span class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">IDM</span>
                </div>
                <div
                    class="w-[45%] flex border shadow-xl gap-3 rounded-2xl p-3 justify-center md:p-5 group hover:bg-primary">
                    <img src="{{ asset('IMG/statistics.png') }}" class="w-10 h-10">
                    <span class="text-black self-center text-base font-medium md:text-lg group-hover:text-white">SDGs</span>
                </div>
            </div>
        </div>

        {{-- Infografis penduduk --}}
        <div class="mx-2 mt-5">
            <div class="md:flex hidden justify-center bg-primary/15 gap-3 p-3 rounded-lg">
                <div class="w-[45%] grid text-primary">
                    <h1 class="font-bold text-3xl text-cen">Demografi Penduduk</h1>
                    <h3 class="text-base font-medium text-black">Memberikan informasi lengkap mengenai karakteristik
                        demografi
                        penduduk suatu wilayah. Mulai dari jumlah
                        penduduk, usia, jenis kelamin, tingkat pendidikan, pekerjaan, agama, dan aspek penting lainnya yang
                        menggambarkan komposisi populasi secara rinci.</h3>
                </div>

                <div class="w-[45%]">
                    <img src="{{ asset('IMG/demografi.png') }}" alt="">
                </div>
            </div>
        </div>

        <div class="grid">
            <h1 class="text-primary text-2xl w-fit mx-auto font-semibold mt-5">Jumlah Penduduk</h1>
            <div class="flex mt-3">
                <div class="grid w-1/2 gap-5 border-black items-center">
                    <div class="grid md:flex md:p-3 w-full md:w-[80%] md:mx-auto md:gap-5 justify-center shadow-xl">
                        <div class="text-center">
                            <img src="{{ asset('IMG/diversity.png') }}" class="w-10 h-10 mx-auto">
                            <h1 class="font-bold text-black md:hidden">2980</h1>
                        </div>
                        <div class="md:grid">
                            <h1 class="hidden md:block font-bold text-black">2980</h1>
                            <h3 class="text-black">Penduduk</h3>
                        </div>
                    </div>
                    <div class="grid w-full justify-center md:p-3 items-center md:gap-5 md:flex shadow-xl md:w-[80%] md:mx-auto">
                        <div class="text-center">
                            <img src="{{ asset('IMG/man.png') }}" class="w-10 h-10 mx-auto">
                            <h1 class="font-bold text-black md:hidden">2980</h1>
                        </div>
                        <div class="md:grid">
                            <h1 class="font-bold text-black hidden md:block">2980</h1>
                            <h3 class="text-black">Laki-Laki</h3>
                        </div>
                    </div>
                </div>
                <div class="grid w-1/2  gap-5">
                    <div class="grid md:flex md:p-3 items-center w-full md:w-[80%] md:mx-auto md:gap-5 justify-center shadow-xl">
                        <div class="text-center">
                            <img src="{{ asset('IMG/family (1).png') }}" class="w-10 h-10 mx-auto">
                            <h1 class="font-bold text-black md:hidden">2980</h1>
                        </div>
                        <div class="md:grid">
                            <h1 class="hidden md:block font-bold text-black">2980</h1>
                            <h3 class="text-black text-center">Kepala Keluarga</h3>
                        </div>
                    </div>
                    <div class="grid md:p-3 items-center md:flex w-full md:w-[80%] md:mx-auto md:gap-5 justify-center shadow-xl">
                        <div class="text-center">
                            <img src="{{ asset('IMG/girl.png') }}" class="w-10 h-10 mx-auto">
                            <h1 class="font-bold text-black md:hidden">2980</h1>
                        </div>
                        <div class="md:grid">
                            <h1 class="font-bold text-black hidden md:block">2980</h1>
                            <h3 class="text-black">Perempuan</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kelompok Umur --}}
        <div class="grid mt-4">
            <h1 class="text-primary text-2xl text-center font-bold">Berdasarkan Kelompok Umur</h1>
            <div class="mx-5">
                <canvas id="pyramidChart" height="400"></canvas>
            </div>
            <div class="mx-3 mt-5 grid gap-3">
                <div class="text-black w-fit p-4 rounded-xl shadow-[0px_5px_5px_rgba(75,192,192,0.7)]">
                    <h3>
                        Untuk jenis kelamin laki-laki, kelompok umur 45-49 adalah kelompok umur tertinggi dengan jumlah 146
                        orang atau 9.85%. Sedangkan, kelompok umur 80-84 dan 0-4 tahun adalah yang terendah dengan
                        masing-masing berjumlah 9 orang atau 0.61%
                    </h3>
                </div>
                <div class="text-black w-fit p-4 rounded-xl shadow-[0px_5px_5px_rgba(255,159,64,0.7)]">
                    <h3>
                        Untuk jenis kelamin perempuan, kelompok umur 20-24 adalah kelompok umur tertinggi dengan jumlah 146
                        orang atau 9.93%. Sedangkan, kelompok umur 80-84 adalah yang terendah dengan jumlah 9 orang atau
                        0.61%
                    </h3>
                </div>
            </div>
        </div>

        {{-- Berdasarkan dusun --}}
        <div class="w-full px-3">
            <div class="grid gap-3 shadow-xl rounded-xl p-2">
                <h1 class="text-primary font-bold text-2xl w-fit mx-auto mt-4">Berdasarkan Dusun</h1>
                <div class="w-full">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Berdasarkan Pendidikan --}}
        <div class="mt-6 mx-3">
            <div class=" grid shadow-xl p-3 rounded-xl">
                <h1 class="text-primary font-bold w-fit text-2xl mx-auto">Berdasarkan Pendidikan</h1>
                <div class="w-full">
                    <canvas id="educationChart" height="500"></canvas>
                </div>
            </div>
        </div>

        {{-- Berdasarkan Pekerjaan --}}

        <div class="mt-4 grid gap-2">
            <h1 class="text-primary text-2xl w-fit mx-auto font-bold">Berdasarkan Pekerjaan</h1>
            <div class="relative overflow-y-auto max-h-72 mx-3 scroll-pekerjaan">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-white uppercase bg-primary/70 dark:bg-gray-700 dark:text-gray-400 ">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Jenis Pekerjaan
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                Jumlah
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                        <tr class="bg-slate-100 border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                            <th scope="row"
                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Petani/Pekebun
                            </th>
                            <td class="px-6 py-4 text-center">
                                1108
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- Persentase keseluruhan --}}
            <div class="flex mt-3 mx-3 gap-3 justify-center flex-wrap">
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Petani/Pekebun</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Belum/Tidak Bekerja</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Pelajar/Mahasiswa</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Wiraswasta</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Mengurus Rumah Tangga</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
                <div class="w-[48%] grid gap-10 shadow-xl text-black rounded-xl p-3 bg-slate-50">
                    <h3 class="w-full font-medium">Pegawai Negeri Sipil (PNS)</h3>
                    <h1 class="w-full text-right font-semibold text-xl">1006</h1>
                </div>
            </div>
        </div>



    </div>

    <div class="mt-90"></div>
@endsection

@push('script')
    <script>
        // grafik jumlah penduduk berdasarkan umur
        const jumlah_penduduk_berdasarkan_umur = document.getElementById('pyramidChart').getContext('2d');

        new Chart(jumlah_penduduk_berdasarkan_umur, {
            type: 'bar',
            data: {
                labels: [
                    '0-4', '5-9', '10-14', '15-19', '20-24',
                    '25-29', '30-34', '35-39', '40-44', '45-49',
                    '50-54', '55-59', '60-64', '65-69', '70-74',
                    '75-79', '80-84', '85+'
                ],
                datasets: [{
                        label: 'Laki-Laki',
                        data: [9, 84, 131, 139, 127, 105, 122, 129, 133, 146, 96, 88, 69, 52, 21, 21, 9, 13],
                        backgroundColor: 'rgba(75, 192, 192, 0.7)'
                    },
                    {
                        label: 'Perempuan',
                        data: [17, 84, 122, 131, 146, 103, 124, 124, 121, 116, 92, 80, 69, 41, 19, 20, 9, 10],
                        backgroundColor: 'rgba(255, 159, 64, 0.7)'
                    }
                ]
            },
            options: {
                indexAxis: 'y', // bikin bar jadi horizontal
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Penduduk Berdasarkan Usia dan Jenis Kelamin'
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Penduduk'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Kelompok Umur'
                        }
                    }
                }
            }
        });

        // grafik jumlah penduduk berdasarkan dusun
        const jumlah_penduduk_berdasarkan_dusun = document.getElementById('pieChart');

        new Chart(jumlah_penduduk_berdasarkan_dusun, {
            type: 'pie',
            data: {
                labels: [
                    'I Karang Jaya Atas',
                    'II Danau Talang Bandung',
                    'III Kalangan Pesantren',
                    'IV Obyek Talang Rejo'
                ],
                datasets: [{
                    data: [46.94, 9.04, 18.42, 25.6], // nilai persentase
                    backgroundColor: [
                        '#4A64C4', // biru
                        '#9AD67A', // hijau
                        '#F7C648', // kuning
                        '#EF5A5A' // merah
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + '%';
                            }
                        }
                    }
                }
            }
        });

        const jumlah_penduduk_berdasarkan_pendidikan = document.getElementById('educationChart').getContext('2d');
        new Chart(jumlah_penduduk_berdasarkan_pendidikan, {
            type: 'bar',
            data: {
                labels: [
                    'SD/Sederajat',
                    'SMP/Sederajat',
                    'SMA/Sederajat',
                    'Diploma',
                    'Sarjana (S1)',
                    'Magister (S2)',
                    'Doktor (S3)'
                ],
                datasets: [{
                    label: 'Jumlah',
                    data: [1258, 443, 470, 118, 85, 7, 0],
                    // contoh data, saya gabungkan dari data Anda sebelumnya
                    backgroundColor: 'rgba(75, 192, 192, 0.7)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Pendidikan Berdasarkan Jenjang',
                        font: {
                            size: 18
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' orang';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Penduduk',
                            align: 'center'
                        }
                    }
                }
            }
        });
    </script>
@endpush
