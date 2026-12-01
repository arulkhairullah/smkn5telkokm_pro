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
        <h3>Kewajiban</h3>
    </div>

    <div class="ordered-number">
        <ol class="upper-alpha">
            <li>Kehadiran Siswa
                <ol>
                    <li>Siswa hadir disekolah pada hari-hari sekolah atau hari-hari yang ditentukan untuk tujuan
                        dan kepentingan pendidikan.</li>
                    <li>Hadir/tiba disekolah sebelum proses Kegiatan Belajar Mengajar dimulai , (KBM dimulai pukul
                        07.45 WIB).</li>
                    <li>Bila Siswa terlambat hadir kurang dari 10 menit , dapat mengikuti pelajaran setelah
                        mendapat izin dari guru piket dan guru bersangkutan</li>
                    <li>Siswa yang telambat hadir dan tidak diijinkan masuk kelas pada jam bersangkutan harus
                        menunggu diruang piket untuk dapat izin masuk pada jam pelajaran berikutnya</li>
                    <li>Siswa yang tidak masuk sekolah :
                        <ol class="lower-latin">
                            <li>Orang Tua/wali wajib memberitahukan secara langsung atau melalui surat (tidak
                                melalui telepon)</li>
                            <li>Siswa tidak masuk dalam 3 hari berturut-turut karena sakit menyertakan surat
                                keterangan dari dokter</li>
                            <li>Siswa yang tidak masuk sekolah tanpa keterangan dari orang tua/wali dianggap alpha</li>
                            <li>Siswa yang alpha selama 3 hari berturut-turut tampa keterangan makan sekolah akan
                                memanggil orang tua ato wali dan tidak boleh diwakilkan</li>
                            <li>Dan apabila pemanggilan orang tua/wali sebanyak 3 kali dikarenakan siswa alpha,
                                makan siswa yang bersangkutan akan dikembalikan kepada orang tua atau wali</li>
                        </ol>
                    </li>
                    <li>Siswa tidak diperkenankan meninggalkan sekolah sebelum jam pelajaran selesai , tanpa seizin
                        guru piket atau Kepala Sekolah</li>
                    <li>Setelah seluruh pelajaran selesai , siswa segera meninggalkan kelas/pulang dan kelas
                        dikunci , bila ada kegiatan/ tugas sekolah diluar jam pelajaran dan menggunakan ruang kelas
                        harus mendapat izin dari Kepala Sekolah</li>
                </ol>
            </li>
            <li>Kegiatan Belajar Mengajar
                <ol>
                    <li>Siswa wajib mengikuti seluruh mata pelajaran yang diberikan disekolah</li>
                    <li>Siswa wajib penuh perhatian dan sungguh-sungguh dalam menerima pelajaran</li>
                    <li>Menjaga Ketertiban dan ketenangan selama kegiatan belajar mengajar berlangsung</li>
                    <li>Siswa melengkapi dan membawa perlengakapan belajar sesuai dengan yang ditetapkan oleh guru
                        pengajar</li>
                    <li>Siswa wajib menyediakan alat pelajaran yang diperlukan menjelang pelajaran dimulai</li>
                    <li>Selama Kegiatan Belajar Mengajar /KBM berlangsung siswa wajib mematikan Handphone(HP) atau
                        alat komunikasi lainnya</li>
                </ol>
            </li>
            <li>Pakaian dan Penampilan
                <ol>
                    <li>Siswa wajib mengenakan seragam sekolah setia hari sesuai dengan tata cara
                        ketentuan-ketentuan yang berlaku</li>
                    <li>Baju Seragam harus dimasukan kedalam celana dan ketentuan ini berlaku sampa siswa pulang ke
                        ruman dan bukan hanya selama jam sekolah</li>
                    <li>Siswa/i dilarang memakai baju dan yang berwarna selain warna putih</li>
                    <li>Siswa putra dilarang memanjangkan rambut</li>
                    <li>Siswa putri wajib mengenakan jilba putih dan rapih dan bersih</li>
                </ol>
            </li>
            <li>Pengawasan dan Kerjasama
                <ol>
                    <li>Orang tua/wali wajib mengawasi dan memantan kegiatan belajar dan hasil belajar anaknya</li>
                    <li>Guru bidang studi , wali kelas atau guru BP dengan sepengetahuan kepala sekolah/Pembantu
                        kepala sekolah dapat mengirim surat panggilan kepada orang tua/wali berkenaan dengan
                        keberadaan siswa</li>
                    <li>Orang tua/wali wajib memenuhi panggilan pihak sekolah sehubungan dengan
                        persoalan/keberadaan anak disekolah</li>
                    <li>Orang tua/wali wajib mengontrol pembayaran uang sekolah atau iuran lainnya</li>
                    <li>Orang tua/wali wajib memberitahukan segera kepihak sekolah bila terjadi perubahan
                        alamat/tempat tinggal</li>
                </ol>
            </li>
            <li>Lain-lain
                <ol>
                    <li>Siswa Wajib menjunjung tinggi nama baik SMK Negeri 5 Telkom Banda Aceh , baik didalam
                        maupun diluar lingkungan sekolah atau dimanapun berada</li>
                    <li>Siswa wajib berlaku sopan dan hormat kepada kepala sekolah , guru , TU , atau siapapun
                        termasuk tamu</li>
                    <li>Siswa Wajib menjaga serta memelihara kerapihan , kebersihan dan kerapihan ruang kelas,
                        gedung dan lingkungan sekolah</li>
                    <li>Siswa wajib Mengikuti upacara bedera tiap hari senin dan hari-hari besar lainnya</li>
                    <li>Siswa wajib memiliki kartu pelajar/OSIS SMK Negeri 5 Telkom Banda Aceh</li>
                    <li>Siswa wajib memiliki kartu Perpustakaan SMK Negeri 5 Telkom Banda Aceh</li>
                    <li>Siswa wajib mempersiapkan diri dan baik dan penuh tanggung jawab bila ditunjuk menjadi
                        petugas upacara atau kegiatan lainnya.</li>
                    <li>Siswa wajib Mengikuti kegiatan Ekstrakurikuler disekolah sesuai dengan hari yang telah
                        ditentukan</li>
                </ol>
            </li>
        </ol>

        <div class="clear"></div>

        <div class="fancy-title title-border nobottommargin">
            <h3>Larangan</h3>
        </div>
        <ol>
            <li>Siswa dilarang meninggalkan/ keluar sekolah selama proses KBM berlangsung tampa seizin dari guru
                piket</li>
            <li>Siswa dilarang keluar kelas pada jam pelajaran dan/atau waktu pergantian jam pelajaran</li>
            <li>Siswa dilarang makan dan minum selama kegiatan belajar mengajar berlangsung didalam kelas</li>
            <li>Siswa dilarang melakukan tindakan yang dapat mengganggu ketenangan belajar dikelasnya atau kelas
                lain</li>
            <li>Siswa dilarang memakai perhiasan atau make-up secara berlebihan</li>
            <li>Siswa dilarang memakai sandal atau sepatu sandal kesekolah tanpa alasan yang kuat</li>
            <li>Siswa dilarang memkai aksesoris atau atribut lainnya diluar ketentuan yang berlaku disekolah</li>
            <li>Siswa dilarang mengmbil uang/ barang milik orang lain</li>
            <li>Siswa dilarang merusak tanaman/coret-coret fasilitas/sarana prasarana sekolah</li>
            <li>Siswa dilarang membawa buku/gambar/majalah/kaset atau VCD yang berbau pornografi</li>
            <li>Siswa dilarang melakukan perbuatan yang bertentangan dengan susila ,agama,adat setempat atau
                peraturan perundangan setempat</li>
            <li>Siswa dilarang keras membawa, memperjual-belikan, menawarkan, mengedarkan, mengkonsumsi; rokok,
                minuman beralkohol, narkotika atau zat adiktif lainnya dilingkungan sekolah</li>
            <li>Siswa dilarang keras melawan guru, karyawan, kepala sekolah dengan ucapan, tulisan yang kasar atau
                dengan kekerasan</li>
            <li>Siswa dilarang keras membuat kegaduhan/keributan atau perkelahian disekolah atau dilingkungan
                sekolah</li>
            <li>Siswa dilarang keras membawa, menggunakan senjata api, senjata tajam atau benda lainnya yang
                membahayakan dirinya dan orang lain dengan alasan apapun</li>
        </ol>

        <div class="clear"></div>

        <div class="fancy-title title-border nobottommargin">
            <h3>Sanksi</h3>
        </div>
        <p>
            Setuap pelanggaran atas ketentuan-ketentuan diatas dapat dikenakan sanksi sesuai dengan “TINGKAT
            PELANGGARANNYA” berupa :
        </p>
        <ol>
            <li>Tindakan Fisik
                <ol class="lower-latin">
                    <li>Penyitaan barang bukti</li>
                    <li>Membersihkan lingkungan sekolah</li>
                </ol>
            </li>
            <li>Tindakan Administrasi
                <ol class="lower-latin">
                    <li>Teguran secara lisan</li>
                    <li>Teguran secara tertulis</li>
                </ol>
            </li>
            <li>Diskorsing dalam waktu tertentu tidak boleh mengikuti proses KBM</li>
            <li>Dikembalikan ke orang tua/wali(dikeluarkan)</li>
        </ol>
    </div>
</div>
@endsection