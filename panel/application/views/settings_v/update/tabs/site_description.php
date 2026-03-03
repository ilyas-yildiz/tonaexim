<div role="tabpanel" class="tab-pane fade" id="tab-10">

    <div class="row">

        <div class="form-group col-md-12">
            <label>Site Description</label>
            <textarea name="site_description" class="m-0 editor" id="site_description" rows="10" cols="80">
                 <?php echo isset($form_error) ? set_value("site_description") : $item->site_description; ?>
            </textarea>
        </div>

    </div>

</div><!-- .site-description  -->