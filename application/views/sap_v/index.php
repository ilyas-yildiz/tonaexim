<!DOCTYPE html>
<html lang="tr">
<head>
    <?php $this->load->view("includes/head"); ?>
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
</head>
<body>
<div class="preloader"><span class="preloader-gif"></span></div>
<div class="top-bar">
    <?php $this->load->view("includes/topbar"); ?>
</div>
<?php $this->load->view("includes/header"); ?>
<?php $this->load->view("$viewFolder/content"); ?>

<footer class="footer-area">
    <?php $this->load->view("includes/footer"); ?>
</footer>
<?php $this->load->view("includes/include_script"); ?>
<?php $this->load->view("includes/alert"); ?>
<script>

    Vue.component('auto-complete', {
        template:`
    <div>
<input type="text" title="* Yazdıktan sonra ara butonuna basınız." placeholder="* Buraya aramak istediğiniz şeyi yazabilirsiniz." v-model="query" @keyup="getData()" autocomplete="off" class="search-term " name="search">
<input type="submit" name="submit" value="Ara" class="search-btn">
<div class="panel-footer" v-if="search_data.length">
        <ul class="list-group">
          <a class="list-group-item" target="_blank" v-for="data1 in search_data" :href="'<?= base_url("/"); ?>' + data1.url + '/' + data1.id" @click="getName(data1.baslik)">{{ data1.baslik }}</a>
        </ul>
      </div>
    </div>
    `,
        data:function(){
            return{
                query:'',
                search_data:[]
            }
        },
        methods:{
            getData:function(){
                this.search_data = [];
                axios.post('https://yetistiricisoruyor.com/search_terms', {
                    query:this.query
                }).then(response => {
                    this.search_data = response.data;
                    // console.log(response.data);
                });
            },
            getName:function(name){
                this.query = name;
                this.search_data = [];
            }
        }
    });

    var application = new Vue({
        el:'#autocomplete_app'
    });

</script>
</body>
</html>