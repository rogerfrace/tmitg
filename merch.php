<?php require_once "functions.php"; ?>
<!DOCTYPE html>
<html	lang="en" 
		prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# article: http://ogp.me/ns/article#">
<head>
	<meta charset="utf-8" />
	<title>the Machine in the Garden - merchandise</title>
	<meta name="description" content="Buy the Machine in the Garden's CDs, t-shirts, and Mirabilis releases on Bandcamp — physical and digital merch from the goth/etherealwave duo." />
	<meta name="language" content="en-US" />
	<meta property="og:title" content="the Machine in the Garden - merchandise" />
	<meta property="og:url" content="https://www.tmitg.com/merch.php" />
	<meta property="og:image" content="https://www.tmitg.com/albums/impermanenceOG.jpg">
	<meta property="og:image:alt" content="Album cover artwork for the Machine in the Garden Impermanence">
	<meta property="og:image:type" content="image/jpeg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="1079">
	<meta property="og:description" content="Buy the Machine in the Garden's CDs, t-shirts, and Mirabilis releases on Bandcamp — physical and digital merch from the goth/etherealwave duo." />
	<meta name="copyright" content="<?=date('Y',time());?>" />
	<?php include_once "headers-additional.php"; ?>
	<script>
		jQuery(document).ready(function(){
			if (typeof jQuery.colorbox === 'undefined') {
				console.error('Colorbox not loaded');
				return; // or handle gracefully
			}
			// from https://stackoverflow.com/questions/16553075/colorbox-add-alt-text-to-gallery-images
			jQuery.colorbox.settings.createImg = function(){
				var img = new Image();
				var alt = $(this).attr('data-alt');
				var title = $(this).attr('data-title');

				if (alt) {
					img.alt = alt;
				}
				if (title) {
					img.title = title;
				}
				return img;
			};
			jQuery(".imglink").colorbox({rel:'gallery', transition:"fade", width:"75%", height:"75%"});
		});
	</script>
</head>

<body id="merch">

<?php get_header(); ?>

<main class="mainbody">

<h1 class="wai">the Machine in the Garden merchandise</h1>

<ul aria-label="Where to Buy">
	<li>Physical products are sold through <a rel="noopener noreferrer" href="https://tmitg.bandcamp.com/merch">Bandcamp</a> and <a rel="noopener noreferrer" href="https://elasticstage.com/tmitg">ElasticStage</a></li>
	
	<li>T-shirts are sold through <a rel="noopener noreferrer" href="https://tonethreads.com/tmitg">ToneThreads</a> and <a rel="noopener noreferrer" href="https://tmitg.bandcamp.com/merch">Bandcamp</a></li>
	
	<li><a rel="noopener noreferrer" href="https://music.apple.com/us/artist/the-machine-in-the-garden/5985533?itsct=music_box&itscg=30200&at=1000l35Bw&ls=1&app=music">Listen on Apple Music</a></li>
	
	<li><a rel="noopener noreferrer" href="https://open.spotify.com/artist/4XD8OHY6EPmFObxYhXUg5Y?si=JCN-IFLuSImDHEwA-0tPnw">Listen on Spotify</a></li>
	
	<li>You can stream or buy digital or CDs from <a rel="noopener noreferrer" href="https://amzn.to/3iIbi9c">amazon.com</a></li>
</ul>

<hr />

<section aria-label="Special Offers">
<?php if (
		(date("Ymd",time()) == "20130522")
	): ?>

<div style="padding:0.5em; border:2px solid #990000;">
	13% off all orders for World Goth Day &mdash; use coupon code "GOTHDAY2013"
</div>

<?php else: ?>

<div style="padding:0.5em; border:2px solid #990000;">
For band news and special offers, be sure to follow us on <a href="https://www.facebook.com/tmitg" rel="noopener noreferrer">Facebook</a> or <a href="https://bsky.app/profile/tmitg.bsky.social" rel="noopener noreferrer">Bluesky</a>.
</div>

<?php endif; ?>
</section>

<hr />

<?php
// for the meta priceValidUntil
$validUntil = date('Y-m-d',strtotime(date("Y-m-d", time()) . " + 365 day"));
?>
<div role="region" aria-label="TMITG albums">

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/impermanenceico.jpg" alt="Impermanence" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Impermanence</em></h2>
	<meta property="sku" content="dxm-012-dig" />
	<span property="mpn">dxm-012-dig/cd/ep</span> &copy;<span property="releaseDate">2026</span><br />
	(<span property="description">6 song EP</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/impermanence.php">more information <span class="wai">about Impermanence</span></a><br />
		<strong class="price" property="price" content="6.00">$6 <small>(digital)</small></strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="885000561108" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<div><a class="atcss" href="https://tmitg.bandcamp.com/album/impermanence" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Digital <span class="wai">: Impermanence</span></a></div>
		<div style="margin-top:3px;"><a class="atcss" href="https://elasticstage.com/tmitg" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ElasticStage'});">Buy CD or Vinyl <span class="wai">: Impermanence</span></a></div>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/placesico.jpg" alt="places in between CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Places in Between</em></h2>
	<meta property="sku" content="dxm-008-cd" />
	<span property="mpn">dxm-008-cd</span> &copy;<span property="releaseDate">2020</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/places.php">more information <span class="wai">about Places in Between</span></a><br />
		<strong class="price" property="price" content="10.00">$10</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="195269018252" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/places-in-between" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: Places in Between</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/baatsico.jpg" alt="before and after the storm CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Before and After the Storm</em></h2>
	<meta property="sku" content="dxm-005-cdse" />
	<span property="mpn">dxm-005-cdse</span> &copy;<span property="releaseDate">2011</span><br />
	(<span property="description">Special Edition CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/storm.php">more information <span class="wai">about Before and After the Storm</span></a><br />
		<strong class="price" style="color:#E00;"><small>Out of Print</small></strong>
		<meta property="availability" content="https://schema.org/SoldOut">
		<meta property="priceCurrency" content="USD" />
		<meta property="price" content="8.00" />
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="gtin12" content="885767743120" />
		<a class="atcss" href="https://tmitg.bandcamp.com/album/before-and-after-the-storm" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Digital <span class="wai">: Before and After the Storm</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/xvico.jpg" alt="XV CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">XV</em></h2>
	<meta property="sku" content="dxm-015-cd" />
	<span property="mpn">dxm-015-cd</span> &copy;<span property="releaseDate">2007</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/xv.php">more information <span class="wai">about XV</span></a><br />
		<strong class="price" property="price" content="7.50">$7.50</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="634479658679" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/xv" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: XV</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/spico.jpg" alt="shadow puppets CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Shadow Puppets</em></h2>
	<meta property="sku" content="MPP975" />
	<span property="mpn">MPP975</span> &copy;<span property="releaseDate">2005</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/shadowpuppets.php">more information <span class="wai">about Shadow Puppets</span></a><br />
		<strong class="price" property="price" content="8.00">$8</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="685879997523" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/shadow-puppets" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: Shadow Puppets</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/asphodelico.jpg" alt="asphodel CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Asphodel</em></h2>
	<meta property="sku" content="MPP986" />
	<span property="mpn">MPP986</span> &copy;<span property="releaseDate">2002</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/asphodel.php">more information <span class="wai">about Asphodel</span></a><br />
		<strong class="price" property="price" content="8.00">$8</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="685879998629" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/asphodel" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: Asphodel</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/mistsico.jpg" alt="out of the mists CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Out of the Mists</em></h2>
	<meta property="sku" content="MPP994" />
	<span property="mpn">MPP994</span> &copy;<span property="releaseDate">2000</span><br />
	(<span property="description">full-length enhanced digipack CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/mists.php">more information <span class="wai">about Out of the Mists</span></a><br />
		<strong class="price" property="price" content="8.00">$8</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="685879999428" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/out-of-the-mists" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: Out of the Mists</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/wintersico.jpg" alt="one winters night CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">One Winter's Night&hellip;</em></h2>
	<meta property="sku" content="MPP999" />
	<span property="mpn">MPP999</span> &copy;<span property="releaseDate">1999</span><br />
	(<span property="description">full-length digipack CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/winters.php">more information <span class="wai">about One Winter's Night&hellip;</span></a><br />
		<strong class="price" property="price" content="8.00">$8</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="685879999923" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/one-winters-night" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: One Winter's Night&hellip;</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/underworldico.jpg" alt="underworld CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Underworld</em></h2>
	<meta property="sku" content="dxm-001-cd" />
	<span property="mpn">dxm-001-cd</span> &copy;<span property="releaseDate">1997</span><br />
	<span property="mpn">dxm-013-cd</span> &copy;<span property="releaseDate">2026</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/underworld.php">more information <span class="wai">about Underworld</span></a><br />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<strong class="price" property="price" content="8.00">$8 <small>(digital)</small></strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="gtin12" content="792733800421" />
		<a class="atcss" href="https://tmitg.bandcamp.com/album/underworld" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Digital <span class="wai">: Underworld</span></a>
		<div style="margin-top:3px;"><a class="atcss" href="https://elasticstage.com/tmitg" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ElasticStage'});">Buy CD Reissue <span class="wai">: Underworld</span></a></div>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/vsico.jpg" alt="veils and shadows EP CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">Veils and Shadows EP</em></h2>
	<meta property="sku" content="ISOL8-002-2" />
	<span property="mpn">ISOL8-002-2</span> &copy;<span property="productionDate">1993</span><meta property="releaseDate" content="1994-09-12" /><br />
	<span property="mpn">dxm-014-ep</span> &copy;<span property="productionDate">2026</span><meta property="releaseDate" content="2026-11-27" /><br />
	(<span property="description">4 song EP</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="/vs.php">more information <span class="wai">about Veils and Shadows EP</span></a><br />
		<strong class="price" property="price" content="3.00">$3 <small>(digital)</small></strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="780444900226" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://tmitg.bandcamp.com/album/veils-and-shadows-ep" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy CD or Digital <span class="wai">: Veils and Shadows EP</span></a>
		<div style="margin-top:3px;"><a class="atcss" href="https://elasticstage.com/tmitg" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ElasticStage'});">Buy Vinyl <span class="wai">: Veils and Shadows EP</span></a></div>
	</div>
</div>
</section> <!-- /itemcontainer -->

</div> <!-- end region -->

<br style="clear:both;" />


<div role="region" aria-label="Mirabilis albums">

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/hereaftersm.jpg" alt="mirabilis here and the hereafter CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">Mirabilis</span></span><br />
	<em property="name">Here and the Hereafter</em></h2>
	<span style="font-weight:normal; font-size:.75em;">(Summer's other project)</span><br />
	<meta property="sku" content="PRO307" />
	<span property="mpn">PRO307</span> &copy;<span property="releaseDate">2014</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="http://www.mirabilismusic.com/hereafter.php">more information <span class="wai">about Here and the Hereafter</span></a><br />
		<strong class="price" property="price" content="10.00">$10</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://projektrecords.bandcamp.com/album/here-and-the-hereafter" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: Here and the Hereafter</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/subrosaico.jpg" alt="mirabilis sub rosa CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">Mirabilis</span></span><br />
	<em property="name">Sub Rosa</em></h2>
	<span style="font-weight:normal; font-size:.75em;">(Summer's other project)</span><br />
	<meta property="sku" content="PRO207" />
	<span property="mpn">PRO207</span> &copy;<span property="releaseDate">2007</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="http://www.mirabilismusic.com/subrosa.php">more information <span class="wai">about Sub Rosa</span></a><br />
		<strong class="price" property="price" content="7.00">$7</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="617026020723" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://mirabilis.bandcamp.com/album/sub-rosa" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: Sub Rosa</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/pleiadescoversm.jpg" alt="mirabilis pleiades CD" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">Mirabilis</span></span><br />
	<em property="name">Pleiades</em></h2>
	<span style="font-weight:normal; font-size:.75em;">(Summer's other project)</span><br />
	<meta property="sku" content="PRO206" />
	<span property="mpn">PRO206</span> &copy;<span property="productionDate">2004</span>, reissued <span property="releaseDate">2007</span><br />
	(<span property="description">full-length CD</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="http://www.mirabilismusic.com/pleiades.php">more information <span class="wai">about Pleiades</span></a><br />
		<strong class="price" property="price" content="7.00">$7</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<meta property="gtin12" content="617026020624" />
		<div property="hasMerchantReturnPolicy" typeof="MerchantReturnPolicy">
			<meta property="merchantReturnLink" content="https://www.tmitg.com/policy.php" />
		</div>
		<div property="shippingDetails" typeof="OfferShippingDetails">
			<meta property="shippingSettingsLink" content="https://www.tmitg.com/policy.php" />
			<div property="shippingOrigin" typeof="DefinedRegion">
				<meta property="addressCountry" content="USA" />
				<meta property="addressRegion" content="Texas" />
			</div>
		</div>
		<a class="atcss" href="https://mirabilis.bandcamp.com/album/pleiades" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: Pleiades</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<img src="/albums/7inchsm.jpg" alt="mirabilis 7-inch" property="image" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">Mirabilis</span></span><br />
	<em property="name">Self-Titled 7-inch</em></h2>
	<span style="font-weight:normal; font-size:.75em;">(Summer's other project)</span><br />
	<meta property="sku" content="FD106" />
	<span property="mpn">FD106</span> &copy;2003<br />
	(<span property="description">4 song EP</span>)
	<div class="pricecart" property="offers" typeof="Offer">
		<a property="url" href="http://www.mirabilismusic.com/7inch.php">more information <span class="wai">about Mirabilis 7-inch</span></a><br />
		<strong class="price" style="color:#E00;">Out of Print</strong>
		<meta property="availability" content="https://schema.org/SoldOut">
		<meta property="priceCurrency" content="USD" />
		<meta property="price" content="3.00" />
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<a class="atcss" href="https://mirabilis.bandcamp.com/album/mirabilis-7-ep" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Digital <span class="wai">: Mirabilis 7-inch</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

</div> <!-- end region -->

<br style="clear:both;" /><hr><br />


<div role="region" aria-label="TMITG shirts">

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/nebulashirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="impermanence nebula t-shirt" title="impermanence nebula t-shirt"><img src="/images/nebulashirtico.jpg" alt="tmitg impermanence nebula t-shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/nebulashirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">"Impermanence nebula" t-shirt</em></h2>
	<span property="description">(The Lion Nebula from the cover of the Impermanence EP - click picture to view larger image)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="15.00">$15</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://shop.tonethreads.com/products/the-machine-in-the-garden-impermanence-nebula-shirt-black-unisex-t-shirt-35013" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ToneThreads'});">Buy Now <span class="wai">: impermanence nebula t-shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/leafgirlshirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="leafgirl t-shirt" title="leafgirl t-shirt"><img src="/images/leafgirlshirtico.jpg" alt="tmitg leafgirl t-shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/leafgirlshirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">"Leafgirl" t-shirt</em></h2>
	<span property="description">(magenta on black: a recreation of our very first shirt design from 1998! - click picture to view larger image)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="15.00">$15</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://shop.tonethreads.com/products/the-machine-in-the-garden-leafgirl-shirt-black-unisex-t-shirt-34255" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ToneThreads'});">Buy Now <span class="wai">: leafgirl t-shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/tealshirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="vintage ornament design t-shirt" title="vintage ornament design t-shirt"><img src="/images/tealshirtico.jpg" alt="tmitg vintage ornament design t-shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/tealshirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">"vintage ornament" design t-shirt</em></h2>
	<span property="description">(teal "vintage ornament" design with silver text, black short sleeve, unisex or ladies cut v-neck - click picture to view larger image)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="15.00">$15</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://shop.tonethreads.com/products/the-machine-in-the-garden-vintage-ornament-shirt-black-unisex-t-shirt-33561" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'ToneThreads'});">Buy Now <span class="wai">: vintage ornament design t-shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/redshirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="red design t-shirt" title="red design t-shirt"><img src="/images/redshirtico.jpg" alt="tmitg red design t-shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/redshirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">red design t-shirt</em></h2>
	<span property="description">(red spiral with white text - click picture to view larger image)<br /><br />
	short-sleeve (M, L, or XL)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="8.00">$8</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://tmitg.bandcamp.com/merch/tmitg-red-design-shirt" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: red design t-shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />
   
<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/redbandedtshirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="red design baby-doll shirt" title="red design baby-doll shirt"><img src="/images/redbandedico.jpg" alt="tmitg red design baby-doll" /></a>
	<meta property="image" content="https://www.tmitg.com/images/redbandedtshirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">red design t-shirt (baby-doll)</em></h2>
	<span property="description">(red spiral with white text - click picture to view larger image)<br /><br />
	baby-doll with red bands on collar and sleeves (M, L, or XL)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="10.00">$10</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://tmitg.bandcamp.com/merch/tmitg-red-design-baby-doll-shirt" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: red design baby doll shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/redshirtraglan.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="red design ladies raglan shirt" title="red design ladies raglan shirt"><img src="/images/redshirtraglanico.jpg" alt="tmitg red design ladies raglan shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/redshirtraglan.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">red design t-shirt (raglan)</em></h2>
	<span property="description">(red spiral with white text - click picture to view larger image)<br /><br />ladies shirt with &frac34; length red raglan sleeves (M or L)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="12.00">$12</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
		<a class="atcss" href="https://tmitg.bandcamp.com/merch/tmitg-red-design-raglan-shirt" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: red design raglan shirt</span></a>
	</div>
</div>
</section> <!-- /itemcontainer -->

<br style="clear:both;" />
 
<section class="itemcontainer" vocab="https://schema.org/" typeof="Product">
<div class="itempic">
	<a role="button" aria-haspopup="dialog" href="images/tulipshirt.jpg" class="imglink" data-title="tMitG t-shirts" data-alt="tulip t-shirt" title="tulip t-shirt"><img src="/images/tulipshirtico.jpg" alt="tmitg tulip t-shirt" /></a>
	<meta property="image" content="https://www.tmitg.com/images/tulipshirt.jpg" />
</div>
<div class="itemdesc">
	<h2><span property="brand" vocab="https://schema.org/" typeof="Brand"><span property="name">the Machine in the Garden</span></span><br />
	<em property="name">tulip t-shirt</em></h2>
	<span property="description">(purple tulip with silver text - click picture to view larger image)<br /><br />long-sleeve (XL)</span>
	<div class="pricecart" property="offers" typeof="Offer">
		<strong class="price" property="price" content="10.00">$10</strong>
		<meta property="priceValidUntil" content="<?=$validUntil;?>" />
		<meta property="availability" content="https://schema.org/OnlineOnly">
		<meta property="priceCurrency" content="USD" />
			<a class="atcss" href="https://tmitg.bandcamp.com/merch/tmitg-tulip-long-sleeve-shirt" onclick="gtag('event','add_to_cart',{'event_category':'ecommerce','event_label':'Bandcamp'});">Buy Now <span class="wai">: tulip long sleeve shirt</span></a>
		</div>
	</div>
</div>
</section> <!-- /itemcontainer -->

</div> <!-- end region -->

      <br style="clear:both;" /><br />

</main>

</body>
</html>
