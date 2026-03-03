<!-- =-=-=-=-=-=-= HOME =-=-=-=-=-=-= -->
<div class="full-section search-section" id="autocomplete_app" >
    <div class="search-area container">
        <h3 class="search-title">Bir sorunuz mu var?</h3>
        <p class="search-tag-line">Herhangi bir soru sormadan önce benzer bir soru sorulmuş mu kontrol etmek için aşağıya yazabilirsiniz.</p>
        <form autocomplete="off" method="post" class="search-form clearfix" id="search-form" action="<?= base_url("ara/questions"); ?>">
            <auto-complete></auto-complete>
        </form>
    </div>
</div>
<!-- =-=-=-=-=-=-= HOME END =-=-=-=-=-=-= -->
<!-- =-=-=-=-=-=-= Main Area =-=-=-=-=-=-= -->
<div class="main-content-area">

<section>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php if($result){?>
                    <h2 class="search-result-table">Arama Sonuçları;</h2>
                    <?php foreach($result as $result_row){ ?>
                        <div class="listing-grid padding-top-20 padding-bottom-20">
                            <div class="row">
                                <div class="col-md-2 col-sm-2 col-xs-12 hidden-xs">
                                    <a data-toggle="tooltip" data-placement="bottom" data-original-title="<?= $result_row['isim']; ?>" href="#">
                                        <img alt="" class="img-responsive center-block" src="<?= base_url("assets/images/"); ?>authors/person.jpg">
                                    </a>
                                </div>
                                <div class="col-md-7 col-sm-8  col-xs-12">
                                    <h3><a href="<?= base_url("/".convertToSEO($result_row['baslik'])."/".$result_row['id']); ?>"> <?= $result_row['baslik']; ?></a></h3>
                                    <div class="listing-meta"> <span><i class="fa fa-clock-o" aria-hidden="true"></i><?= tarih($result_row['tarih']); ?></span>  <span><i class="fa fa fa-eye" aria-hidden="true"></i> <?= $result_row['views']; ?> Görüntülenme</span>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-2 col-xs-12">
                                    <ul class="question-statistic">
                                        <li class="active"> <a data-toggle="tooltip" data-placement="bottom" data-original-title="Cevap"><span>2</span></a>
                                        </li>
                                        <li> <a data-toggle="tooltip" data-placement="bottom" data-original-title="Oylar"><span>0</span></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-10 col-sm-10  col-xs-12">
                                    <p><?= $result_row['soru']; ?></p>
                                    <div class="pull-right tagcloud">
                                        <a href="">tarım</a>
                                        <a href="">yetiştirici</a>
                                        <a href="">besi</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php }?>
                    <ul class="pagination">
                        <?= $pagination; ?>
                    </ul>
                <?php }else{?>
                    <div class="tc-black text-center search-result padding-top-20 padding-bottom-20">
                        <p>Maalesef bu soru daha önce sorulmamış.</p>
                        <p>Yeni bir soru sormak için üye olduktan sonra yukarıdaki <b>"SORU GÖNDER"</b> butonuna basınız.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

</div>
