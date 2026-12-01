<?php
$page_title = 'Contatti - Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti';
$page_description = 'Contatta l\'Avvocato Domenico Martinelli a Roma: chiama 06 86872978 o richiedi di essere ricontattato. Studio in Viale delle Medaglie d\'Oro 175.';
$page_keywords = 'contatti avvocato martinelli, chiama asor, avvocato roma telefono';
$canonical_url = 'https://asor.info/contattaci.html';
?>
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/head.php"; ?>
<body class="asor-page-contatti">
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/header.php"; ?>



  
	<!-- MASTHEAD -->
	<div class="wrap t3-masthead ">
			<div class="ja-masthead has-bg " >
	    <div class="ja-masthead-detail">
		<h3 class="ja-masthead-title">Contattaci</h3>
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
<article itemscope itemtype="http://schema.org/Article">
  <meta itemscope itemprop="mainEntityOfPage" itemType="https://schema.org/WebPage" itemid="https://asor.info/contattaci.html"/>
	<meta itemprop="inLanguage" content="it-IT" />

	
<!-- Aside -->
<aside class="article-aside clearfix">
  
    	
					<div class="btn-group pull-right">
				<a class="btn dropdown-toggle" data-toggle="dropdown" href="#"> <span class="fa fa-cog"></span> <span class="caret"><span class="element-invisible">Empty</span></span> </a>
								<ul class="dropdown-menu">
											<li class="print-icon"> <a href="/contattaci.html?tmpl=component&amp;print=1&amp;page=" title="Stampa" onclick="window.open(this.href,'win2','status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=yes,width=640,height=480,directories=no,location=no'); return false;" rel="nofollow"><span class="fa fa-print"></span>&#160;Stampa&#160;</a> </li>
																<li class="email-icon"> <a href="mailto:asor@asor.info" title="Email" onclick="window.open(this.href,'win2','width=400,height=350,menubar=yes,resizable=yes'); return false;"><span class="fa fa-envelope"></span> Email</a> </li>
														</ul>
			</div>
		
	  </aside>
<!-- //Aside -->

	
<header class="article-header clearfix">
	<h1 class="article-title" itemprop="headline">
					<a href="/contattaci.html" itemprop="url" title="Contattaci per richiedere informazioni">
				Contatta l&rsquo;Avvocato Martinelli</a>
			</h1>

			</header>





	

	
	<section class="article-content clearfix" itemprop="articleBody">
		<div class="popin">


<div class="row">
<div class="col-md-6">
  <address>
  <span class="indirizzo"><strong>Avv. Domenico Martinelli – ASOR (Avvocati Solidali Riuniti)</strong> <br /> <a href="https://goo.gl/maps/vDk18Tj8tndDFKVj6" rel="noopener noreferrer nofollow" target="_blank" style="color:#000 !important">Viale Delle Medaglie D'Oro, 175<br /> Roma (RM) 00136</a><br /> <a href="tel:+390686872978" rel="noopener"><strong><abbr title="Telefono" style="color:#008f33!important;text-decoration:none">Chiama l&rsquo;Avvocato Martinelli: </abbr> <span style="color:#008f33!important;">06 86 872 978</span></strong></a><br /> <!--<abbr title="Fax">FAX:</abbr> 0863.995148<br />-->
  <!--  <br>Coord. GPS: 41.91646414501528, 12.442404006800261 -->
   <!-- <br><a href="https://goo.gl/maps/vDk18Tj8tndDFKVj6" rel="noopener noreferrer nofollow" target="_blank" style="color:#000 !important">Google Maps: <span style="color:#000 !important;font-family:arial narrow !important">goo.gl/maps/vDk18Tj8tndDFKVj6</span></a> -->
    </span>
    <br><br>
   <!-- <strong>Email:</strong> <a href="mailto:asor@asor.info" ><span class="testo-email" style="color:#008f33!important;"> <strong>asor@asor.info</strong></span></a> -->
  </address>
  </div>
  <div class="col-md-6"><br /><?php $asor_nb_modifier = 'asor-numero-blu-forma--inline'; include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'; ?></div>
</div>
</div>
<p> </p>
<div class="asor-contatti-form-wrap">
<p class="text-info asor-contatti-intro" style="font-size: 18px;">Parla con l&rsquo;<strong>Avvocato Domenico Martinelli</strong> o richiedi di essere ricontattato. Descrivi soltanto l&rsquo;area generale della richiesta: i dettagli riservati verranno affrontati direttamente con il professionista.<br/>
Compila il modulo sottostante oppure chiama il <a href="tel:+390686872978">06 86872978</a>.</p>
<?php
require_once __DIR__ . '/includes/asor-form-status-messages.php';
$asor_form_alert = asor_form_status_alert('contact');
if ($asor_form_alert !== '') {
    echo $asor_form_alert;
}
?>
<div class="semanticui-body G2-joomla chronoforms  index">
	<form action="/send-contact.php" method="post" name="display-section1" id="display-section1" class="ui form asor-contact-form">
	<input type="hidden" name="form_source" value="contact" />
	<div class="field " ><label for="nome" >Nome</label>
<input data-validationrules='{"identifier":"nome-main","rules":[{"type":"required","prompt":"Errore nel campo \"Nome\""},{"type":"minLength[3]","prompt":"Errore nel campo \"Nome\""},{"type":"maxLength[40]","prompt":"Errore nel campo \"Nome\""}]}' data-validate="nome-main" placeholder="" name="nome" id="nome" value="" type="text" /></div><div class="field " ><label for="email" >Email</label>
<input data-validationrules='{"identifier":"email-main","rules":[{"type":"required","prompt":"Errore nel campo \"Email\""},{"type":"email","prompt":"Errore nel campo \"Email\""},{"type":"minLength[10]","prompt":"Errore nel campo \"Email\""}]}' data-validate="email-main" placeholder="" name="email" id="email" value="" type="text" /></div><div class="field " ><label for="telefono" >Telefono</label>
<input placeholder="" name="telefono" id="telefono" value="" type="text" /></div><div class="field " ><label for="indirizzo" >Indirizzo</label>
<input placeholder="" name="indirizzo" id="indirizzo" value="" type="text" /></div><div class="field " ><label for="oggetto" >Oggetto</label>
<input data-validationrules='{"identifier":"oggetto-main","rules":[{"type":"required","prompt":"Errore nel campo del titolo del messaggio"},{"type":"minLength[3]","prompt":"Errore nel campo del titolo del messaggio"},{"type":"maxLength[80]","prompt":"Errore nel campo del titolo del messaggio"}]}' data-validate="oggetto-main" placeholder="" name="oggetto" id="oggetto" value="" type="text" /></div><div class="field " ><label for="messaggio" >Messaggio</label>
<textarea data-validationrules='{"identifier":"messaggio-main","rules":[{"type":"required","prompt":"Errore nel campo messaggio"},{"type":"minLength[4]","prompt":"Errore nel campo messaggio"},{"type":"maxLength[1000]","prompt":"Errore nel campo messaggio"}]}' data-validate="messaggio-main" rows="6" name="messaggio" id="messaggio" placeholder="" type="textarea" data-rows="6" ></textarea></div><p>Leggi l'<a href="/contattaci/privacy-cookies.html">informativa sulla privacy</a></p><div class="field " ><div class="ui checkbox" ><input type="hidden" name="accetto_linformativa_sulla_privacy" value="" data-ghost="1" />
<input data-validationrules="{&quot;identifier&quot;:&quot;accetto_linformativa_sulla_privacy-main&quot;,&quot;rules&quot;:[{&quot;type&quot;:&quot;checked&quot;,&quot;prompt&quot;:&quot;E' necessario accettare l'informativa sulla privacy&quot;}]}" data-validate="accetto_linformativa_sulla_privacy-main" name="accetto_linformativa_sulla_privacy" id="accetto_linformativa_sulla_privacy" value="Accetto l'informativa sulla privacy" data-value="" type="checkbox" />
<label for="accetto_linformativa_sulla_privacy" >Accetto l'informativa sulla privacy</label></div></div><div class="field required" ><label for="asor_math_answer">Verifica anti-spam</label>
<div id="google_nocaptcha8" ><?php include __DIR__ . '/includes/asor-captcha-widget.php'; ?><div id="error_captcha_code" class="jl_error"></div></div><button class="ui button yellow" type="submit" name="Invia Messaggio" id="button7" value="" data-selections="0" data-message="Seleziona un'opzione dalla lista" >Invia Messaggio</button>	</form>

</div><a href="http://www.chronoengine.com/" target="_blank" class="chronoforms6_credits asor-contatti-chrono-credits" rel="noopener noreferrer">Form by ChronoForms - ChronoEngine.com</a>
</div>
<p> </p>
<div class="asor-contatti-map-wrap">
	<a class="asor-contatti-map-link" href="https://goo.gl/maps/vDk18Tj8tndDFKVj6" rel="noopener noreferrer nofollow" target="_blank" title="Apri Google Maps">
		<img class="asor-contatti-map-img" src="/images/mappa-stradale-ASOR---mini-02.png" alt="Mappa stradale: sede ASOR, Viale delle Medaglie d&apos;Oro 175, Roma" loading="lazy" />
	</a>
	<p class="asor-contatti-map-caption"><a href="https://goo.gl/maps/vDk18Tj8tndDFKVj6" rel="noopener noreferrer nofollow" target="_blank">Clicca per aprire Google Maps</a></p>
</div>
<p> </p>
<p> </p> 	</section>

				
  <!-- footer -->
    <!-- //footer -->

	
	
	
</article>
<!-- //Article -->


</div>
		</div>
		<!-- //MAIN CONTENT -->

	</div>
</div>


  




  


  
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