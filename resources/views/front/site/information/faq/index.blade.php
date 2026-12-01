@extends('layouts.site')

@section('js')
<script type="text/javascript" src="{{ asset('js/front/site/custom/faq.js') }}"></script>
@endsection

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Informasi</h1>
            <span>FAQ (Frequently Asked Questions)</span>
        </div>
    </section>
@endsection

@section('content')
<div class="col_full nobottommargin clearfix">

    <ul id="portfolio-filter" class="portfolio-filter customjs clearfix">
        <li class="activeFilter"><a data-filter="all" href="#">Semua</a></li>
        <li class=""><a data-filter=".faq-pendaftaran" href="#">Mengenai Pendaftaran</a></li>
        <li class=""><a data-filter=".faq-website" href="#">Mengenai Website</a></li>
        <li class=""><a data-filter=".faq-fasilitas" href="#">Mengenai Fasilitas</a></li>
        <li class=""><a data-filter=".faq-sekolah" href="#">Mengenai Sekolah</a></li>
        <li class=""><a data-filter=".faq-keahlian" href="#">Mengenai Kompetensi Keahlian</a></li>
    </ul>

    <div class="clear"></div>

    <div id="faqs" class="faqs">

        <div class="toggle faq faq-pendaftaran faq-sekolah">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Bagaimana cara mendaftar ke SMK Negeri 5 Telkom dan apa saja persyaratannya?
            </div>
            <div class="togglec">
                Untuk mendaftar ke SMKN 5 Telkom Banda Aceh dapat dilakukan dengan cara :
                <ol>
                <li>Melihat informasi PPDB melalui website SMKN 5 Telkom, kemudian datang ke panitia sekolah untuk mendapatkan informasi lanjutan</li>
                <li>Datang langsung ke Sekolah untuk menemui pantia pendaftaran siswa baru</li>
                </ol>
            </div>
        </div>

        <div class="toggle faq faq-fasilitas">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Apakah SMK Negeri 5 Telkom menyediakan tempat penginapan untuk anak kami yang berasal dari luar kota?
            </div>
            <div class="togglec">
                Pada SMKN 5 Telkom Banda Aceh tidak menyediakan tempat untuk penginapan siswa yang berasal dari luar kota Banda Aceh.
            </div>
        </div>

        <div class="toggle faq faq-fasilitas">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Bagaimana kelengkapan sarana dan fasilitas sekolah di SMK Negeri 5 Telkom?
            </div>
            <div class="togglec">
                Untuk sarana yang ada, bangunan SMKN 5 Telkom masih menggunakan gedung SMK lama kemudian fasilitas yang tersedia sudah cukup walaupun 
                belum standar untuk digunakan, untuk lebih jelas anda dapat melihat informasi mengenai <a href="{{ route('site.facility.index') }}">Sarana dan Prasarana</a> pada Website SMKN 5 Telkom Banda Aceh
            </div>
        </div>

        <div class="toggle faq faq-keahlian faq-website">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Jurusan apa saja yang ada di SMK Negeri 5 Telkom?
            </div>
            <div class="togglec">
                Untuk sekarang Jurusan / Kompetensi Keahlian yang disediakan pada SMKN 5 Telkom adalah:
                <ol>
                <li><a href="{{ route('site.vocational.tja') }}">Teknik Jaringan Akses</a></li>
                <li><a href="{{ route('site.vocational.rpl') }}">Rekayasa Perangkat Lunak</a></li>
                <li><a href="{{ route('site.vocational.mm') }}">Multimedia</a></li>
                </ol>
            </div>
        </div>

        <div class="toggle faq faq-sekolah">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Apakah ada program beasiswa di SMK Negeri 5 Telkom?
            </div>
            <div class="togglec">
                Ada, program beasiswa yang didapat adalah beasiswa Yatim dan Kurang Mampu
            </div>
        </div>

        <div class="toggle faq faq-sekolah faq-website">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Jenis kegiatan Ekstrakurikuler apa saja yang diselenggarakan di SMK Negeri 5 Telkom?
            </div>
            <div class="togglec">
                Siswa SMKN 5 Telkom aktif dalam mengikuti kegiatan Ekstrakurikuler, untuk informasi lebih lanjut anda dapat membaca informasi yang disediakan melalui website SMKN 5 Telkom tentang kegiatan <a href="{{ route('site.student.extracurricular') }}">Ekstrakurikuler</a>
            </div>
        </div>

        <div class="toggle faq faq-fasilitas">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Apakah sekolah mempunyai fasilitas ibadah yang memadai?
            </div>
            <div class="togglec">
                Untuk saat ini, SMKN 5 Telkom belum mempunyai fasilitas ibadah tetapi letak Mesjid sangat dekat dengan lokasi sekolah.
            </div>
        </div>

        <div class="toggle faq faq-sekolah">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Bagaimana suasana lingkungan di SMK Negeri 5 Telkom?
            </div>
            <div class="togglec">
                Suasana pada SMKN 5 Telkom dipenuhi dengan tanaman hijau
            </div>
        </div>

        <div class="toggle faq faq-pendaftaran">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Kapan kegiatan pendaftaran calon siswa baru SMK Negeri 5 Telkom dilaksanakan?
            </div>
            <div class="togglec">
                Pendaftaran calon siswa baru dimulai setelah berakhirnya tahun ajaran biasanya antara bulan Juni dan Juli
            </div>
        </div>

        <div class="toggle faq faq-sekolah">
            <div class="togglet"><i class="toggle-closed icon-question-sign"></i><i class="toggle-open icon-question-sign"></i>
                Apakah SMK Negeri 5 Telkom dibawah naungan Dinas Pendidikan?
            </div>
            <div class="togglec">
                SMKN 5 Telkom milik Pemerintah Aceh yaitu di bawah naungan <a href="http://disdik.acehprov.go.id/" target="_blank">Dinas Pendidikan Aceh</a>
            </div>
        </div>

    </div>

</div>
@endsection