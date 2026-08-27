@extends('layouts.layouts-landing')

@section('title', 'About')

@section('content')
    <section>
        <div class="font-sans bg-white p-4 py-[80px]">
            <div class="md:max-w-5xl max-w-xl mx-auto">
                <h1 class="text-3xl font-bold text-center mb-20">About Us</h1>
                <div class="grid md:grid-cols-2 gap-12">

                    <div class="text-left">
                        <h2 class="text-gray-800 text-2xl font-bold mb-4">Git'Store</h2>
                        <p class="mb-4 text-sm text-gray-500">Gitstore adalah toko yang bergerak di bidang penjualan kaos
                            polos serta jasa sablon kaos custom. Berdiri sejak tahun 2018 sebagai toko offline, Gitstore
                            awalnya melayani pelanggan di sekitar lokasi fisiknya dengan menyediakan kaos polos berkualitas
                            dan layanan sablon satuan hingga partai besar, seperti untuk komunitas, event, maupun kebutuhan
                            bisnis.</p>
                        <p class="text-sm text-gray-500">
                            Memahami perkembangan tren belanja dan meningkatnya permintaan dari luar daerah, Gitstore mulai
                            melakukan ekspansi ke platform online pada tahun 2020. Melalui penjualan daring via marketplace,
                            media sosial, Gitstore memperluas jangkauan pasarnya ke seluruh Indonesia.</p>

                    </div>
                    <div class="max-h-72">
                        <img src="{{ asset('img/2.jpg') }}" alt="Placeholder Image"
                            class="rounded-lg object-contain w-full h-full" />
                    </div>
                </div>
                <hr class="border-gray-300 my-12" />
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="max-h-72 max-md:order-1">
                        <img src="{{ asset('img/katalog1.jpg') }}"
                            alt="Placeholder Image" class="rounded-lg object-contain w-full h-full" />
                    </div>
                    <div class="text-left">
                        <h2 class="text-gray-800 text-2xl font-bold mb-4">Git'Store</h2>
                        <p class="mb-4 text-sm text-gray-500">Kini, Gitstore dikenal sebagai penyedia kaos polos dengan
                            bahan berkualitas (seperti cotton combed 30s) serta layanan sablon dengan berbagai teknik
                            seperti sablon plastisol, rubber, dan DTG. Dengan mengedepankan pelayanan yang responsif, hasil
                            sablon presisi, dan harga yang kompetitif, Gitstore telah menjadi pilihan banyak pelanggan dari
                            individu hingga perusahaan.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
