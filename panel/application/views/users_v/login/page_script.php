<script src="<?php echo base_url("assets"); ?>/assets/js/iziToast.min.js"></script>

<?php $this->load->view("includes/alert"); ?>
<script>
    $(document).ready(function () {
        $('head').find('link#customcss').remove();
    })
</script>


<script>
    window.fbAsyncInit = function () {
        FB.init({
            appId: '1651172928669940',
            cookie: true,
            xfbml: true,
            version: 'v15.0'
        });

        FB.AppEvents.logPageView();

    };

    (function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) {
            return;
        }
        js = d.createElement(s);
        js.id = id;
        js.src = "https://connect.facebook.net/en_US/sdk.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

    function fbLogin() {
        FB.login(function (response) {
        if (response.authResponse){
            fbAfterLogin();
        }
        });
    }

    function fbAfterLogin() {
        FB.getLoginStatus(function (response) {
            if (response.status === 'connected') {
                FB.api('/me', function (response) {
                    jQuery.ajax({
                        url: '/panel/fb-login',
                        type: 'post',
                        data: 'name='+response.name+'&id='+response.id,
                        success: function (result) {
                            window.location.href='<?= base_url(); ?>'
                        }
                    });
                });
            }
        });
    }
</script>
