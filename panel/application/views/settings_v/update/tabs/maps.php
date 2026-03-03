<div role="tabpanel" class="tab-pane fade" id="tab-8">
    <div class="row">
        <div class="form-group col-md-12">
            <label>Google Maps</label>
            <textarea name="maps" class="m-0 editor" id="maps" rows="10" cols="80">
            <?php echo isset($form_error) ? set_value("about_us") : $item->maps; ?>
            </textarea>
        </div>
    </div>
</div><!-- .maps  -->