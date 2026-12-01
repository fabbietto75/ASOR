<?php
$page_title = 'news';
?>
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/head.php"; ?>
<body>
<?php include $_SERVER["DOCUMENT_ROOT"] . "/includes/header.php"; ?>



  
	<!-- MASTHEAD -->
	<div class="wrap t3-masthead ">
			<div class="ja-masthead has-bg " >
	    <div class="ja-masthead-detail">
		<h3 class="ja-masthead-title">A.SO.R.</h3>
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
						<div id="system-message-container">
	</div>

						<div class="tag-category">
	

<form action="https://asor.info/component/tags/tag/news.html" method="post" name="adminForm" id="adminForm" class="form-inline">
		<fieldset class="filters btn-toolbar">
							<div class="btn-group">
					<label class="filter-search-lbl element-invisible" for="filter-search">
						Inserisci parte del titolo&#160;					</label>
					<input type="text" name="filter-search" id="filter-search" value="" class="inputbox" onchange="document.adminForm.submit();" title="Inserisci tutto o una parte del titolo da cercare." placeholder="Inserisci parte del titolo" />
					<button type="button" name="filter-search-button" title="Cerca" onclick="document.adminForm.submit();" class="btn btn-inverse">
						<span class="icon-search"></span>
					</button>
					<button type="reset" name="filter-clear-button" title="Annulla" class="btn btn-inverse" onclick="resetFilter(); document.adminForm.submit();">
						<span class="icon-remove"></span>
					</button>
				</div>
										<div class="btn-group pull-right">
					<label for="limit" class="element-invisible">
						Visualizza n.					</label>
					<select id="limit" name="limit" class="inputbox input-mini" size="1" onchange="this.form.submit()">
	<option value="5">5</option>
	<option value="10">10</option>
	<option value="15">15</option>
	<option value="20">20</option>
	<option value="25">25</option>
	<option value="30">30</option>
	<option value="50">50</option>
	<option value="100">100</option>
	<option value="0">Tutte</option>
</select>
				</div>
						<input type="hidden" name="filter_order" value="" />
			<input type="hidden" name="filter_order_Dir" value="" />
			<input type="hidden" name="limitstart" value="" />
			<input type="hidden" name="task" value="" />
			<div class="clearfix"></div>
		</fieldset>
	
	
	<ul class="category tags-list media-group list-unstyled">
									<li class="media cat-list-row0 clearfix" >
				
																		
										<div class="tag-img">
						<img src="/images/4-immagini-principali-home/faq-AIRA-big.jpg" class="media-object" alt="" loading="lazy" />
					</div>
										<div class="tag-body">
						<h2 class="title">
							<a href="/servizi/ci-occupiamo-di-tutto-noi.html">
								Ci occupiamo di tutto NOI...							</a>
						</h2>
						<p style="text-align: justify;">
Lo studio legale <strong>A.SO.R. (Avvocati Solidali Riuniti)</strong> collabora un con pool di Avvocati e di primari professionisti convenzionati (periti, medici-legali, notai, commercialisti, ingegneri, esperti in cinematica e ricostruzione dell’incidente ecc...), che si distinguono per competenza, affidabilità e garanzia.
</p>
					</div>
				</li>
									<li class="media cat-list-row1 clearfix" >
				
																		
										<div class="tag-img">
						<img src="/images/blog/sinistro-stradale-omicidio-colposo.jpg" class="media-object" alt="Sinistro stradale e omicidio colposo" loading="lazy" />
					</div>
										<div class="tag-body">
						<h2 class="title">
							<a href="/servizi/sinistro-stradale-e-omicidio-colposo.html">
								Sinistro stradale e omicidio colposo							</a>
						</h2>
						<p style="text-align: justify;">La morte improvvisa di un proprio caro è sempre un evento che lascia un vuoto e apre un dramma insostenibile dal punto di vista psicologico e a volte anche economico. La legge riconosce ai prossimi congiunti di una vittima di omicidio colposo (incidente stradale, sul lavoro o malasanità), <strong>il diritto ad ottenere il risarcimento dei danni subiti</strong>.
 </p>
					</div>
				</li>
									<li class="media cat-list-row0 clearfix" >
				
																		
										<div class="tag-img">
						<img src="/images/blog/incidente-stradale-solo-danni-materiali.jpg" class="media-object" alt="Sinistro stradale solo danni materiali" loading="lazy" />
					</div>
										<div class="tag-body">
						<h2 class="title">
							<a href="/servizi/sinistro-stradale-solo-danni.html">
								Sinistro stradale solo danni							</a>
						</h2>
						<p style="text-align: justify;">A seguito di un incidente stradale o altro tipo di sinistro in cui è stato danneggiato un qualsiasi bene materiale, spetta al responsabile civile o, se assicurato, alla compagnia assicurativa, risarcire l'intero danno.</p>


					</div>
				</li>
			</ul>

</form>
	
</div>

		</div>
		<!-- //MAIN CONTENT -->

	</div>
</div>


  
	<!-- NAV HELPER -->
	<nav class="wrap t3-navhelper ">
		<div class="container">
			

<div class="custom"  >
	<div class="section-inner acm-inview">
<div class="acm-hero">
<div class="hero-bg">
      <img src="/images/riquadro-contattaci-subito-534x400.jpg" alt="Contatta ASOR" class="grayscale" loading="lazy" />
    </div>
    <div class="container riduzione-altezza">
      <div class="hero-content aumento-altezza">
        <div class="hero-icon hidden-xs">
          <span class="icofont icofont-ui-dial-phone"></span>
        </div>
        <div class="hero-content-inner">
                    <div class="hero-line-1">
                      
            Chiamaci subito: ti seguiremo in ogni fase          </div>
          
          			<!--Per far riapparire la scritta, scrivere: <div class="hero-line-2">Contattaci senza impegno</div>--> <br>
          			<?php $asor_nb_modifier = 'asor-numero-blu-forma--navhelper'; include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'; ?>
          			<!--<p class="text-center" style="text-align: center; color: #fff !important; font-weight: bold;">Clicca qui sotto per contattarci: </p>-->
					<p class="text-center" style="text-align: center; font-weight: bold;"><a class="btn-success btn-lg btn-chiam-bottom btn-spazio-sopra" href="/contattaci.html">Contattaci senza impegno</a></p>
          
                    <!--<div class="hero-line-3">
            Siamo pronti a combattere per i nostri clienti!          </div>
					-->
                  </div>
      </div>
    </div>
  
</div>
</div>


<style>

/* FIX SOLO MOBILE */
@media (max-width: 768px) {

  /* RIDUCI ALTEZZE */
  .riduzione-altezza {
    padding: 20px 10px !important;
  }

  .aumento-altezza {
    padding: 0 !important;
  }

  /* TESTO PRINCIPALE */
  .hero-line-1 {
    font-size: 20px !important;
    line-height: 1.4;
    text-align: center;
    padding: 0 10px;
  }

  /* IMMAGINE NUMERO VERDE */
  .hero-content-inner img {
    width: 150px !important;
    display: block;
    margin: 15px auto;
  }

  /* BOTTONE */
  .btn-chiam-bottom {
    width: 90%;
    font-size: 16px;
    padding: 12px;
  }

  /* CONTENITORE */
  .hero-content-inner {
    text-align: center;
  }

  /* NASCONDI ICONA TELEFONO (troppo grande su mobile) */
  .hero-icon {
    display: none;
  }

}




</style></div>

		</div>
	</nav>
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