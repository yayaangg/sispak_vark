<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @return list<array{kode: string, nama_kategori: string, deskripsi: string}>
     */
    private function categories(): array
    {
        return [
            [
                'kode' => 'V',
                'nama_kategori' => 'Visual',
                'deskripsi' => 'Cenderung lebih mudah memahami informasi melalui gambar, diagram, grafik, peta, ilustrasi, dan representasi visual.',
            ],
            [
                'kode' => 'A',
                'nama_kategori' => 'Auditory',
                'deskripsi' => 'Cenderung lebih mudah memahami informasi melalui suara, penjelasan lisan, percakapan, tanya jawab, dan diskusi.',
            ],
            [
                'kode' => 'R',
                'nama_kategori' => 'Read/Write',
                'deskripsi' => 'Cenderung lebih mudah memahami informasi melalui membaca materi, teks, buku, artikel, serta menulis catatan.',
            ],
            [
                'kode' => 'K',
                'nama_kategori' => 'Kinesthetic',
                'deskripsi' => 'Cenderung lebih mudah memahami informasi melalui praktik, pengalaman, simulasi, contoh penerapan, dan aktivitas langsung.',
            ],
        ];
    }

    /**
     * @return list<array{kode_pertanyaan: string, pertanyaan: string, urutan: int}>
     */
    private function questions(): array
    {
        return [
            ['kode_pertanyaan' => 'Q01', 'urutan' => 1, 'pertanyaan' => 'Bagaimana cara yang akan kamu pilih ketika mencari lokasi tempat makan?'],
            ['kode_pertanyaan' => 'Q02', 'urutan' => 2, 'pertanyaan' => 'Bagaimana cara yang paling kamu sukai ketika mempelajari suatu petunjuk?'],
            ['kode_pertanyaan' => 'Q03', 'urutan' => 3, 'pertanyaan' => 'Bagaimana cara yang kamu pilih untuk memperoleh informasi mengenai kegiatan wisata?'],
            ['kode_pertanyaan' => 'Q04', 'urutan' => 4, 'pertanyaan' => 'Bagaimana cara yang paling membantu kamu memahami atau menerapkan informasi dalam situasi nyata?'],
            ['kode_pertanyaan' => 'Q05', 'urutan' => 5, 'pertanyaan' => 'Bagaimana cara yang paling kamu sukai ketika mempelajari materi atau menyelesaikan tugas?'],
            ['kode_pertanyaan' => 'Q06', 'urutan' => 6, 'pertanyaan' => 'Bagaimana cara yang kamu pilih untuk memahami berbagai pilihan penghematan?'],
            ['kode_pertanyaan' => 'Q07', 'urutan' => 7, 'pertanyaan' => 'Bagaimana cara yang paling kamu sukai ketika mempelajari permainan Sudoku?'],
            ['kode_pertanyaan' => 'Q08', 'urutan' => 8, 'pertanyaan' => 'Bagaimana cara yang paling kamu sukai ketika menjelaskan masalah kesehatan yang dihadapi?'],
            ['kode_pertanyaan' => 'Q09', 'urutan' => 9, 'pertanyaan' => 'Bagaimana cara yang kamu pilih ketika mempelajari program komputer baru?'],
            ['kode_pertanyaan' => 'Q10', 'urutan' => 10, 'pertanyaan' => 'Materi atau sumber belajar seperti apa yang paling membantu kamu ketika mempelajari sesuatu?'],
            ['kode_pertanyaan' => 'Q11', 'urutan' => 11, 'pertanyaan' => 'Bagaimana cara yang kamu pilih untuk memahami suatu proyek?'],
            ['kode_pertanyaan' => 'Q12', 'urutan' => 12, 'pertanyaan' => 'Bagaimana cara yang paling kamu sukai ketika mempelajari penggunaan kamera atau fitur barunya?'],
            ['kode_pertanyaan' => 'Q13', 'urutan' => 13, 'pertanyaan' => 'Materi atau metode pembelajaran seperti apa yang paling kamu sukai dalam suatu sesi presentasi?'],
            ['kode_pertanyaan' => 'Q14', 'urutan' => 14, 'pertanyaan' => 'Bentuk umpan balik seperti apa yang paling kamu sukai atas hasil pekerjaanmu?'],
            ['kode_pertanyaan' => 'Q15', 'urutan' => 15, 'pertanyaan' => 'Informasi seperti apa yang paling membantu kamu ketika memilih rumah atau apartemen?'],
            ['kode_pertanyaan' => 'Q16', 'urutan' => 16, 'pertanyaan' => 'Bagaimana cara yang kamu pilih ketika akan merakit sebuah meja?'],
        ];
    }

    /**
     * @return list<array{question: string, kode_ciri: string, category: string, teks_jawaban: string, cf_rule: float}>
     */
    private function options(): array
    {
        return [
            // Q01
            ['question' => 'Q01', 'kode_ciri' => 'K1', 'category' => 'K', 'cf_rule' => -0.5, 'teks_jawaban' => 'Mencari tempat makan itu berdasarkan tempat lain di sekitar situ yang sudah saya tahu'],
            ['question' => 'Q01', 'kode_ciri' => 'A1', 'category' => 'A', 'cf_rule' => 0.7, 'teks_jawaban' => 'Bertanya pada teman yang tahu arah tempat makan itu'],
            ['question' => 'Q01', 'kode_ciri' => 'R1', 'category' => 'R', 'cf_rule' => 0.4, 'teks_jawaban' => 'Menuliskan alamat lengkap dan daftar belokan yang harus saya ingat'],
            ['question' => 'Q01', 'kode_ciri' => 'V1', 'category' => 'V', 'cf_rule' => 0.6, 'teks_jawaban' => 'Menggunakan peta yang menunjukkan lokasi dari tempat makan itu'],

            // Q02
            ['question' => 'Q02', 'kode_ciri' => 'V2', 'category' => 'V', 'cf_rule' => 0.8, 'teks_jawaban' => 'Mengamati diagram petunjuknya'],
            ['question' => 'Q02', 'kode_ciri' => 'A2', 'category' => 'A', 'cf_rule' => -0.4, 'teks_jawaban' => 'Mendengar suara yang menjelaskan'],
            ['question' => 'Q02', 'kode_ciri' => 'R2', 'category' => 'R', 'cf_rule' => 0.7, 'teks_jawaban' => 'Membaca instruksi yang tertulis'],
            ['question' => 'Q02', 'kode_ciri' => 'K2', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Melihat tindakan orangnya'],

            // Q03
            ['question' => 'Q03', 'kode_ciri' => 'K3', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Melihat detail kegiatan dan aktivitas yang akan dilakukan'],
            ['question' => 'Q03', 'kode_ciri' => 'V3', 'category' => 'V', 'cf_rule' => 0.4, 'teks_jawaban' => 'Melihat petanya dan mengamati lokasi-lokasi turnya'],
            ['question' => 'Q03', 'kode_ciri' => 'R3', 'category' => 'R', 'cf_rule' => 0.6, 'teks_jawaban' => 'Membaca perincian jadwal kegiatan tur tersebut'],
            ['question' => 'Q03', 'kode_ciri' => 'A3', 'category' => 'A', 'cf_rule' => -0.5, 'teks_jawaban' => 'Bicara dengan pengelola atau peserta lain di tur itu'],

            // Q04
            ['question' => 'Q04', 'kode_ciri' => 'K4', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Aplikasi ilmu pada kondisi nyata yang dihadapi'],
            ['question' => 'Q04', 'kode_ciri' => 'A4', 'category' => 'A', 'cf_rule' => -0.4, 'teks_jawaban' => 'Berkomunikasi dengan orang dengan berdiskusi'],
            ['question' => 'Q04', 'kode_ciri' => 'R4', 'category' => 'R', 'cf_rule' => -0.4, 'teks_jawaban' => 'Penggunaan kata yang tepat dalam komunikasi tertulis'],
            ['question' => 'Q04', 'kode_ciri' => 'V4', 'category' => 'V', 'cf_rule' => 0.5, 'teks_jawaban' => 'Memahami informasi melalui gambar, ilustrasi, atau tampilan visual'],

            // Q05
            ['question' => 'Q05', 'kode_ciri' => 'A5', 'category' => 'A', 'cf_rule' => 0.2, 'teks_jawaban' => 'Berdiskusi bersama teman ataupun guru'],
            ['question' => 'Q05', 'kode_ciri' => 'V5', 'category' => 'V', 'cf_rule' => 0.5, 'teks_jawaban' => 'Mencari pola tertentu'],
            ['question' => 'Q05', 'kode_ciri' => 'K5', 'category' => 'K', 'cf_rule' => 0.5, 'teks_jawaban' => 'Menggunakan contoh dan penerapan'],
            ['question' => 'Q05', 'kode_ciri' => 'R5', 'category' => 'R', 'cf_rule' => 0.1, 'teks_jawaban' => 'Membaca buku, artikel dan diktat'],

            // Q06
            ['question' => 'Q06', 'kode_ciri' => 'K6', 'category' => 'K', 'cf_rule' => 0.5, 'teks_jawaban' => 'Mempertimbangkan contoh dari setiap cara penghematan berdasarkan kondisi keuangan saya'],
            ['question' => 'Q06', 'kode_ciri' => 'R6', 'category' => 'R', 'cf_rule' => -0.3, 'teks_jawaban' => 'Membaca brosur tertulis yang menjelaskan cara-cara berhemat secara detail'],
            ['question' => 'Q06', 'kode_ciri' => 'V6', 'category' => 'V', 'cf_rule' => -0.3, 'teks_jawaban' => 'Memakai grafik yang menunjukkan variasi pilihan dan jangka waktu yang dibutuhkan'],
            ['question' => 'Q06', 'kode_ciri' => 'A6', 'category' => 'A', 'cf_rule' => 0.4, 'teks_jawaban' => 'Bicara dengan ahli keuangan mengenai cara-cara berhemat yang bisa ditempuh'],

            // Q07
            ['question' => 'Q07', 'kode_ciri' => 'K7', 'category' => 'K', 'cf_rule' => 0.5, 'teks_jawaban' => 'Mencoba menyelesaikan beberapa kotak teka-teki sambil belajar pola'],
            ['question' => 'Q07', 'kode_ciri' => 'A7', 'category' => 'A', 'cf_rule' => -0.3, 'teks_jawaban' => 'Mendengarkan penjelasan seseorang tentang cara menyelesaikan sudoku'],
            ['question' => 'Q07', 'kode_ciri' => 'V7', 'category' => 'V', 'cf_rule' => -0.5, 'teks_jawaban' => 'Memakai diagram yang menjelaskan tahap, langkah dan strategi permainannya'],
            ['question' => 'Q07', 'kode_ciri' => 'R7', 'category' => 'R', 'cf_rule' => 0.4, 'teks_jawaban' => 'Membaca panduan tentang langkah-langkah dan strategi pemecahan sudoku'],

            // Q08
            ['question' => 'Q08', 'kode_ciri' => 'R8', 'category' => 'R', 'cf_rule' => 0.5, 'teks_jawaban' => 'Memberikan bacaan mengenai masalah yang saya hadapi'],
            ['question' => 'Q08', 'kode_ciri' => 'K8', 'category' => 'K', 'cf_rule' => -0.5, 'teks_jawaban' => 'Memakai alat peraga jantung untuk menunjukkan masalah yang saya hadapi'],
            ['question' => 'Q08', 'kode_ciri' => 'A8', 'category' => 'A', 'cf_rule' => 0.7, 'teks_jawaban' => 'Menguraikan masalah yang saya hadapi'],
            ['question' => 'Q08', 'kode_ciri' => 'V8', 'category' => 'V', 'cf_rule' => 0.5, 'teks_jawaban' => 'Menunjukkan diagram mengenai masalah yang saya hadapi'],

            // Q09
            ['question' => 'Q09', 'kode_ciri' => 'R9', 'category' => 'R', 'cf_rule' => 0.7, 'teks_jawaban' => 'Membaca instruksi tertulis pada petunjuknya'],
            ['question' => 'Q09', 'kode_ciri' => 'A9', 'category' => 'A', 'cf_rule' => 0.4, 'teks_jawaban' => 'Bicara dengan orang yang paham tentang program itu'],
            ['question' => 'Q09', 'kode_ciri' => 'K9', 'category' => 'K', 'cf_rule' => 0.5, 'teks_jawaban' => 'Langsung mencoba dan belajar dari kesalahan'],
            ['question' => 'Q09', 'kode_ciri' => 'V9', 'category' => 'V', 'cf_rule' => 0.5, 'teks_jawaban' => 'Mengikuti diagram pada buku petunjuknya'],

            // Q10
            ['question' => 'Q10', 'kode_ciri' => 'K10', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Video cara melakukan atau membuat sesuatu'],
            ['question' => 'Q10', 'kode_ciri' => 'V10', 'category' => 'V', 'cf_rule' => -0.2, 'teks_jawaban' => 'Desain dan fitur visual yang menarik'],
            ['question' => 'Q10', 'kode_ciri' => 'R10', 'category' => 'R', 'cf_rule' => 0.0, 'teks_jawaban' => 'Uraian tertulis, daftar dan penjelasan yang menarik'],
            ['question' => 'Q10', 'kode_ciri' => 'A10', 'category' => 'A', 'cf_rule' => 0.4, 'teks_jawaban' => 'Situs dengan suara, siaran internet atau wawancara'],

            // Q11
            ['question' => 'Q11', 'kode_ciri' => 'V11', 'category' => 'V', 'cf_rule' => 0.6, 'teks_jawaban' => 'Diagram yang berisi tahap-tahap proyek itu lengkap dengan bagan berisi manfaat dan biayanya'],
            ['question' => 'Q11', 'kode_ciri' => 'R11', 'category' => 'R', 'cf_rule' => 0.4, 'teks_jawaban' => 'Laporan tertulis yang menjelaskan bagian utama proyek tersebut'],
            ['question' => 'Q11', 'kode_ciri' => 'A11', 'category' => 'A', 'cf_rule' => -0.5, 'teks_jawaban' => 'Kesempatan berdiskusi mengenai proyek tersebut'],
            ['question' => 'Q11', 'kode_ciri' => 'K11', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Contoh-contoh proyek serupa yang sudah berhasil'],

            // Q12
            ['question' => 'Q12', 'kode_ciri' => 'A12', 'category' => 'A', 'cf_rule' => -0.4, 'teks_jawaban' => 'Bertanya dan berdiskusi mengenai kamera dan fiturnya'],
            ['question' => 'Q12', 'kode_ciri' => 'R12', 'category' => 'R', 'cf_rule' => 0.5, 'teks_jawaban' => 'Membaca instruksi tertulis mengenai cara pemakaian kamera itu'],
            ['question' => 'Q12', 'kode_ciri' => 'V12', 'category' => 'V', 'cf_rule' => -0.4, 'teks_jawaban' => 'Melihat diagram yang menunjukkan komponen kamera itu'],
            ['question' => 'Q12', 'kode_ciri' => 'K12', 'category' => 'K', 'cf_rule' => 0.5, 'teks_jawaban' => 'Mempraktikkan secara langsung untuk memahami suatu materi atau informasi'],

            // Q13
            ['question' => 'Q13', 'kode_ciri' => 'K13', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Peragaan, model peraga, atau kesempatan mencoba langsung'],
            ['question' => 'Q13', 'kode_ciri' => 'A13', 'category' => 'A', 'cf_rule' => 0.3, 'teks_jawaban' => 'Kesempatan tanya jawab, diskusi kelompok atau pembicara tamu'],
            ['question' => 'Q13', 'kode_ciri' => 'R13', 'category' => 'R', 'cf_rule' => -0.3, 'teks_jawaban' => 'Cetakan diktat, buku atau bacaan lain'],
            ['question' => 'Q13', 'kode_ciri' => 'V13', 'category' => 'V', 'cf_rule' => -0.5, 'teks_jawaban' => 'Diagram, bagan, peta atau grafik'],

            // Q14
            ['question' => 'Q14', 'kode_ciri' => 'K14', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Umpan balik yang berisi contoh-contoh dari yang saya kerjakan'],
            ['question' => 'Q14', 'kode_ciri' => 'R14', 'category' => 'R', 'cf_rule' => 0.0, 'teks_jawaban' => 'Umpan balik berupa penjelasan tertulis mengenai hasil pekerjaan saya'],
            ['question' => 'Q14', 'kode_ciri' => 'A14', 'category' => 'A', 'cf_rule' => -0.4, 'teks_jawaban' => 'Umpan balik yang disampaikan langsung kepada saya'],
            ['question' => 'Q14', 'kode_ciri' => 'V14', 'category' => 'V', 'cf_rule' => -0.4, 'teks_jawaban' => 'Umpan balik dalam bentuk grafik mengenai hasil pekerjaan saya'],

            // Q15
            ['question' => 'Q15', 'kode_ciri' => 'K15', 'category' => 'K', 'cf_rule' => 0.6, 'teks_jawaban' => 'Melihat video rumah atau apartemen itu'],
            ['question' => 'Q15', 'kode_ciri' => 'A15', 'category' => 'A', 'cf_rule' => 0.4, 'teks_jawaban' => 'Berdiskusi dengan pemiliknya'],
            ['question' => 'Q15', 'kode_ciri' => 'R15', 'category' => 'R', 'cf_rule' => 0.5, 'teks_jawaban' => 'Keterangan tertulis mengenai kamar-kamar dan fiturnya'],
            ['question' => 'Q15', 'kode_ciri' => 'V15', 'category' => 'V', 'cf_rule' => -0.4, 'teks_jawaban' => 'Denah ruangan dan peta area sekitarnya'],

            // Q16
            ['question' => 'Q16', 'kode_ciri' => 'V16', 'category' => 'V', 'cf_rule' => -0.4, 'teks_jawaban' => 'Mengikuti diagram instruksi yang dilampirkan'],
            ['question' => 'Q16', 'kode_ciri' => 'A16', 'category' => 'A', 'cf_rule' => 0.3, 'teks_jawaban' => 'Mendengar saran dari orang yang pernah merakitnya'],
            ['question' => 'Q16', 'kode_ciri' => 'R16', 'category' => 'R', 'cf_rule' => 0.4, 'teks_jawaban' => 'Membaca penjelasan tertulis yang dilampirkan'],
            ['question' => 'Q16', 'kode_ciri' => 'K16', 'category' => 'K', 'cf_rule' => 0.7, 'teks_jawaban' => 'Menonton video orang merakit meja yang serupa'],
        ];
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        foreach ($this->categories() as $category) {
            DB::table('categories')->updateOrInsert(
                ['kode' => $category['kode']],
                [
                    'nama_kategori' => $category['nama_kategori'],
                    'deskripsi' => $category['deskripsi'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        foreach ($this->questions() as $question) {
            DB::table('questions')->updateOrInsert(
                ['kode_pertanyaan' => $question['kode_pertanyaan']],
                [
                    'pertanyaan' => $question['pertanyaan'],
                    'urutan' => $question['urutan'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $categoryIds = DB::table('categories')->pluck('id', 'kode');
        $questionIds = DB::table('questions')->pluck('id', 'kode_pertanyaan');

        foreach ($this->options() as $option) {
            DB::table('pilihan_jawaban')->updateOrInsert(
                ['kode_ciri' => $option['kode_ciri']],
                [
                    'question_id' => $questionIds[$option['question']],
                    'category_id' => $categoryIds[$option['category']],
                    'teks_jawaban' => $option['teks_jawaban'],
                    'cf_rule' => $option['cf_rule'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $optionCodes = array_column($this->options(), 'kode_ciri');
        $questionCodes = array_column($this->questions(), 'kode_pertanyaan');
        $categoryCodes = array_column($this->categories(), 'kode');

        DB::table('pilihan_jawaban')->whereIn('kode_ciri', $optionCodes)->delete();
        DB::table('questions')->whereIn('kode_pertanyaan', $questionCodes)->delete();
        DB::table('categories')->whereIn('kode', $categoryCodes)->delete();
    }
};
