<div role="tabpanel" class="tab-pane fade" id="tab-6">

    <div class="row">

        <div class="form-group col-md-12">
            <label>Adres Bilgisi</label>
            <textarea name="address" class="m-0 editor" id="address" rows="10" cols="80">
                 <?php echo isset($form_error) ? set_value("address") : $item->address; ?>
            </textarea>
        </div>

    </div>

</div><!-- .address  -->