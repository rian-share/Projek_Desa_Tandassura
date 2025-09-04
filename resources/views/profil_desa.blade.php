@extends('layout.master')
@section('content')
    <div class=" mx-auto px-2 mt-20 md:mt-25 lg:mt-23">
        <div class="grid">
            {{-- visi misi desa --}}
            {{-- <div class="flex rounded-lg overflow-hidden bg-primary border-black">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCvho_WhiZAKcPGhbVGjyUUp7bZgslIllaEQ&s"
                    alt="" class="w-[40%] h-36">
                <div class="bg-primary/5 grid justify-center items-center w-[60%]">
                    <h1 class="w-fit h-fit font-semibold text-xl">Jhon Doe,S.kom</h1>
                    <h1 class="border w-fit">"Desa Tandassura bisa, ayo bangun desa tandassura"</h1>
                </div>
            </div> --}}
            <div class="h-0 overflow-hidden md:mt-5 lg:mt-0 md:h-fit md:w-full lg:w-[830px] lg:h-fit mx-auto relative">
                <div class="grid w-1/2 absolute top-1/2 -translate-y-1/2">
                    <h1 class="text-primary text-3xl font-bold text-center animate-jedug">Silahkan Baca Profil dari desa
                        tandassura</h1>
                    <div class="shadow-2xl rounded-full w-fit mx-auto bg-primary flex animate-jedug">
                        <i class='bx bx-right-arrow-alt text-white text-6xl text-center self-center '></i>
                    </div>
                </div>
                <div class="grid w-1/2 absolute top-1/2 -translate-y-1/2 right-0">
                    <h1 class="text-primary text-3xl font-bold text-center animate-jedug">Terima kasih sudah membaca profil
                        desa kami</h1>
                    <div class="shadow-2xl rounded-full w-fit mx-auto bg-primary flex animate-jedug">
                        <i class='bx bx-happy text-primary text-6xl'></i>
                    </div>
                </div>
                <div id="flipbook" class="shadow-2xl">
                    {{-- Cover --}}
                    <div
                        class="shadow-2xl page bg-no-repeat bg-cover bg-[url('https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_640/v1626007298/pprtjkgjudhlkksoppvv.jpg')]">
                        <div
                            class=" backdrop-brightness-70 text-2xl w-full h-full grid justify-center items-center relative">
                            <div class="grid absolute right-1/2 translate-x-1/2 top-40 gap-2 ">
                                <img src="{{ asset('IMG/Lambang_Kabupaten_Polewali_Mandar-removebg-preview.png') }}"
                                    alt="" class="md:w-14 md:h-16 mx-auto">
                                <h1 class="text-[12px] font-medium self-center">Kabupaten Polewali Mandar</h1>
                                <hr class="w-full -mt-1">
                            </div>
                            <h1 class="font-bold text-center">Selamat Datang Di Profil desa Tandasurra</h1>
                        </div>
                    </div>
                    <div class="page shadow-xl rounded-xl bg-no-repeat bg-cover bg-slate-100">
                        <div class="flex relative items-center h-full px-2">
                            <div class= "h-fit shadow-xl rounded-xl">
                                {{-- judul --}}
                                {{-- <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="absolute -top-7">
                                    <path fill="#4F86B4"
                                        d="M15.7,-29.3C21.6,-13.7,28.6,-10,38.6,0.1C48.6,10.1,61.5,26.5,57.2,32C52.8,37.5,31.3,32,14.6,36.6C-2.1,41.1,-13.8,55.7,-27,58C-40.2,60.2,-54.9,50.2,-60.5,36.7C-66.1,23.3,-62.7,6.4,-55.9,-5.9C-49,-18.3,-38.8,-26.2,-28.9,-41.1C-19,-56,-9.5,-77.9,-2.3,-75.2C4.9,-72.4,9.7,-44.9,15.7,-29.3Z"
                                        transform="translate(100 100)" />
                                </svg> --}}
                                <div class="w-full h-fit px-3 mb-3">
                                    <h1 class="text-5xl w-fit mx-auto text-primary font-bold mb-2 ">VISI</h1>
                                    <hr class="border-gray-500 border-1 rounded-xl w-[80%] mx-auto">
                                </div>
                                {{-- isi --}}
                                <div class="px-5 py-3">
                                    <span class="text-black">"Bekerja cerdas, bekerja nyata, dan bekerja jangan korupsi kita
                                        bangun desa ini
                                        menjadi desa yang jauh lebih baik"</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="page shadow-xl rounded-xl bg-no-repeat bg-cover bg-slate-100">
                        <div class="flex relative items-center h-full px-2">
                            <div class= "shadow-xl rounded-xl max-h-[90%] overflow-hidden pb-5">
                                {{-- judul --}}

                                {{-- <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="absolute -top-7">
                                    <path fill="#4F86B4"
                                        d="M15.7,-29.3C21.6,-13.7,28.6,-10,38.6,0.1C48.6,10.1,61.5,26.5,57.2,32C52.8,37.5,31.3,32,14.6,36.6C-2.1,41.1,-13.8,55.7,-27,58C-40.2,60.2,-54.9,50.2,-60.5,36.7C-66.1,23.3,-62.7,6.4,-55.9,-5.9C-49,-18.3,-38.8,-26.2,-28.9,-41.1C-19,-56,-9.5,-77.9,-2.3,-75.2C4.9,-72.4,9.7,-44.9,15.7,-29.3Z"
                                        transform="translate(100 100)" />
                                </svg> --}}

                                <div class="w-full px-3 mb-3">
                                    <h1 class="text-5xl w-fit mx-auto text-primary font-bold mb-2 ">MISI</h1>
                                    <hr class="border-gray-500 border-1 rounded-xl w-[80%] mx-auto">
                                </div>
                                {{-- isi --}}
                                <div class="px-5 max-h-[450px] overflow-y-scroll none-scroll">

                                    <p class="text-black text-sm">1.Bersama sama dengan seluruh komponen masyarakat
                                        menuju
                                        desa yang tertib dan terus
                                        membangun
                                    </p>
                                    <p class="text-black text-sm">2.Mewujudkan harmonisasi antar kelembagaan dan antar
                                        warga
                                        desa sehingga terjalin sinergitas kinerja yang optimal
                                    </p>
                                    <p class="text-black text-sm">3.Bersinergi dalam peningkatan kemampuan SDM yang
                                        kreatif
                                        dan inovatif melalui pengembangan kecakapan atau keterampilan masyarakat menuju
                                        kemajuan, kemandirian dan kesejahteraan
                                    </p>
                                    <p class="text-black text-sm">4.Mengintegrasikan atau menyatukan berbagai macam
                                        perbedaan yang ada dalam masyarakat baik sosial, budaya maupun agama
                                    </p>
                                    <p class="text-black text-sm">5.Melanjutkan Kegiatan Pembangunan yang terpadu dan
                                        berkesinambungan
                                    </p>
                                    <p class="text-black text-sm">6.Meningkatkan kualitas kehidupan beragama dalam
                                        mewujudkan masyarakat karang jaya yang beriman dan bertaqwa
                                    </p>
                                    <p class="text-black text-sm">7.Jujur dan akuntabilitas dalam setiap tindakan
                                    </p>
                                    <p class="text-black text-sm">8.Meningkatkan sistem keamanan terpadu berbasis
                                        masyarakat
                                    </p>
                                    <p class="text-black text-sm">9.Peduli atau peka terhadap permasalahan warga
                                        masyarakat
                                    </p>
                                    <p class="text-black text-sm">10.Meningkatkan kualitas dan kuantitas yang cerdas
                                        berdasarkan Sumber Daya Manusia (SDM) dalam pengelolaan potensi Desa Karang
                                        Jaya;
                                    </p>
                                    <p class="text-black text-sm">11.Meningkatkan pengembangan sektor pertanin,
                                        perkebunan,
                                        Peternakan dan industri kecil/industri rumah tangga untuk meningkatkan
                                        penghasilan
                                        masyarakat;
                                    </p>
                                    <p class="text-black text-sm">12.Meningkatkan pembangunan desa wisata, dan
                                        pemanfaatan
                                        sumber daya alam;
                                    </p>
                                    <p class="text-black text-sm">13.Prima dan optimalisasi pelayanan umum yang
                                        berkeadilan
                                        bagi seluruh masyarakat desa Karang jaya
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="page shadow-xl rounded-xl bg-no-repeat bg-cover bg-slate-100">
                        <div class="flex relative items-center h-full px-2">
                            <div class= "h-fit shadow-xl rounded-xl">
                                {{-- judul --}}

                                {{-- <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="absolute -top-7">
                                    <path fill="#4F86B4"
                                        d="M15.7,-29.3C21.6,-13.7,28.6,-10,38.6,0.1C48.6,10.1,61.5,26.5,57.2,32C52.8,37.5,31.3,32,14.6,36.6C-2.1,41.1,-13.8,55.7,-27,58C-40.2,60.2,-54.9,50.2,-60.5,36.7C-66.1,23.3,-62.7,6.4,-55.9,-5.9C-49,-18.3,-38.8,-26.2,-28.9,-41.1C-19,-56,-9.5,-77.9,-2.3,-75.2C4.9,-72.4,9.7,-44.9,15.7,-29.3Z"
                                        transform="translate(100 100)" />
                                </svg> --}}

                                <div class="w-full h-fit px-3 mb-3">
                                    <h1 class="text-5xl w-fit mx-auto text-primary font-bold mb-2 ">VISI</h1>
                                    <hr class="border-gray-500 border-1 rounded-xl w-[80%] mx-auto">
                                </div>
                                {{-- isi --}}
                                <div class="px-5 py-3">
                                    <span class="text-black">"Bekerja cerdas, bekerja nyata, dan bekerja jangan korupsi kita
                                        bangun desa ini
                                        menjadi desa yang jauh lebih baik"</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="page shadow-xl rounded-xl bg-no-repeat bg-cover bg-slate-100">
                        <div class="flex relative items-center h-full px-2">
                            <div class= "h-fit shadow-xl rounded-xl">
                                {{-- judul --}}

                                {{-- <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="absolute -top-7">
                                    <path fill="#4F86B4"
                                        d="M15.7,-29.3C21.6,-13.7,28.6,-10,38.6,0.1C48.6,10.1,61.5,26.5,57.2,32C52.8,37.5,31.3,32,14.6,36.6C-2.1,41.1,-13.8,55.7,-27,58C-40.2,60.2,-54.9,50.2,-60.5,36.7C-66.1,23.3,-62.7,6.4,-55.9,-5.9C-49,-18.3,-38.8,-26.2,-28.9,-41.1C-19,-56,-9.5,-77.9,-2.3,-75.2C4.9,-72.4,9.7,-44.9,15.7,-29.3Z"
                                        transform="translate(100 100)" />
                                </svg> --}}

                                <div class="w-full h-fit px-3 mb-3">
                                    <h1 class="text-5xl w-fit mx-auto text-primary font-bold mb-2 ">VISI</h1>
                                    <hr class="border-gray-500 border-1 rounded-xl w-[80%] mx-auto">
                                </div>
                                {{-- isi --}}
                                <div class="px-5 py-3">
                                    <span class="text-black">"Bekerja cerdas, bekerja nyata, dan bekerja jangan korupsi kita
                                        bangun desa ini
                                        menjadi desa yang jauh lebih baik"</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="shadow-2xl page bg-no-repeat bg-cover bg-[url('https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_640/v1626007298/pprtjkgjudhlkksoppvv.jpg')]">
                        <div
                            class=" backdrop-brightness-70 text-2xl w-full h-full grid justify-center items-center relative">
                            <div class="grid absolute right-1/2 translate-x-1/2 top-40 gap-2 ">
                                <img src="{{ asset('IMG/Lambang_Kabupaten_Polewali_Mandar-removebg-preview.png') }}"
                                    alt="" class="md:w-14 md:h-16 mx-auto">
                                <h1 class="text-[12px] font-medium self-center">Kabupaten Polewali Mandar</h1>
                                <hr class="w-full -mt-1">
                            </div>
                            <h1 class="font-bold text-center">Makasih sudah mengunjungi website kami</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex md:hidden flex-wrap justify-center gap-3 mt-3">
                <!-- Modal toggle -->
                <button data-modal-target="default-modal" data-modal-toggle="default-modal"
                    class="block text-primary hover:text-white shadow-lg bg-white w-[45%] hover:bg-teal-500 cursor-pointer  focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-xl text-lg p-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    type="button">
                    Visi
                </button>
                <!-- Main modal -->
                <div id="default-modal" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Visi
                                </h3>

                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
                                    “Bekerja Keras, bekerja Cerdas, dan Bekerja Ikhlas, Membangun Desa tandassura menjadi
                                    desa yang jauh lebih baik .”
                                </p>
                            </div>
                            <!-- Modal footer -->
                            <div
                                class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                <button data-modal-hide="default-modal" type="button"
                                    class="text-white bg-primary hover:bg-teal-500 focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button data-modal-target="default-modal-2" data-modal-toggle="default-modal-2"
                    class="block hover:text-white text-primary bg-white shadow-lg  w-[45%] hover:bg-teal-500 cursor-pointer  focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-xl text-lg p-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    type="button">
                    Misi
                </button>
                <!-- Main modal -->
                <div id="default-modal-2" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Misi
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal-2">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <div class="text-base leading-relaxed text-gray-500 dark:text-gray-400 none-scroll ">
                                    <p>1.Bersama sama dengan seluruh komdivonen masyarakat menuju desa yang tertib dan terus
                                        membangun</p>
                                    <p>2.Mewujudkan harmonisasi antar kelembagaan dan antar warga desa sehingga terjalin
                                        sinergitas kinerja yang optimal</p>
                                    <p>3.Bersinergi dalam peningkatan kemampuan SDM yang kreatif dan inovatif melalui
                                        pengembangan kecakapan atau keterampilan masyarakat menuju kemajuan, kemandirian dan
                                        kesejahteraan</p>
                                    <p>4.Mengintegrasikan atau menyatukan berbagai macam perbedaan yang ada dalam masyarakat
                                        baik
                                        sosial, budaya maupun agama</p>
                                    <p>5.Melanjutkan Kegiatan Pembangunan yang terpadu dan berkesinambungan</p>
                                    <p> 6.Meningkatkan kualitas kehidupan beragama dalam mewujudkan masyarakat karang jaya
                                        yang
                                        beriman dan bertaqwa</p>
                                    <p> 7.Jujur dan akuntabilitas dalam setiap tindakan</p>
                                    <p>8.Meningkatkan sistem keamanan terpadu berbasis masyarakat</p>
                                    <p>9.Peduli atau peka terhadap permasalahan warga masyarakat</p>
                                    <p>10.Meningkatkan kualitas dan kuantitas yang cerdas berdasarkan Sumber Daya Manusia
                                        (SDM)
                                        dalam pengelolaan potensi Desa Karang Jaya;</p>
                                    <p>11.Meningkatkan pengembangan sektor pertanin, perkebunan, Peternakan dan industri
                                        kecil/industri rumah tangga untuk meningkatkan penghasilan masyarakat;</p>
                                    <p>12.Meningkatkan pembangunan desa wisata, dan pemanfaatan sumber daya alam;</p>
                                    <p>13.Prima dan optimalisasi pelayanan umum yang berkeadilan bagi seluruh masyarakat
                                        desa
                                        Karang jaya</p>
                                </div>
                            </div>
                            <!-- Modal footer -->
                            <div
                                class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                <button data-modal-hide="default-modal-2" type="button"
                                    class="text-white hover:text-white bg-primary lg2xl  hover:bg-teal-500 focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button data-modal-target="default-modal-3" data-modal-toggle="default-modal-3"
                    class="block text-primary hover:text-white bg-white shadow-lg  w-[45%] hover:bg-teal-500 cursor-pointer  focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-xl text-lg p-8 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    type="button">
                    Bagan Desa
                </button>
                <!-- Main modal -->
                <div id="default-modal-3" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Bagan Desa
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal-3">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <div class="bg-gray-500 p-3 rounded-lg w-fit mx-auto">
                                    <p class="text-slate-100 text-lg font-semibold">NotFound!</p>
                                </div>
                            </div>
                            <!-- Modal footer -->
                            <div
                                class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                <button data-modal-hide="default-modal-3" type="button"
                                    class="text-white bg-primary hover:bg-teal-500 focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button data-modal-target="default-modal-4" data-modal-toggle="default-modal-4"
                    class="block text-primary hover:text-white  bg-white shadow-lg w-[45%] hover:bg-teal-500 cursor-pointer  focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-xl text-lg p-5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    type="button">
                    Sejarah Desa
                </button>
                <!-- Main modal -->
                <div id="default-modal-4" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Sejarah Desa
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal-4">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <div class="bg-gray-500 p-3 rounded-lg w-fit mx-auto">
                                    <p class="text-slate-100 text-lg font-semibold">NotFound!</p>
                                </div>
                            </div>
                            <!-- Modal footer -->
                            <div
                                class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                                <button data-modal-hide="default-modal-4" type="button"
                                    class="text-white bg-primary hover:bg-teal-800 focus:ring-4 focus:outline-none focus:ring-teal-500 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2 shadow md:hidden">
                <div
                    class="grid md:mt-5 gap-3 md:w-full bg-slate shadow-[0px_10px_10px_rgba(0,0,0,.5)] px-2 py-5 rounded-lg">
                    <h1 class="text-primary text-center font-bold text-xl md:text-3xl">Peta Lokasi Desa</h1>
                    <iframe
                        class="w-full h-72 sm:h-72 md:h-96 md:px-5 md:pb-5 lg:h-96 xl:aspect-video xl:h-full rounded-lg"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24807.656563996537!2d118.95433476923955!3d-3.4708167762224185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d94bc6a9442864b%3A0x400af5c49a860c33!2sTandasura%2C%20Kec.%20Limboro%2C%20Kabupaten%20Polewali%20Mandar%2C%20Sulawesi%20Barat!5e1!3m2!1sid!2sid!4v1756119644504!5m2!1sid!2sid"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="grid mt-8 justify-center gap-3">
                    <div class="text-primary">
                        <h1 class="text-center font-semibold text-2xl">Geografis Desa</h1>
                    </div>
                    <div class="md:flex md:w-full">
                        <div class="flex gap-5 justify-center md:w-1/2">
                            <img src="{{ asset('IMG/Desa-Digital-Indonesia-removebg-preview.png') }}" alt=""
                                class="w-1/2 h-auto ">
                            <div class="grid">
                                <div class="text-black">
                                    <h3>luas</h3>
                                    <h1 class="font-bold">0 m</h1>
                                </div>
                                <div class="text-black">
                                    <h3>Jumlah Penduduk</h3>
                                    <h1 class="font-bold">2.954</h1>
                                </div>
                            </div>
                        </div>
                        <div
                            class="text-black shadow-[0px_5px_10px_rgba(0,0,0,.25)] mt-3 bg-white px-5 pt-3 pb-8 rounded-xl md:w-1/2">
                            <div class="flex gap-15 border-b mt-3 pb-3">
                                <h1 class="font-semibold">Utara</h1>
                                <h3>Taman nasional desa Tandassura</h3>
                            </div>
                            <div class="flex gap-15 border-b mt-3 pb-3">
                                <h1 class="font-semibold">Selatan</h1>
                                <h3>Desa Bonde</h3>
                            </div>
                            <div class="flex gap-15 border-b mt-3 pb-3">
                                <h1 class="font-semibold">Barat</h1>
                                <h3>Desa Lampoko</h3>
                            </div>
                            <div class="flex gap-15 border-b mt-3 pb-3">
                                <h1 class="font-semibold">Timur</h1>
                                <h3>Desa labuang</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- mode dekstop --}}
            <div class="mt-19 w-full hidden md:block bg-primary/20 relative">
                <h1 class="text-white bg-primary md:text-xl lg:text-3xl font-bold w-fit px-5 py-8 rounded-2xl -translate-x-1/2 absolute -top-17  left-1/2 ">Peta Lokasi Desa</h1>
                <div class="flex w-full pt-10 items-center px-10 pb-5 justify-center h-fit gap-8">
                    <div class="w-1/2 text-black bg-white p-5 rounded-2xl shadow-[0px_5px_5px_rgba(0,0,0,.5)] md:h-80 grid items-center">
                        <h1 class="font-bold text-lg">Batas Desa:</h1>
                        <div class="flex mx-3 lg:mx-1 justify-between">
                            <div class="grid gap-2 lg:gap-5">
                                <div>
                                    <h1 class="font-semibold text-sm lg:text-lg">Utara</h1>
                                    <h3 class="font-medium text-sm lg:text-lg">TAMAN NASIONAL KERINCI</h3>
                                </div>
                                <div>
                                    <h1 class="font-semibold text-sm lg:text-lg">Utara</h1>
                                    <h3 class="font-medium text-sm lg:text-lg">TAMAN NASIONAL KERINCI</h3>
                                </div>
                            </div>
                            <div class="grid gap-2 lg:gap-5">
                                <div>
                                    <h1 class="font-semibold text-sm lg:text-lg">Utara</h1>
                                    <h3 class="font-medium text-sm lg:text-lg">TAMAN NASIONAL KERINCI</h3>
                                </div>
                                <div>
                                    <h1 class="font-semibold text-sm lg:text-lg">Utara</h1>
                                    <h3 class="font-medium text-sm lg:text-lg">TAMAN NASIONAL KERINCI</h3>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-3 border-1 border-gray-300">
                        <div class="grid">
                            <div class="flex w-full justify-between p-1 gap-11">
                                <h1 class="font-bold text-lg lg:w-1/2 z">Luas Desa:</h1>
                                <h3 class="lg:text-lg lg:w-1/2">0 <span>m</span><sup>2</sup></h3>
                            </div>
                            <hr class="mt-1 border-1 border-gray-300">
                            <div class="flex w-full justify-between p-1 gap-11">
                                <h1 class="font-bold text-lg lg:w-1/2">Jumlah penduduk:</h1>
                                <h3 class="lg:text-lg lg:w-1/2">0 <span>Jiwa</span></h3>
                            </div>
                        </div>
                    </div>
                    <div class="h-fit overflow-hidden rounded-2xl w-1/2 self-center">
                        <iframe class="w-full border sm:h-72 md:h-80 rounded-lg"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24807.656563996537!2d118.95433476923955!3d-3.4708167762224185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d94bc6a9442864b%3A0x400af5c49a860c33!2sTandasura%2C%20Kec.%20Limboro%2C%20Kabupaten%20Polewali%20Mandar%2C%20Sulawesi%20Barat!5e1!3m2!1sid!2sid!4v1756119644504!5m2!1sid!2sid"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="mt-96"></div> --}}

@section('script')
    <script>
        const book = new St.PageFlip(document.getElementById("flipbook"), {
            width: 700,
            height: 1050,
            size: "stretch",
            // 🔥 Pengaturan untuk smooth flip
            flippingTime: 1000, // durasi animasi (ms) → default 1000, bisa diperpanjang jadi 1200–1500
            useMouseEvents: true, // bisa drag dengan mouse
            usePortrait: true, // mode portrait untuk layar kecil
            showCover: true, // cover depan tampil sendiri
            drawShadow: true, // bayangan halaman aktif
            autoSize: true, // menyesuaikan ukuran container otomatis
            startPage: 0, // mulai dari halaman depan
            maxShadowOpacity: 0.7, // bikin bayangan lebih nyata
            mobileScrollSupport: false
        });

        book.loadFromHTML(document.querySelectorAll("#flipbook .page"));
    </script>
@endsection

@endsection
