<div role="tabpanel" class="tab-pane fade" id="tab-9">

    <div class="row">

        <div class="form-group col-md-12">
            <label>Anahtar Kelimeler (Aralara virgül koyunuz)</label>
            <textarea name="keywords" class="m-0 editor" id="keywords" rows="10" cols="80">
                 <?php echo isset($form_error) ? set_value("keywords") : $item->keywords; ?>
            </textarea>
        </div>

    </div>

</div><!-- .keywords  -->