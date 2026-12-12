<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Komputer - Tailwind v4 + PHP</title>
    <link rel="stylesheet" href="./assets/css/output.css?v=<?= filemtime('assets/css/output.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&display=swap" rel="stylesheet">
</head>

<body class="bg-[#F5F2E7] text-[#1c2421]">
    <div class="grid grid-cols-3 shadow-sm p-[24px] bg-white h-[67px]">
        <div class="flex items-center gap-[12px] mt-[-8px]">
            <div class="w-[34px] h-[34px]">
                <img src="/assets/image/logo.png" alt="">
            </div>
            <div class="font-serif font-bold italic text-[20px]">
                Immanuel Library
            </div>
        </div>
        <div class="grid grid-cols-3 text-[14px] font-medium">
            <div class="pl-[12px] text-color-immalib-green-cyan text-right">Beranda</div>
            <div class="text-[#66695a] text-center">Katalog Buku</div>
            <div class="text-[#66695a] text-left">Penulis</div>
        </div>
        <div class="grid grid-cols-2">
            <div></div>
            <div class="grid grid-cols-2 pl-[56px] text-[13px] font-bold mt-[-6px]">
                <div class="text-right">
                    <button class="border border-immalib-green-cyan text-immalib-green-cyan rounded-[4px] w-[68px] h-[32px]">Masuk</button>
                </div>
                <div class="text-left pl-[12px]">
                    <button class="bg-immalib-green-cyan text-white rounded-[4px] w-[68px] h-[32px]">Daftar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 px-34 py-[70px] items-center">
        <div class="pr-[30px]">
            <div class="inline-block border-y border-immalib-green-cyan py-[4px] mb-[20px]">
                <h5 class="text-[11px] tracking-[2px] text-color-immalib-green-cyan font-mono">SISTEM MANAJEMEN PERPUSTAKAAN</h5>
            </div>
            <h1 class="font-serif text-[44px] font-bold leading-[1.15] mb-[20px]">
                Kelola Koleksi Buku Sekolah <span class="italic text-immalib-green-cyan">Lebih Rapi & Modern</span>
            </h1>
            <p class="text-[14px] text-[#66695a] leading-[1.6] mb-[28px]">
                Perpustakaan Digital membantu murid dan staf mencatat, meminjam, dan mengelola koleksi buku secara terpusat, cepat, dan mudah diakses kapan saja.
            </p>
            <div class="flex gap-[12px] text-[13px]">
                <button class="bg-immalib-green-cyan text-white px-[20px] py-[10px] rounded-[4px]">
                    Masuk ke Akun
                </button>
                <button class="border border-immalib-green-cyan text-immalib-green-cyan px-[20px] py-[10px] rounded-[4px]">
                    Lihat Katalog Buku
                </button>
            </div>
        </div>
        <div class="flex justify-end">
            <img class="w-[370px]" src="/assets/image/hero.png" alt="">
        </div>
    </div>

    <div class="grid grid-cols-4 gap-[20px] px-34 mb-[80px]">
        <div class="bg-[#EAE2CC] rounded-[6px] py-[20px] text-center">
            <div class="text-[32px] font-bold text-[#000000]">1.240</div>
            <div class="text-[12px] text-[#66695a] mt-[4px]">Total Judul Buku</div>
        </div>
        <div class="bg-[#EAE2CC] rounded-[6px] py-[20px] text-center">
            <div class="text-[32px] font-bold text-[#000000]">18</div>
            <div class="text-[12px] text-[#66695a] mt-[4px]">Kategori Buku</div>
        </div>
        <div class="bg-[#EAE2CC] rounded-[6px] py-[20px] text-center">
            <div class="text-[32px] font-bold text-[#000000]">64</div>
            <div class="text-[12px] text-[#66695a] mt-[4px]">Penulis Terdaftar</div>
        </div>
        <div class="bg-[#EAE2CC] rounded-[6px] py-[20px] text-center">
            <div class="text-[32px] font-bold text-[#000000]">312</div>
            <div class="text-[12px] text-[#66695a] mt-[4px]">Anggota Aktif</div>
        </div>
    </div>

    <div class="px-34 mb-[90px]">
        <div class="text-center mb-[40px]">
            <h2 class="font-serif text-[28px] font-bold mb-[8px]">Kenapa Pakai Perpustakaan Digital?</h2>
            <p class="text-[13px] text-[#66695a]">Fitur inti yang akan kita bangun bertahap sepanjang semester ini.</p>
        </div>
        <div class="grid grid-cols-3 gap-[24px]">
            <div class="border border-[#E6E0D0] rounded-[6px] p-[28px]">
                <div class="w-[38px] h-[38px] bg-[#EAE2CC] text-immalib-green-cyan rounded-[4px] flex items-center justify-center mb-[18px]">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 19.5A2.5 2.5 0 0 0 6.5 22H20V2H6.5A2.5 2.5 0 0 0 4 4.5v15z" />
                    </svg>
                </div>
                <h3 class="font-bold text-[15px] mb-[8px]">Manajemen Buku</h3>
                <p class="text-[13px] text-[#66695a] leading-[1.6]">
                    Tambah, ubah, dan kelola data buku beserta kategorinya dengan mudah.
                </p>
            </div>
            <div class="border border-[#E6E0D0] rounded-[6px] p-[28px]">
                <div class="w-[38px] h-[38px] bg-[#EAE2CC] text-immalib-green-cyan rounded-[4px] flex items-center justify-center mb-[18px]">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                    </svg>
                </div>
                <h3 class="font-bold text-[15px] mb-[8px]">Data Penulis</h3>
                <p class="text-[13px] text-[#66695a] leading-[1.6]">
                    Satu buku dapat memiliki beberapa penulis, dan satu penulis dapat menulis banyak buku.
                </p>
            </div>
            <div class="border border-[#E6E0D0] rounded-[6px] p-[28px]">
                <div class="w-[38px] h-[38px] bg-[#EAE2CC] text-immalib-green-cyan rounded-[4px] flex items-center justify-center mb-[18px]">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-[15px] mb-[8px]">Manajemen Pengguna</h3>
                <p class="text-[13px] text-[#66695a] leading-[1.6]">
                    Setiap pengguna memiliki peran (admin/member) dan profil masing-masing.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 border-t border-[#E6E0D0] px-[40px] py-[20px] text-[12px] text-[#66695a] font-mono">
        <div>
            © 2026 Perpustakaan Digital - SMK Kristen Immanuel Pontianak
        </div>
        <div class="text-right">
            Dibangun dengan HTML, CSS & PHP
        </div>
    </div>
</body>

</html>