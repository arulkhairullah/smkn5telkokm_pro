@extends('layouts.site')

@section('pageTitle')
    <section id="page-title">
        <div class="container clearfix">
            <h1>Kontak</h1>
        </div>
    </section>
@endsection

@section('content')

<div class="col_half">
    <div class="mb-5">
        <img src="/images/front/site/map.png" class="img-thumbnail" />
    </div>

    <div class="col_full">
        <div class="feature-box fbox-effect">
            <div class="fbox-icon">
                <a href="#"><i class="icon-map-marker2"></i></a>
            </div>
            <h3>Alamat</h3>
            <p>
                Jl. Stadion H. Dimurthala No. 5,<br/>
                Kota Baru, Kecamatan Kuta Alam<br/>
                23125   Kota Banda Aceh, Aceh
            </p>
        </div>
    </div>

    <div class="col_full">
        <div class="feature-box fbox-effect">
            <div class="fbox-icon">
                <a href="#"><i class="icon-phone3"></i></a>
            </div>
            <h3>Telepon</h3>
            <p>0651-7552314</p>
        </div>
    </div>

    <div class="col_full">
        <div class="feature-box fbox-effect">
            <div class="fbox-icon">
                <a href="#"><i class="icon-envelope"></i></a>
            </div>
            <h3>Email</h3>
            <p>smkn5telkombandaaceh@gmail.com</p>
        </div>
    </div>
</div>

<div class="col_half col_last">

    <div class="fancy-title title-dotted-border">
        <h3>Kirim <span>Pesan</span> ke kami:</h3>
    </div>

    <div class="form-widget">

        <div class="form-result"></div>

        <form class="nobottommargin" id="template-contactform" name="template-contactform" action="include/form.php" method="post" novalidate="novalidate">

            <div class="form-process"></div>

            <div class="col_full">
                <label for="template-contactform-name">NAMA LENGKAP <small>*</small></label>
                <input type="text" id="template-contactform-name" name="template-contactform-name" value="" class="sm-form-control required">
            </div>

            <div class="col_full">
                <label for="template-contactform-name">NO. HP <small>* (08xxxxxxxxxx)</small></label>
                <input type="text" id="template-contactform-name" name="template-contactform-name" value="" class="sm-form-control required">
            </div>

            <div class="col_full">
                <label for="template-contactform-email">Email <small>*</small></label>
                <input type="email" id="template-contactform-email" name="template-contactform-email" value="" class="required email sm-form-control">
            </div>

            <div class="col_full">
                <label for="template-contactform-email">TOPIK <small>*</small></label>
                <input type="text" id="template-contactform-phone" name="template-contactform-phone" value="" class="sm-form-control">
            </div>

            <div class="col_full">
                <label for="template-contactform-message">PESAN <small>*</small></label>
                <textarea class="required sm-form-control" id="template-contactform-message" name="template-contactform-message" rows="6" cols="30"></textarea>
            </div>

            <div class="col_full hidden">
                <input type="text" id="template-contactform-botcheck" name="template-contactform-botcheck" value="" class="sm-form-control">
            </div>

            <div class="col_full">
                <button name="submit" type="submit" id="submit-button" tabindex="5" value="Submit" class="button button-3d nomargin">KIRIM PESAN</button>
            </div>

        </form>
    </div>

</div>

@endsection
