<div id="navbar-search" class="navbar-search collapse">
    <div class="navbar-search-inner">
        <form action="<?//= base_url("settings/ara"); ?>" method="get">
            <span class="search-icon"><i class="fa fa-search"></i></span>
            <input class="search-field" type="search" name="q" placeholder="Ara..."/>
            <input type="hidden" name="cn" value="<?= $this->router->fetch_class();?>"/>
        </form>
        <button type="button" class="search-close" data-toggle="collapse" data-target="#navbar-search" aria-expanded="false">
            <i class="fa fa-close"></i>
        </button>
    </div>
    <div class="navbar-search-backdrop" data-toggle="collapse" data-target="#navbar-search" aria-expanded="false"></div>
</div>