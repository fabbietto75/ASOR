<?php
/**
 * Card CTA "Chiamaci Subito" — stessa su home, pagine interne e articoli.
 * Inclusa da footer.php prima della chiusura .t3-wrapper.
 */
if (defined('ASOR_NAVHELPER_CTA_RENDERED')) {
    return;
}
define('ASOR_NAVHELPER_CTA_RENDERED', true);
?>
	<!-- NAV HELPER -->
	<nav class="wrap t3-navhelper asor-navhelper-cta">
		<div class="container">
			<div class="custom">
				<div class="section-inner acm-inview">
					<div class="acm-hero">
						<div class="hero-bg">
							<img src="/images/stretta-di-mano-cover.png" alt="Stretta di mano — contatta ASOR" loading="lazy" />
						</div>
						<div class="container riduzione-altezza">
							<div class="hero-content aumento-altezza">
								<div class="hero-icon hidden-xs">
									<span class="icofont icofont-ui-dial-phone"></span>
								</div>
								<div class="hero-content-inner">
									<div class="hero-line-1 asor-cta-brand"><span class="asor-cta-brand__mark">A.SO.R</span><span class="asor-cta-brand__name">Avvocati Solidali Riuniti</span></div>
									<br>
									<?php $asor_nb_modifier = 'asor-numero-blu-forma--navhelper'; include __DIR__ . '/numero-blu-header.php'; ?>
									<p class="text-center asor-navhelper-cta-btn-wrap"><a class="btn-success btn-lg btn-chiam-bottom btn-spazio-sopra" href="/contattaci.html">Richiedi di essere ricontattato</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</nav>
	<!-- //NAV HELPER -->
