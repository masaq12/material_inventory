<style>
	.logo {
    margin: auto;
    font-size: 20px;
    background: white;
    padding: 5px 11px;
    border-radius: 50% 50%;
    color: #000000b3;
}
.mts-4{
  margin-top: 2.5rem;
}
</style>

<!-- <div class="container-fluid mt-2 mb-2">
    <div class="col-lg-12">
      <div class="col-md-1 float-left" style="display: flex;">
        <div id="google_translate_element"></div>
      </div>
    </div>
  </div> -->

<nav class="navbar navbar-dark bg-dark fixed-top " style="padding:0;">
  <!-- <div class="container-fluid mt-2 mb-2">
    <div class="col-lg-12">
      <div class="col-md-1 float-left" style="display: flex;">
        <div id="google_translate_element"></div>
      </div>
    </div>
  </div> -->
  <div class="container-fluid mt-2 mb-2">
  	<div class="col-lg-12">
  		<div class="col-md-1 float-left" style="display: flex;">
  			<div class="logos">
  				<img src="assets/img/logo.jpg" style="width: 80px; height: 50px;">
  			</div>
  		</div>
      <div class="col-md-4 float-left text-white">
        <large><b>Erode Cutpiece and readymade Center</b></large>
      </div>
      <div class="col-md-2 float-right text-white">
        <div id="google_translate_element"></div>
      </div>
	  	<div class="col-md-2 float-right text-white">
	  		<a href="ajax.php?action=logout" class="text-white"><?php echo $_SESSION['login_name'] ?> <i class="fa fa-power-off"></i></a>
	    </div>
    </div>
  </div>
  

<script type="text/javascript">
function googleTranslateElementInit() {
new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages : 'en,ta'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">

</script>
</nav>
