@extends('layout.master')
@section('content')
    <div id="animation-carousel" class="bar-scroll relative w-full md:hidden mt-23 md:mt-1 px-1" data-carousel="static">
        <!-- Carousel wrapper -->
        <div class="relative overflow-hidden rounded-lg md:h-96" data-aos="zoom-in">
            <!-- Item 1 -->
            <div class="duration-200 ease-linear relative" data-carousel-item>
                <img src="{{ asset('IMG/desaDUMMY.jpg') }}" class="w-full h-full object-cover brightness-20" alt="...">

                <!-- Text overlay -->
                <div class="absolute top-1/2 -translate-y-1/2 right-1/2 translate-x-1/2 z-50 w-full ">
                    <h2 class="text-white text-xl font-bold  px-4 py-2 rounded-lg  text-center">
                        We invest in the world’s potential
                    </h2>
                    <p class="w-[70%] mx-auto">Here at Flowbite we focus on markets where technology, innovation, and
                        capital can unlock long-term
                        value and drive economic growth.</p>
                    <div class="flex w-fit mt-2 mx-auto">
                        <button type="button"
                            class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Red</button>
                        <button type="button"
                            class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Red</button>

                    </div>
                </div>
            </div>
            {{-- <!-- Item 2 -->
        <div class="hidden duration-200 ease-linear" data-carousel-item>
            <img src="{{ asset('IMG/desaDUMMY.jpg') }}" class="relative block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </div>
        <!-- Item 3 -->
        <div class="hidden duration-200 ease-linear" data-carousel-item="active">
            <img src="{{ asset('IMG/desaDUMMY.jpg') }}" class="relative block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </div>
        <!-- Item 4 -->
        <div class="hidden duration-200 ease-linear" data-carousel-item>
            <img src="{{ asset('IMG/desaDUMMY.jpg') }}" class="relative block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </div>
        <!-- Item 5 -->
        <div class="hidden duration-200 ease-linear" data-carousel-item>
            <img src="{{ asset('IMG/desaDUMMY.jpg') }}" class="relative block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </div> --}}
        </div>
        <!-- Slider controls -->
        <button type="button"
            class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
            data-carousel-prev>
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 1 1 5l4 4" />
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button"
            class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
            data-carousel-next>
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div>

    <section class="bg-center bg-no-repeat bg-gray-700 bg-blend-multiply bg-cover bg-top hidden md:block"
        style="background-image: url('{{ asset('IMG/desaDUMMY.jpg') }}');" data-aos="zoom-in">
        <div class="px-4 mx-auto max-w-screen-xl text-center py-24 lg:py-56">
            <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl">We
                invest in the world’s potential</h1>
            <p class="mb-8 text-lg font-normal text-gray-300 lg:text-xl sm:px-16 lg:px-48">Here at Flowbite we focus on
                markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</p>
            <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0">
                <a href="#"
                    class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                    Get started
                    <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 5h12m0 0L9 1m4 4L9 9" />
                    </svg>
                </a>
                <a href="#"
                    class="inline-flex justify-center hover:text-gray-900 items-center py-3 px-5 sm:ms-4 text-base font-medium text-center text-white rounded-lg border border-white hover:bg-gray-100 focus:ring-4 focus:ring-gray-400">
                    Learn more
                </a>
            </div>
        </div>
    </section>

    <div class="mx-auto text-black mt-2 p-2">
        <div class="grid justify-center">
            <div class="md:flex md:justify-around sm:items-center">
                <div class="w-1/2  rounded-lg px-2 py-4 hidden md:block" data-aos="zoom-in">
                    <h3 class="text-primary font-bold text-center text-2xl sm:text-4xl">JELAJAHI DESA</h3>
                    <p class="font-semibold text-lg sm:text-xl text-center">Melalui website ini Anda dapat menjelajahi
                        segala hal yang terkait
                        dengan Desa. Aspek pemerintahan,
                        penduduk, demografi, potensi Desa, dan juga berita tentang Desa.</p>
                </div>
                <div class="flex flex-wrap justify-center rounded-lg p-2 cursor-pointer md:gap-5" data-aos="zoom-in">
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/house.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Profil Desa</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/growth.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Infografis</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/description.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">IDM</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/file.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">PPID</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/megaphone.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Berita</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/shooping.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Belanja</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/charity.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Bansos</p>
                    </div>
                    <div class=" grid justify-center w-[25%]" data-aos="zoom-in">
                        <div class="shadow-lg p-4 rounded-xl w-fit mx-auto ">
                            <img src="{{ asset('IMG/picture.png') }}" alt=""
                                class="mx-auto h-6 w-6 sm:w-8 sm:h-8 lg:h-10 lg:w-10">
                        </div>
                        <p class="text-black font-bold mt-2 mx-auto">Galeri</p>
                    </div>
                </div>
            </div>
            <div>
                {{-- profil kepada desa --}}
                <div class="flex flex-wrap justify-center mt-6 md:w-full md:mx-auto md sm:mt-10 md:gap-8 lg:ga-0">
                    <div class="md:w-[35%] lg:w-[40%]">
                        <img src=""
                            class="rounded-full w-52 h-52 mx-auto md:w-62 md:h-62 lg:w-[340px] lg:h-[340px] bg-primary"
                            data-aos="zoom-in">
                        <div class="px-5 text-base tex-center mx-auto mt-2 max-h-84 overflow-y-auto md:w-1/2"
                            data-aos="zoom-in">
                            <div class="md:hidden">
                                <h1 class="text-center text-xl font-semibold text-primary">Sambutan Kepala Desa Tandassura
                                </h1>
                                <h1 class="w-full text-center font-bold text-2xl">Cahyo Purnomo, S.pd</h1>
                                <h3 class="w-full text-center font-semibold text-lg">Kepala Desa</h3>
                            </div>
                        </div>
                    </div>
                    {{-- Kata Sambutan --}}
                    <div class="md:w-[60%] lg:w-[55%]">
                        <div class="hidden md:block" data-aos="zoom-in">
                            <h1 class="text-center text-2xl font-bold text-primary lg:text-5xl md:text-left">Sambutan
                                Kepala Desa Tandassura</h1>
                            <h1 class="w-full text-center font-bold text-2xl md:text-left">Cahyo Purnomo, S.pd</h1>
                            <h3 class="w-full text-center font-semibold text-lg md:text-left">Kepala Desa</h3>
                        </div>
                        <div class="px-4 text-base mx-auto mt-2 max-h-84 overflow-y-auto md:w-full h-full md:h-50  md:font-medium none-scroll-inText"
                            data-aos="zoom-in">
                            <p class="mb-2">Assalamu'alaikum Wr.Wb</p>
                            <p>
                                Puji syukur alhamdulillah kami panjatkan ke hadirat Allah SWT atas limpahan rahmat,
                                bimbingan
                                serta karunia-Nya sehingga Desa Karang Jaya diberikan Rahmatan Allah SWT kepada kita semua,
                                dan
                                tidak lupa kita kirimkan sholawat dan salam kepada junjungan nabi Muhammad SAW, semoga kita
                                selalu berada dijalannya dan penerima safa'atnya sampai hari akhir nanti.

                                Website ini dibuat dan dikembangkan dalam rangka memenuhi tuntutan era globalisasi dan
                                keterbukaan informasi sehingga keberadaan Desa Karang Jaya dengan segala informasinya dapat
                                diketahui oleh masyarakat luas, dan sebagai sarana komunikasi antara seluruh komponen dan
                                stakeholder yang ada di Desa Karang Jaya, untuk kemajuan Desa. Serta Ucapan terima kasih tak
                                terhingga kami sampaikan kepada semua pihak yang telah terlibat dan berusaha untuk membangun
                                dan
                                mengembangkan Website Desa Karang Jaya ini, semoga jerih payahnya tidak sia-sia demi
                                membangun
                                dan memajukan Desa Karang Jaya.

                                dan memalui website ini, kami mengharapkan kritik dan saran yang membangun serta partisipasi
                                langsung masyarakat guna pelayanan dan pembangunan yang akan kami lakukan.

                                terimakasih kami sampaikan kepada semua pihak atas dukungan dan kontribusinya.

                                Wassalamu’alaikum Wr. Wb</p>
                        </div>
                    </div>
                </div>
            </div>
            {{-- lakasi desa tandasura --}}
            <div class="mt-10 rounded-lg p-0.5 py-5 shadow-2xl shadow-slate-400" data-aos="zoom-in">
                <div class="w-full text-center">
                    <h1 class="text-2xl font-bold text-primary md:text-3xl">Peta Desa</h1>
                    <h3 class="text-base font-medium md:text-lg">Menampilkan Peta Desa Dengan Interest Point Desa
                        Tandasurra</h3>
                </div>

                <div class="rounded-lg overflow-hidden">
                    <iframe
                        class="w-full h-76 sm:h-80 md:h-96 md:px-5 md:pb-5 lg:h-[430px] rounded-lg"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24807.656563996537!2d118.95433476923955!3d-3.4708167762224185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d94bc6a9442864b%3A0x400af5c49a860c33!2sTandasura%2C%20Kec.%20Limboro%2C%20Kabupaten%20Polewali%20Mandar%2C%20Sulawesi%20Barat!5e1!3m2!1sid!2sid!4v1756119644504!5m2!1sid!2sid"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            {{-- Struktur Organisasi dan Tata-tata Desa Karang Jaya --}}
            <div class="flex mt-10 w-full overflow-x-scroll gap-5 snap-x snap-mandatory none-scroll sm:hidden"
                id="container">

                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center scale-100 opacity-100 transition-all ease-in-out duration-1000 "
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in"
                    class="bg-primary w-[80%] rounded-lg overflow-hidden shrink-0 snap-center mx-auto scale-100 opacity-100 transition-all ease-in-out duration-500"
                    id="item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                        alt="" class="max-h-56 w-full object-cover object-top">
                    <div class="text-slate-100 text-center p-2">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
            </div>
            <div class="flex justify-center gap-2 mt-2 md:hidden" id="scroll-indicator"></div>
            {{-- Struktur Organisasi dan Tata-tata Desa Karang Jaya --}}
            <div class="mt-10 hidden sm:flex md:gap-5 sm:gap-2">
                <div data-aos="zoom-in" class="w-[25%] h-fit bg-primary rounded-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                            alt="" class="w-full object-cover">
                    </div>
                    <div class="text-slate-100 text-center p-4">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in" class="w-[25%] h-fit bg-primary rounded-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                            alt="" class="w-full object-cover">
                    </div>
                    <div class="text-slate-100 text-center p-4">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in" class="w-[25%] h-fit bg-primary rounded-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                            alt="" class="w-full object-cover">
                    </div>
                    <div class="text-slate-100 text-center p-4">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
                <div data-aos="zoom-in" class="w-[25%] h-fit bg-primary rounded-lg overflow-hidden">
                    <div class="h-64 overflow-hidden">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGH0XefCTcQtsp4Z7ZBTD-bKfnMgoGt4-QvA&s"
                            alt="" class="w-full object-cover">
                    </div>
                    <div class="text-slate-100 text-center p-4">
                        <h1 class="font-semibold text-xl">JhonDoe,S.kom</h1>
                        <h3 class="text-base ">Kepala Desa</h3>
                    </div>
                </div>
            </div>
            {{-- Lihat All SOTK --}}
            <div data-aos="zoom-in" class="mt-5 w-full">
                <div
                    class="w-[80%] mx-auto ring-1 ring-primary p-3 text-primary text-center rounded-lg group hover:bg-primary cursor-pointer md:w-1/3">
                    <a href="" class="font-semibold text-base group-hover:text-slate-100"><i
                            class='bx bx-file'></i>Lihat Semua</a>
                </div>
            </div>
            {{-- Administrasi Penduduk --}}
            <div class=" mt-10">
                <div class="text-center sm:text-left sm:px-5" data-aos="zoom-in">
                    <h1 class="text-primary font-semibold text-xl sm:text-3xl sm:font-bold lg:text-4xl">Administrasi
                        Penduduk</h1>
                    <h3 class="text-base font-medium sm:hidden">Efisiensi pengelolaan data dan informasi kependudukan yang
                        lebih
                        efektif.</h3>
                    <h3 class="hidden sm:block font-semibold text-lg lg:text-xl">Sistem digital yang berfungsi mempermudah
                        pengelolaan
                        data dan informasi terkait dengan kependudukan
                        dan pendayagunaannya untuk pelayanan publik yang efektif dan efisien</h3>
                </div>
                {{-- tampilan mobile --}}
                <div class="flex flex-wrap justify-center gap-5 mt-5 sm:hidden">
                    {{-- Penduduk --}}
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%]  bg-primary rounded-3xl shadow-xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full flex justify-center">
                                <i class='bx bx-group text-3xl self-center text-slate-100'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Penduduk</h1>
                        </div>
                    </div>
                    {{-- Masyarakat Laki-laki --}}
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%] bg-primary rounded-3xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full flex">
                                <i class='bx bx-male text-slate-100 text-3xl self-center'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Laki-Laki</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%] bg-primary rounded-3xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full fle">
                                <i class='bx bx-user text-slate-100 text-3xl self-cer'></i>
                                <i class='bx bx-home text-slate-100 text-3xl self-center'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Kepala Keluarga</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%] bg-primary rounded-3xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full flex">
                                <i class='bx bx-female text-slate-100 text-3xl self-center'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Perempuan</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%] bg-primary rounded-3xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full flex">
                                <i class='bx bx-female text-slate-100 text-3xl self-center'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Perempuan</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in" class="h-36 w-[45%] md:w-[20%] bg-primary rounded-3xl">
                        <div class="w-full p-2">
                            <div class="w-fit  ml-auto p-2 rounded-full flex bg-slate-">
                                <i class='bx bx-female text-slate-100 text-3xl self-center'></i>
                            </div>
                        </div>
                        <div class="w-full">
                            <h1 class="mx-auto font-semibold w-fit text-white text-2xl">2000</h1>
                        </div>
                        <div class="w-full mt-2">
                            <h1 class="w-fit mx-auto text-slate-100 font-bold text-lg">Perempuan</h1>
                        </div>
                    </div>
                </div>
                {{-- tampilan dekstop --}}
                <div class="hidden sm:flex sm:flex-wrap justify-center sm:gap-5 px-5 mt-7 box-content">
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                    <div data-aos="zoom-in"
                        class="flex w-[48%] shadow-[0_5px_10px_rgba(0,0,0,.30)] rounded-sm overflow-hidden">
                        <div class="w-[40%] text-center bg-primary text-slate-100 p-2 md:p-3">
                            <h1 class="sm:text-3xl lg:text-5xl font-bold ">2000</h1>
                        </div>
                        <div class="w-[60%] flex">
                            <h1 class="sm:text-xl font-bold lg:text-3xl self-center mx-auto">Penduduk</h1>
                        </div>
                    </div>
                </div>
            </div>
            {{-- APB DESA VERSI MOBILE --}}
            <div data-aos="zoom-in" class="grid mt-5 rounded-xl shadow-xl  p-2 bg-white py-5 md:hidden">
                <div class="text-center">
                    <h1 class="text-primary text-xl font-bold">APB DESA</h1>
                    <h3 class="text-base font-medium">Akses cepat dan transparan terhadap APB Desa serta proyek pembangunan
                    </h3>
                </div>
                <div class="w-full h-full columns-2 mt-5">
                    <div class="mb-5">
                        <h3 class="mx-auto w-fit font-light text-slate-700">Pendapatan</h3>
                        <h1 class="mx-auto w-fit text-center font-bold text-[#008F0C]">Rp<span>0,00</span></h1>
                    </div>
                    <div class="">
                        <h3 class="mx-auto w-fit font-light text-slate-700">Belanja</h3>
                        <h1 class="mx-auto w-fit text-[#EF1111] font-bold">Rp<span>1.652.653.088,00</span></h1>
                    </div>
                    <div class="mb-5">
                        <h3 class="mx-auto w-fit font-light text-slate-700">Penerimaan</h3>
                        <h1 class="mx-auto w-fit font-bold text-[#008F0C]">Rp<span>0,00</span></h1>
                    </div>
                    <div class="">
                        <h3 class="mx-auto w-fit font-light text-slate-700">Pengeluaran</h3>
                        <h1 class="mx-auto w-fit font-bold text-[#008F0C]">Rp<span>0,00</span></h1>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <h1>Surplus/Definisi<span class="font-semibold text-slate-800">-Rp1.652.653.088,00</span></h1>
                </div>
            </div>
            <div data-aos="zoom-in"
                class="ring ring-primary w-full mt-5 rounded-lg p-3 group sm:w-1/2 sm:mx-auto md:hidden hover:bg-primary cursor-pointer">
                <a href="" class="text-center font-semibold text-lg text-primary">
                    <h1 class="group-hover:text-slate-100">Lihat Detail</h1>
                </a href="">
            </div>
            {{-- APB DESA VERSI DEKSTOP --}}
            <div class="md:flex hidden mt-7 gap-2 lg:gap-7 justify-center">
                <div data-aos="zoom-in" class="w-1/2 lg:w-2/5 ">
                    <img src="{{ asset('IMG/accounting.png') }}" alt=""
                        class="w-72 h-72 lg:w-80 lg:h-80 mx-auto">
                </div>

                <div class="w-1/2 lg:w-2/5">
                    <h1 data-aos="zoom-in" class="font-bold text-4xl text-primary">APB DESA </h1>
                    <h3 data-aos="zoom-in" class="font-medium text-base">Akses cepat dan transparan terhadap APB Desa
                        serta proyek pembangunan
                    </h3>
                    <div class="flex flex-wrap justify-center gap-3 items-center">
                        <div data-aos="zoom-in"
                            class="w-[45%] mt-3 rounded-2xl p-2 shadow-[0px_5px_10px_rgba(0,0,0,.25)] bg-white lg:p-5 lg:">
                            <h3 class="font-medium text-sm ">Pendapatan <span><i
                                        class='bx bx-trending-up text-[#008F0C] text-lg'></i></span></h3>
                            <h1 class="text-2xl  font-bold text-slate-600 w-fit ml-auto">Rp<span>0,00</span>
                            </h1>
                        </div>
                        <div data-aos="zoom-in"
                            class="w-[45%] mt-3 rounded-2xl p-2 shadow-[0px_5px_10px_rgba(0,0,0,.25)] bg-white lg:p-5 lg:">
                            <h3 class="font-medium ">Belanja<span><i
                                        class='bx bx-trending-down text-lg text-[#EF1111]'></i> </span></h3>
                            <h1 class="text-2xl  font-bold text-slate-600 w-fit ml-auto">Rp<span>0,00</span>
                            </h1>
                        </div>
                        <div data-aos="zoom-in"
                            class="w-[45%] mt-3 rounded-2xl p-2 shadow-[0px_5px_10px_rgba(0,0,0,.25)] bg-white lg:p-5 lg:">
                            <h3 class="font-medium ">Penerimaan<span><i
                                        class='bx bx-trending-up text-[#008F0C] text-lg'></i></span></h3>
                            <h1 class="text-2xl  font-bold text-slate-600 w-fit ml-auto">Rp<span>0,00</span>
                            </h1>
                        </div>
                        <div data-aos="zoom-in"
                            class="w-[45%] mt-3 rounded-2xl p-2 shadow-[0px_5px_10px_rgba(0,0,0,.25)] bg-white lg:p-5 lg:">
                            <h3 class="font-medium ">Pengeluaran<i class='bx bx-trending-down text-lg text-[#EF1111]'></i>
                            </h3>
                            <h1 class="text-2xl  font-bold text-slate-600 w-fit ml-auto">Rp<span>0,00</span>
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Berita Desa --}}
            <div class="grid mt-3 p-3 rounded-lg">
                <div class="text-center">
                    <h1 data-aos="zoom-in"
                        class="text-primary text-2xl font-semibold sm:font-bold sm:text-3xl md:text-left md:text-4xl lg:text-5xl">
                        Berita Desa</h1>
                    <div class="md:flex w-full">
                        <h3 data-aos="zoom-in" class="text-base font-medium sm:text-lg md:text-left">Menyajikan informasi
                            terbaru tentang
                            peristiwa, berita terkini, dan
                            artikel-artikel jurnalistik dari
                            Desa Karang Jaya</h3>
                        <div data-aos="zoom-in" class="hidden ml-auto p-2 md:block w-36 rounded-lg bg-primary">
                            <a href="">
                                <h1 class="text-slate-100 font-semibold text-base">Lihat Berita lebih Banyak</h1>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- versi mobile --}}
                <div class="flex w-full mt-5 overflow-x-scroll gap-3 snap-mandatory snap-x none-scroll md:hidden"
                    id="berita-carousel">
                    <div data-aos="zoom-in"
                        class="w-[85%] overflow-hidden rounded-lg shadow-lg shrink-0 snap-center mx-auto"
                        id="item-berita">
                        <a href="">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="object-cover w-full h-46 sm:h-60 ">
                            <div class="bg-slate-100 p-3">
                                <h1 class="font-semibold text-lg h-10">Penangkapan wamen yang telah melakukan korupsi</h1>
                                <div class="mt-5">
                                    <div>
                                        <i class='bx bx-time-five sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">1 November
                                            2025</span>
                                    </div>
                                    <div>
                                        <i class='bx bx-show sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Dilihat</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">256</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Kali</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div data-aos="zoom-in"
                        class="w-[85%] overflow-hidden rounded-lg shadow-lg shrink-0 snap-center mx-auto"
                        id="item-berita">
                        <a href="">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="object-cover w-full h-46 sm:h-60 ">
                            <div class="bg-slate-100 p-3">
                                <h1 class="font-semibold text-lg h-10">Penangkapan wamen yang telah melakukan korupsi</h1>
                                <div class="mt-5">
                                    <div>
                                        <i class='bx bx-time-five sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">1 November
                                            2025</span>
                                    </div>
                                    <div>
                                        <i class='bx bx-show sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Dilihat</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">256</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Kali</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div data-aos="zoom-in"
                        class="w-[85%] overflow-hidden rounded-lg shadow-lg shrink-0 snap-center mx-auto"
                        id="item-berita">
                        <a href="">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="object-cover w-full h-46 sm:h-60 ">
                            <div class="bg-slate-100 p-3">
                                <h1 class="font-semibold text-lg h-10">Penangkapan wamen yang telah melakukan korupsi</h1>
                                <div class="mt-5">
                                    <div>
                                        <i class='bx bx-time-five sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">1 November
                                            2025</span>
                                    </div>
                                    <div>
                                        <i class='bx bx-show sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Dilihat</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">256</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Kali</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div data-aos="zoom-in"
                        class="w-[85%] overflow-hidden rounded-lg shadow-lg shrink-0 snap-center mx-auto"
                        id="item-berita">
                        <a href="">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="object-cover w-full h-46 sm:h-60 ">
                            <div class="bg-slate-100 p-3">
                                <h1 class="font-semibold text-lg h-10">Penangkapan wamen yang telah melakukan korupsi</h1>
                                <div class="mt-5">
                                    <div>
                                        <i class='bx bx-time-five sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">1 November
                                            2025</span>
                                    </div>
                                    <div>
                                        <i class='bx bx-show sm:text-lg text-gray-500'></i>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Dilihat</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">256</span>
                                        <span class="text-base sm:text-lg sm:font-medium sm:text-gray-500">Kali</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div data-aos="zoom-in" class="flex justify-center gap-5 mt-2 md:hidden" id="berita-indicator"></div>
                {{-- versi dekstop dan tablet --}}
                <div class="md:flex flex-wrap justify-center items-center mt-3 gap-3 none-scroll hidden">
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a data-aos="zoom-in" href=""
                        class="md:w-[35%] lg:w-[23%] shrink-0 rounded-2xl overflow-hidden relative shadow-[0px_5px_5px_rgba(0,0,0,.5)] py-4">
                        <div class="w-full p-2">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNdV8ugQlpEpA2VKikH3cAc02w-MEWVqWh1Q&s"
                                alt="" class="w-full h-56 rounded-xl">
                        </div>
                        <div class="rounded-t-xl grid px-3">
                            {{-- judul berita --}}
                            <h1 class="font-bold mx-auto text-lg text-gray-600 h-15 overflow-hidden">Kasus Korupsi yang di
                                lakukan oleh wamen negara indonesia</h1>
                            {{-- penjelasan berita --}}
                            <h3 class="text-sm h-15 mb-6 overflow-hidden">Lorem, ipsum dolor sit amet consectetur adipisicing
                                elit. Perspiciatis, iure laboriosam!
                                Debitis aspernatur iste officiis officia ?</h3>
                            <div>
                                <div>
                                    <div class="text-sm">
                                        <i class='bx bx-user'></i>
                                        <span>Novita Yanti</span>
                                    </div>
                                    <div class="text-sm">
                                        <i class='bx bx-show'></i>
                                        <span>Dlihat</span>
                                        <span>181</span>
                                        <span>Kali</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute right-0 bottom-0 text-slate-100 font-bold rounded-tl-lg text-xl p-1 w-20 bg-linear-to-b from-primary to-primary/40">
                                    <h1>28 jun 2025</h1>
                                </div>
                            </div>
                        </div>
                    </a>

                </div>
            </div>
            {{-- Potensi desa --}}

            <div class="container mx-auto mt-10 bg-white py-2.5 rounded-xl md:flex md:gap-8 md:items-start p-2 md:px-5">
                <!-- Judul breakpoint -->
                <div data-aos="zoom-in"
                    class="text-center mb-3 md:text-left md:w-1/3 md:mb-0 md:flex-shrink-0 md:flex md:flex-col md:justify-center md:self-center">
                    <h1 class="font-semibold text-xl text-primary md:text-3xl md:font-bold">Potensi Desa</h1>
                    <h3 class="font-medium md:text-lg">
                        Informasi tentang potensi dan kemajuan Desa di berbagai bidang seperti ekonomi, pariwisata,
                        pertanian, industri kreatif, dan kelestarian lingkungan
                    </h3>
                </div>
                <!-- Body breakpoint -->
                <div class="w-full md:w-2/3">
                    <div id="custom-controls-gallery" class="relative w-full" data-carousel="slide">
                        <!-- Carousel wrapper -->
                        <div class="relative h-56 overflow-hidden rounded-lg md:h-80">
                            <!-- Item 1 -->
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <a href="">
                                    <img src="https://disnakkeswan.jatengprov.go.id/storage/post-post-berita/U4Kw161jqouvMps2OrA2W49KKbms0I3TL3MIkzzE.jpg"
                                        class="absolute block w-full h-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-75 object-cover"
                                        alt="" data-aos="zoom-in">
                                    <h1 data-aos="zoom-in"
                                        class="absolute text-2xl font-bold text-slate-100 bottom-3 left-2 ">Sapi Perah</h1>
                                </a>
                            </div>
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <a href="">
                                    <img src="https://asset.kompas.com/crops/tAd--MTfNIt0VFZHScim_Um2g0o=/0x0:1000x667/1200x800/data/photo/2020/01/29/5e30e9bc69af5.jpg"
                                        class="absolute block w-full h-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-75 object-cover"
                                        alt="" data-aos="zoom-in">
                                    <h1 data-aos="zoom-in"
                                        class="absolute text-2xl font-bold text-slate-100 bottom-3 left-2 ">Bertani padi
                                    </h1>
                                </a>
                            </div>
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <a href="">
                                    <img src="https://asset.kompas.com/crops/dK3F751Qb2WuhTO-vtvQNPKVrAY=/128x0:973x563/1200x800/data/photo/2022/01/24/61ee5eaaa66be.jpg"
                                        class="absolute block w-full h-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-75 object-cover"
                                        alt="" data-aos="zoom-in">
                                    <h1 data-aos="zoom-in"
                                        class="absolute text-2xl font-bold text-slate-100 bottom-3 left-2 ">Petani coklat
                                    </h1>
                                </a>
                            </div>
                            {{-- <!-- Item 2 -->
                            <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                                <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-2.jpg"
                                    class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                                    alt="">
                            </div>
                            <!-- Item 3 -->
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg"
                                    class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                                    alt="">
                            </div>
                            <!-- Item 4 -->
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-4.jpg"
                                    class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                                    alt="">
                            </div>
                            <!-- Item 5 -->
                            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-5.jpg"
                                    class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                                    alt="">
                            </div> --}}
                        </div>
                        <div data-aos="zoom-in" class="flex justify-center items-center pt-4">
                            <button type="button"
                                class="flex justify-center items-center me-4 h-full cursor-pointer group focus:outline-none"
                                data-carousel-prev>
                                <span
                                    class="text-gray-400 hover:text-gray-900 dark:hover:text-white group-focus:text-gray-900 dark:group-focus:text-white">
                                    <svg class="rtl:rotate-180 w-5 h-5" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4" />
                                    </svg>
                                    <span class="sr-only">Previous</span>
                                </span>
                            </button>
                            <button type="button"
                                class="flex justify-center items-center h-full cursor-pointer group focus:outline-none"
                                data-carousel-next>
                                <span
                                    class="text-gray-400 hover:text-gray-900 dark:hover:text-white group-focus:text-gray-900 dark:group-focus:text-white">
                                    <svg class="rtl:rotate-180 w-5 h-5" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                                    </svg>
                                    <span class="sr-only">Next</span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Gallery Desa --}}
            <div class="mt-5 md:flex md:gap-10 grid gap-3 bg-white md:w-[95%] p-3 md:py-5 md:px-8 rounded-xl md:mx-auto">
                <div class="text-center md:grid md:gap-3 md:w-[35%] md:self-center">
                    <h1 class="font-semibold text-2xl text-primary md:font-bold md:text-4xl">Galeri Desa</h1>
                    <h3 class="font-medium text-base md:text-xl">Menampilkan kegiatan-kegiatan yang berlangsung di Desa
                    </h3>
                    <div
                        class="hidden md:block w-full ring-1 group hover:bg-primary ring-primary p-3 text-center rounded-xl cursor-pointer">
                        <h1 class="font-semibold text-primary text-base group-hover:text-slate-100">Lihat lebih banyak</h1>
                    </div>
                </div>
                <div class="grid gap-3 md:w-[75%]">
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image.jpg" alt="">
                        </div>
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-1.jpg" alt="">
                        </div>
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-2.jpg" alt="">
                        </div>
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg" alt="">
                        </div>
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg" alt="">
                        </div>
                        <div>
                            <img class="h-auto max-w-full rounded-lg"
                                src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg" alt="">
                        </div>
                    </div>
                    <div
                        class="md:hidden w-full ring-1 group hover:bg-primary ring-primary p-3 text-center rounded-xl cursor-pointer">
                        <h1 class="font-semibold text-primary text-base group-hover:text-slate-100">Lihat lebih banyak</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const scroll = document.querySelector('#navbar');
        window.addEventListener('scroll', function(e) {
            let windoww = window.scrollY
            if (windoww > 90) {
                scroll.classList.remove('md:bg-transparent', 'md:w-full', 'md:fixed');
                scroll.classList.add('md:bg-primary', 'md:fixed', 'md:w-full');
            } else {
                scroll.classList.add('md:bg-transparent', 'md:w-full');
                scroll.classList.remove('md:bg-primary', 'md:fixed');
            }
        });
        const container = document.querySelector('#container');
        const items = document.querySelectorAll('#item');

        container.addEventListener('scroll', () => {
            let containerCenter = container.scrollLeft + container.offsetWidth / 2;

            let closestItem = null;
            let closestDistance = Infinity;

            items.forEach(item => {
                let itemCenter = item.offsetLeft + item.offsetWidth / 2;
                let distance = Math.abs(containerCenter - itemCenter);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestItem = item;
                }
            });

            items.forEach(item => {
                item.classList.remove("scale-100", "opacity-100");
                item.classList.add("scale-90", "opacity-60");
            });

            closestItem.classList.remove("scale-90", "opacity-60");
            closestItem.classList.add("scale-100", "opacity-100");
        });


        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('container');
            const items = container.querySelectorAll('#item');
            const indicator = document.getElementById('scroll-indicator');
            indicator.innerHTML = ''; // Kosongkan dulu

            // Buat dot sesuai jumlah item
            items.forEach((_, idx) => {
                const dot = document.createElement('span');
                dot.className =
                    'w-2 h-2 rounded-full bg-gray-400 indicator-dot transition-all duration-300';
                indicator.appendChild(dot);
            });

            const dots = indicator.querySelectorAll('.indicator-dot');

            function updateIndicator() {
                const scrollLeft = container.scrollLeft;
                const itemWidth = items[0].offsetWidth + 20; // 20 = gap-5 (5*4px)
                const activeIndex = Math.round(scrollLeft / itemWidth);

                dots.forEach((dot, idx) => {
                    dot.classList.toggle('bg-primary', idx === activeIndex);
                    dot.classList.toggle('bg-gray-400', idx !== activeIndex);
                });
            }

            container.addEventListener('scroll', updateIndicator);
            updateIndicator(); // Inisialisasi
        });

        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('berita-carousel');
            const items = container.querySelectorAll('#item-berita');
            const indicator = document.getElementById('berita-indicator');
            indicator.innerHTML = ''; // Kosongkan dulu

            // Buat dot sesuai jumlah item
            items.forEach((_, idx) => {
                const dot = document.createElement('span');
                dot.className =
                    'w-2 h-2 rounded-full bg-gray-400 indicator-dot transition-all duration-300';
                indicator.appendChild(dot);
            });

            const dots = indicator.querySelectorAll('.indicator-dot');

            function updateIndicator() {
                const scrollLeft = container.scrollLeft;
                const itemWidth = items[0].offsetWidth + 20; // 20 = gap-5 (5*4px)
                const activeIndex = Math.round(scrollLeft / itemWidth);

                dots.forEach((dot, idx) => {
                    dot.classList.toggle('bg-primary', idx === activeIndex);
                    dot.classList.toggle('bg-gray-400', idx !== activeIndex);
                });
            }

            container.addEventListener('scroll', updateIndicator);
            updateIndicator(); // Inisialisasi
        });
    </script>
@endsection
