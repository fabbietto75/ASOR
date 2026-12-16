<?php
$page_title = 'Privacy e Cookie | ASOR Avvocati Solidali Riuniti';
$page_description = 'Informativa privacy (GDPR) e cookie di ASOR Avvocati Solidali Riuniti: chi tratta i tuoi dati, perché, per quanto tempo, a chi li comunichiamo e come esercitare i tuoi diritti.';
$page_keywords = 'privacy asor, informativa gdpr, cookie asor, trattamento dati';
?>
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/head.php"; ?>
<body>
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/header.php"; ?>



  
	<!-- MASTHEAD -->
	<div class="wrap t3-masthead ">
			<div class="ja-masthead has-bg " >
	    <div class="ja-masthead-detail">
		<h3 class="ja-masthead-title">Privacy e Cookie</h3>
        	</div>
</div>
	</div>
	<!-- //MASTHEAD -->

	<!-- Add Color for background masthead -->
		<!-- // Add Color for background masthead -->


  




  


<div id="t3-mainbody" class="container t3-mainbody">
	<div class="row">

		<!-- MAIN CONTENT -->
		<div id="t3-content" class="t3-content col-xs-12">
						

<div class="item-page clearfix">


<!-- Article -->
<?php include __DIR__ . '/privacy-testo.php'; ?>
<!-- //Article -->


</div>
		</div>
		<!-- //MAIN CONTENT -->

	</div>
</div>


  
	<?php include ASOR_SITE_ROOT . '/includes/asor-navhelper-cta.php'; ?>
	<!-- //NAV HELPER -->


  
<!-- BACK TOP TOP BUTTON -->
<div id="back-to-top" data-spy="affix" data-offset-top="200" class="back-to-top hidden-xs hidden-sm affix-top">
  <button class="btn btn-primary" aria-label="back-to-top" title="Back to Top">
  	<span class="fa fa-long-arrow-up" aria-hidden="true"></span>
  </button>
</div>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript">
(function($) {
  // Back to top
  $('#back-to-top').on('click', function(){
    $("html, body").animate({scrollTop: 0}, 500);
    return false;
  });
})(jQuery);
</script>
<!-- BACK TO TOP BUTTON -->


<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/footer.php"; ?>
</body>
</html>