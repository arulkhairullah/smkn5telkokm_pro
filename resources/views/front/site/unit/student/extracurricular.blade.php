@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Bagian</h1>
            <span>Kesiswaan</span>
        </div>
    </section>
@endsection

@section('content')
<div class="sidebar nobottommargin clearfix">
    @include('front.site.unit.student._sidebar')
</div>
<div class="postcontent nobottommargin col_last clearfix">

    <div class="fancy-title title-border nobottommargin">
        <h3>Pengantar</h3>
    </div>
    <p>
        Kegiatan Ekstra Kurikuler adalah kegiatan pendidikan di luar jam pelajaran biasa yang dilakukan
        di sekolah/luar sekolah untuk membantu pengembangan peserta didik sesuai dengan kebutuhan,
        potensi, bakat, dan minat mereka melalui kegiatan yang secara khusus diselenggarakan oleh
        pendidik dan atau tenaga kependidikan yang berkemampuan dan berkewenangan di sekolah/madrasah
        secara berkala dan terprogram.
    </p>

    <div class="ordered-number">
        <div class="fancy-title title-border nobottommargin">
            <h3>Visi Misi</h3>
        </div>

        <h4 class="mb-1"><span class="badge badge-template">Visi</span></h4>
        <div class="panel panel-default">
            <div class="panel-body">
                Berkembangnya potensi, bakat dan minat secara optimal,
                serta tumbuhnya kemandirian dan kebahagiaan peserta didik
                yang berguna untuk diri sendiri, keluarga dan masyarakat
            </div>
        </div>

        <h4 class="mb-1 mt-4"><span class="badge badge-template">Misi</span></h4>
        <ol>
            <li>Menyediakan sejumlah kegiatan yang dapat dipilih oleh peserta didik sesuai dengan kebutuhan,
                potensi, bakat, dan minat siswa/i</li>
            <li>Menyelenggarakan kegiatan yang memberikan kesempatan peserta didik mengespresikan diri secara
                bebas melalui kegiatan mandiri dan atau kelompok</li>
        </ol>
    </div>

    <div class="ordered-number">
        <div class="fancy-title title-border nobottommargin">
            <h3>Tujuan</h3>
        </div>

        <h4 class="mb-1"><span class="badge badge-template">Tujuan Umum</span></h4>
        <ol>
            <li>Manusia yang beriman dan bertaqwa kepada Tuhan Yang Maha Esa dan berbudi pekerti luhur</li>
            <li>Memiliki pengetahuan dan keterampilan</li>
            <li>Sehat jasmani dan rohani</li>
            <li>Kepribadian yang mantap dan mandiri</li>
            <li>Rasa tanggung jawab kemasyarakatan dan kebangsaan.</li>
        </ol>

        <h4 class="mb-1 mt-4"><span class="badge badge-template">Tujuan Khusus</span></h4>
        <ol>
            <li>Memberikan pengayaan kepada siswa yang menyangkut aspek pengetahuan, keterampilan dan sikap
                untuk menjadi manusia seutuhnya</li>
            <li>Menambah pengetahuan dan keterampilan kepada siswa untuk memanfaatkan potensi lingkungan alam,
                lingkungan sosial dan lingkungan budaya</li>
            <li>Mengembangkan kemampuan siswa untuk memanfaatkan kegiatan industri dan dunia usaha
                (kewiraswastaan)</li>
            <li>Mengembangkan keterampilan dan nilai-nilai kemanusiaan, ketekunan, kerja keras dan disiplin
                melalui kegiatan ekstrakurikuler</li>
            <li>Menanamkan kemampuan dan keterampilan melakukan tindakan dan perilaku hidup sehat secara
                jasmani dan rohani</li>
            <li>Menanamkan kemampuan meneliti dan mengembangkan daya cipta untuk menemukan hal baru</li>
            <li>Menanamkan nilai-nilai gotong royong, kerjasama, tanggungjawab dan disiplin melalui kegiatan
                koperasi sekolah</li>
            <li>Memberikan bekal kemampuan berorganisasi melalui kegiatan di sekolah dan di luar sekolah</li>
            <li>Memberikan bekal keterampilan praktis yang diperlukan siswa untuk hidup di masyarakat,
                mencukupi kebutuhannya sendiri maupun membantu kebutuhan orangtuanya</li>
            <li>Menanamkan rasa cinta dan tanggung jawab dalam upaya melestarikan lingkungan alam dan budaya</li>
            <li>Menanamkan budaya kerja dan etos kerja yang diperlukan untuk pembangunan berkelanjutan</li>
            <li>Menanamkan dan menambah wawasan kerohanian, mental dan agama untuk hidup dalam masyarakat,
                bangsa dan negara</li>
            <li>Memberikan bekal kemampuan berbakti dan berpartisipasi dalam pembangunan daerah</li>
        </ol>
    </div>

    <div class="mb-4">
        <div class="fancy-title title-border nobottommargin">
            <h3>Fungsi</h3>
        </div>
        <ul class="list-group">
            <li class="list-group-item"><span class="bold-text">Pengembangan</span>, yaitu fungsi kegiatan ekstra kurikuler untuk mengembangkan kemampuan dan kreativitas peserta didik sesuai dengan potensi, bakat dan minat mereka.</li>
            <li class="list-group-item"><span class="bold-text">Sosial</span>, yaitu fungsi kegiatan ekstra kurikuler untuk mengembangkan kemampuan dan rasa tanggung jawab sosial peserta didik.</li>
            <li class="list-group-item"><span class="bold-text">Rekreatif</span>, yaitu fungsi kegiatan ekstra kurikuler untuk mengembangkan suasana rileks, mengembirakan dan menyenangkan bagi peserta didik yang menunjang proses perkembangan.</li>
            <li class="list-group-item"><span class="bold-text">Persiapan karir</span>, yaitu fungsi kegiatan ekstra kurikuler untuk mengembangkan kesiapan karir peserta didik.</li>
        </ul>
    </div>

    <div>
        <div class="fancy-title title-border nobottommargin">
            <h3>Peranan dan Tugas Guru/Kepala Sekolah</h3>
        </div>
        <p>
            Dalam kegiatan ekstrakurikuler tugas guru antara lain memberikan rangsangan
            dan motivasi serta arahan-arahan/pembinaan mulai dari persiapan, pelaksanaan,
            penilaian dan upaya pengembangan.
            Selama kegiatan ekstrakurikuler berlangsung, peranan guru/kepala sekolah adalah sebagai berikut:
        </p>

        <h6 class="mb-0">Sebagai <span>Motivator</span></h6>
        <p>
            Memberikan rangsangan dan dorongan bagi siswa agar dapat mau melakukan sesuatu
            secara perorangan, berpasangan, kelompok maupun menurut rombongan belajar (klasikal)
        </p>

        <h6 class="mb-0">Sebagai <span>Fasilitator/Tutor</span></h6>
        <p>
            Berperan memberikan materi dan membantu kesulitan-kesulitan yang dihadapi siswa dalam melaksanakan
            kegiatan ekstrakurikuler
        </p>

        <h6 class="mb-0">Sebagai <span>Dinamisator/Akselelator</span></h6>
        <p>
            Mendorong aktifitas siswa agar dapat melakukan kegiatan yang lebih banyak dan lebih bervariasi dari
            segi kualitas dan kreatifitas siswa
        </p>

        <h6 class="mb-0">Sebagai <span>Konselor</span></h6>
        <p>
            Memberikan bimbingan dan menjadi nara sumber, tempat berkonsultasi untuk kegiatan dari tahap
            persiapan, pelaksanaan, penilaian, tidak lanjut dan pengembangannya
        </p>
    </div>

    <div class="ordered-number">
        <div class="fancy-title title-border nobottommargin">
            <h3>Kategori Kegiatan</h3>
        </div>

        <h4 class="mb-0"><span class="badge badge-template">Ketaqwaan Terhayap Tuhan Yang Maha Esa</span></h4>
        <ol>
            <li>Rohani Islam</li>
        </ol>
        <h4 class="mb-0"><span class="badge badge-template">Olah Raga</span></h4>
        <ol>
            <li>Sepak Bola</li>
            <li>Volley Ball</li>
            <li>Tenis Meja</li>
            <li>Bulu tangkis</li>
        </ol>
        <h4 class="mb-0"><span class="badge badge-template">Seni Budaya</span></h4>
        <ol>
            <li>Olah Vokal</li>
            <li>Teater</li>
            <li>Seni Tradisional</li>
            <li>Rapai</li>
            <li>Ranup Lampuan</li>
        </ol>
        <h4 class="mb-0"><span class="badge badge-template">Wawasan Kebangsaan</span></h4>
        <ol>
            <li>Pasukan Pengibar Bendera (Paskibra)</li>
            <li>Palang Merah Remaja (PMR)</li>
            <li>Pramuka</li>
        </ol>
    </div>
</div>
@endsection