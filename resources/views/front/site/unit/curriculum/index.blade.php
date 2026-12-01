@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Bagian</h1>
            <span>Kurikulum</span>
        </div>
    </section>
@endsection

@section('content')
<div class="sidebar nobottommargin clearfix">
    @include('front.site.unit.curriculum._sidebar')
</div>
<div class="postcontent nobottommargin col_last clearfix">
    <div class="col_two_third entry_content">

        <h3 class="mb-0"><span>Layanan</span> Kami</h3>

        <div class="dropcap">K</div>
        <p>
            urikulum adalah seperangkat rencana dan pengaturan mengenai tujuan, isi, dan bahan pelajaran serta cara yang digunakan sebagai pedoman penyelenggaraan kegiatan pembelajaran untuk mencapai tujuan pendidikan tertentu.
        </p>
        <p>
            Proses pembelajaran di SMK saat ini menuntut adanya pendidikan secara mandiri dan mampu berimpovisasi dalam penyelenggaraannya. Untuk mewujudkan hal tersebut, sekolah diberi keleluasan untuk mengatur terlaksananya pendidikan dan pelatihan tersebut.
        </p>
        <p>
            Agar pelaksanaan pembelajaran tidak menyimpang jauh dari rambu-rambu dan ketentuan yang telah ditetapkan maka perlu adanya program kerja yang terencana dan terorganisir secara sistematis, baik pelaksanaan pembelajaran di sekolah maupun di DU/DI.
        </p>

    </div>
    <div class="col_one_third col_last">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Marzuki" title="Marzuki">
                <span>Kepala Tata Usaha</span>
            </div>
            <div class="team-desc">
                <h4>Marzuki</h4>
            </div>
        </div>
    </div>

    <div class="col_full"> </div>
    <div class="clear"></div>

    <h3 class="mb-0"><span>Tim</span> Kami</h3>
    <div class="col_one_third nobottommargin clearfix ">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Nelly Agustina" title="Nelly Agustina">
                <span>Bendahara Sekolah</span>
            </div>
            <div class="team-desc">
                <h4>Nelly Agustina</h4>
            </div>
        </div>
    </div>
    <div class="col_one_third nobottommargin clearfix ">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Nelly Agustina" title="Nelly Agustina">
                <span>Bendahara Sekolah</span>
            </div>
            <div class="team-desc">
                <h4>Nelly Agustina</h4>
            </div>
        </div>
    </div>
    <div class="col_one_third nobottommargin clearfix  col_last">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Sofyan" title="Sofyan">
                <span>Inventaris Barang</span>
            </div>
            <div class="team-desc">
                <h4>Sofyan</h4>
            </div>
        </div>
    </div>
    <div class="col_one_third nobottommargin clearfix ">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Nelly Agustina" title="Nelly Agustina">
                <span>Bendahara Sekolah</span>
            </div>
            <div class="team-desc">
                <h4>Nelly Agustina</h4>
            </div>
        </div>
    </div>
    <div class="col_one_third nobottommargin clearfix ">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Nelly Agustina" title="Nelly Agustina">
                <span>Bendahara Sekolah</span>
            </div>
            <div class="team-desc">
                <h4>Nelly Agustina</h4>
            </div>
        </div>
    </div>
    <div class="col_one_third nobottommargin clearfix  col_last">
        <div class="team-member">
            <div class="team-image">
                <img src="/images/front/site/users/small_220_blank_user.png" alt="Sofyan" title="Sofyan">
                <span>Inventaris Barang</span>
            </div>
            <div class="team-desc">
                <h4>Sofyan</h4>
            </div>
        </div>
    </div>

    <div class="col_full"> </div>
    <div class="clear"></div>

    <h3 class="mb-0"><span>Tugas</span> Kami</h3>
    <ul class="list-group">
        <li class="list-group-item">Menyusun SK pembagian tugas mengajar guru dan tugas tambahan lainnya</li>
        <li class="list-group-item">Menyusun jadwal pelajaran</li>
        <li class="list-group-item">Menyusun Program dan jadwal Pelaksanaan Ujian Akhir Sekolah / Nasional</li>
        <li class="list-group-item">Menyusun kriteria dan persyaratan siswa untuk naik kelas/tidak Serta lulus/tidak siswa yang mengikuti ujian</li>
        <li class="list-group-item">Menyusun jadwal penerimaan buku laporan pendidikan (Raport) dan penerimaan STTB/Ijasah dan STK</li>
        <li class="list-group-item">Menyediakan silabus seluruh mata pelajaran dan contoh format RPP</li>
        <li class="list-group-item">Menyusunan program KBM dan analisis mata pelajaran</li>
        <li class="list-group-item">Memeriksa program satuan pembelajaran guru</li>
        <li class="list-group-item">Mengatur penyediaan kelengkapan sarana guru dalam KBM</li>
    </ul>
</div>
@endsection