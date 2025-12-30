<?php

namespace Database\Seeders;

use App\Models\VillageProfile;
use Illuminate\Database\Seeder;

class VillageProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VillageProfile::create([
            'village_name' => 'Desa Contoh',
            'history' => 'Desa Contoh didirikan pada tahun 1950 dan memiliki sejarah panjang sebagai desa yang berkembang pesat. Desa ini terletak di daerah yang strategis dan memiliki potensi alam yang melimpah.',
            'vision' => 'Menjadi desa yang maju, mandiri, dan sejahtera dengan memanfaatkan potensi alam dan sumber daya manusia yang berkualitas.',
            'mission' => 'Meningkatkan kesejahteraan masyarakat melalui pembangunan infrastruktur, pendidikan, dan ekonomi yang berkelanjutan.',
            'organizational_structure' => 'Struktur organisasi desa terdiri dari Kepala Desa, Sekretaris Desa, dan berbagai kepala urusan yang menangani bidang masing-masing.',
            'head_of_village' => 'Bapak Soekarno',
            'welcome_message' => 'Selamat datang di website resmi Desa Contoh. Kami berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat.',
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613!3d-6.1753924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f24d48f097c1%3A0x3c0e8b0b0b0b0b0b!2sJakarta!5e0!3m2!1sen!2sid!4v1234567890123',
            'address' => 'Jl. Raya Desa No. 123, Kecamatan Contoh, Kabupaten Contoh, Provinsi Contoh',
            'phone' => '021-12345678',
            'email' => 'info@desacontoh.com',
        ]);
    }
}
