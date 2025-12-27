<?php
$kw = $HTTP_GET_VARS['kw'];

if ($kw != '') $kw = propercase($kw).', ';

function propercase($instr) {
    $words = explode(' ', $instr);
    for ($i=0; $i<count($words); $i++) {
    $s = strtolower($words[$i]);
    $s = substr_replace($s, strtoupper(substr($s, 0, 1)), 0, 1);
    $result .= "$s ";
}
return trim($result);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $kw; ?>FireCD - Professional Pyrotechnique Stock Footage for Film and Video Production</title>
	<meta name="keywords" content="<?php echo $kw; ?>FireCD,Professional Stock Footage,Pyrotechnique Stock Footage,flames,explosion,pyro video,fire Video,Film Production,animated fire" />
	<meta name="description" content="<?php echo $kw; ?>FireCD - Professional Pyrotechnique Stock Footage for Film and Video Production" />
	<meta name="author" content="Stan Carver II,Jordan Wollman" />
	<meta name="cms" content="Purecreate's Broadcast,http://www.purecreate.net" />
	<link href="/assets/styles/global.css" media="screen" rel="Stylesheet" type="text/css" />
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
</head>
<body>
	<div id="header">
		<a href="http://www.firecd.com/"><img src="/assets/images/firecd_logo.gif" alt="FireCD" width="96" height="38" /></a>
		<form action="https://www.paypal.com/cgi-bin/webscr" method="post">
				<input type="hidden" name="cmd" value="_xclick" />
				<input type="hidden" name="business" value="billing@purecreate.net" />
				<input type="hidden" name="item_name" value="FireCD - Downloadable" />
				<input type="hidden" name="item_number" value="FireCD" />
				<input type="hidden" name="amount" value="195.00" />
				<input type="hidden" name="no_shipping" value="0" />
				<input type="hidden" name="return" value="http://www.firecd.com/thankyou/" />
				<input type="hidden" name="cancel_return" value="http://www.firecd.com/" />
				<input type="hidden" name="no_note" value="1" />
				<input type="hidden" name="currency_code" value="USD" />
				<input type="hidden" name="lc" value="US" />
				<input type="hidden" name="bn" value="PP-BuyNowBF" />
				<input type="image" src="/assets/images/ui/buy-now.gif" alt="" name="submit" />
				<img src="https://www.paypal.com/en_US/i/scr/pixel.gif" alt="" width="1" height="1" />
			</form>
	</div>
	<div id="content">
		<p>
			<img src="/assets/images/splashFC.jpg" width="485" height="212" alt="FireCD - The Hottest Pyrotechnic Footage Anywhere!!!" />
		</p>
		<h1>FireCD Only $195</h1>
		<p>The clips on FireCD are actual pyrotechnics effects done by professional motion picture
			pyrotechnic experts. FireCD is all real fire! FireCD can be used to spice up web
			pages, videos, 3D animations, multimedia presentations, or even print design. FireCD
			contains 8 high-quality, full-screen (640x480), 30 fps, uncompressed Targa (.TGA)
			file sequences with alpha channel transparency mattes. Some of the clips are seamless
			loops.</p>
		<table id="samples_table">
			<tr>
				<td>
					<a href="/torch.html" title="FireCD - Camp fire bundle of flames similar to a camp fire">
						<img src="/assets/images/samples/campfire.gif" alt="FireCD's camp fire" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/smallburst.html" title="FireCD - Small burst is a stylish sudden gaseous explosion">
						<img src="/assets/images/samples/smallburst.gif" alt="FireCD's small burst" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/largeburst.html" title="FireCD - Large Burst is a large ignition of gas with trailing burn pattern">
						<img src="/assets/images/samples/largeburst.gif" alt="FireCD's large burst flame stock footage" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/flare.html" title="FireCD - Flare is an explosion of gas simlar to a small nuclear explosion">
						<img src="/assets/images/samples/flare.gif" alt="FireCD's flare stock footage" width="100" height="75" /></a>
				</td>
			</tr>
			<tr class="row2">
				<td>
					<a href="/torch.html" title="FireCD - Torch is bundle of flames similar to a camp fire">Camp Fire</a>
				</td>
				<td>
					<a href="/smallburst.html" title="FireCD - Small burst is a stylish sudden gaseous explosion">Small Burst</a>
				</td>
				<td>
					<a href="/largeburst.html" title="FireCD - Large burst is a large ignition of gas with trailing burn pattern">Large Burst</a>
				</td>
				<td>
					<a href="/flare.html" title="FireCD - Flare is an explosion of gas simlar to a small nuclear explosion">Flare</a>
				</td>
			</tr>
			<tr>
				<td>
					<a href="/torch.html" title="FireCD - A constant flame similar to a torch in a medieval castle">
						<img src="/assets/images/samples/torch.gif" alt="FireCD's torch stock footage" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/wall.html" title="FireCD - A constant burn of flames similar to a fireplace">
						<img src="/assets/images/samples/wall.gif" alt="FireCD's wall of flames stock footage" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/wave.html" title="FireCD - A traveling wave of flames">
						<img src="/assets/images/samples/wave.gif" alt="FireCD's wave of flames stock footage" width="100" height="75" /></a>
				</td>
				<td>
					<a href="/full.html" title="FireCD - Full frame of fire stock video">
						<img src="/assets/images/samples/full.gif" alt="FireCD's full screen of flames stock footage" width="100" height="75" /></a>
				</td>
			</tr>
			<tr class="row2">
				<td>
					<a href="/torch.html" title="FireCD - A constant flame similar to a torch in a medieval castle">Torch</a>
				</td>
				<td>
					<a href="/wall.html" title="FireCD - A constant burn of flames similar to a fireplace">Wall</a>
				</td>
				<td>
					<a href="/wave.html" title="FireCD - A traveling wave of flames">Wave</a>
				</td>
				<td>
					<a href="/full.html" title="FireCD - Full frame of fire stock video">Full</a>
				</td>
			</tr>
		</table>
		<h2>The Short List of Many Kudos</h2>
		<p>FireCD is in use for 10 years in over a thousand video productions, websites, arcade
			games, video games, architectural walk-throughs, virtual worlds, and feature films
			worldwide. FireCD is even included in the popular 3D texture library from <a href="http://marlinstudios.com/"
				target="_blank">Marlin Studios</a>. FireCD has been seen in:</p>
		<table id="kudos_table" width="603" cellspacing="0" cellpadding="0">
			<tr>
				<td><a href="http://www.imdb.com/title/tt0158983/" target="_blank">
					<img src="/assets/images/kudos/south-park.gif" alt="SouthPark the Movie: Bigger, Longer, &amp; Uncut" /></a>
				</td>
				<td><a href="http://www.ea.com/official/cc/firstdecade/us/" target="_blank">
					<img src="/assets/images/kudos/command-and-conquer.gif" alt="Command and Conquer series" /></a>
				</td>
				<td><a href="http://www.thumbwars.com/" target="_blank">
					<img src="/assets/images/kudos/thumb-wars.gif" alt="Steve Oedekerk's Thumb Wars: The Phantom Cuticle" /></a>
				</td>
				<td><a href="http://www.imdb.com/title/tt0216035/" target="_blank">
					<img src="/assets/images/kudos/headless-horseman.gif" alt="The Night of the Headless Horseman" /></a>
				</td>
			</tr>
			<tr>
				<td><a href="http://www.imdb.com/title/tt0158983/" target="_blank">SouthPark the Movie: Bigger, Longer,
					&amp; Uncut</a>
				</td>
				<td>EA Games/Westwood<br /><a href="http://www.ea.com/official/cc/firstdecade/us/" target="_blank">
					<i>Command and Conquer</i></a> series
				</td>
				<td>Steve Oedekerk's<br /><a href="http://www.thumbwars.com/" target="_blank"><i>Thumb Wars: The Phantom Cuticle</i></a>
				</td>
				<td><a href="http://www.imdb.com/title/tt0216035/" target="_blank">The Night of the<br />Headless Horseman</a>
				</td>
			</tr>
		</table>
		<h2>Order FireCD Online</h2>
		<p>Click the Buy Now button below to order FireCD. International availability and shipping
			rates may vary. All prices are in U.S. Dollars. All sales are final.</p>
					<form action="https://www.paypal.com/cgi-bin/webscr" method="post">
						<input type="hidden" name="cmd" value="_xclick" />
						<input type="hidden" name="business" value="billing@purecreate.net" />
						<input type="hidden" name="item_name" value="FireCD - Downloadable" />
						<input type="hidden" name="item_number" value="FireCD" />
						<input type="hidden" name="amount" value="195.00" />
						<input type="hidden" name="no_shipping" value="0" />
						<input type="hidden" name="return" value="http://www.firecd.com/thankyou/" />
						<input type="hidden" name="cancel_return" value="http://www.firecd.com/" />
						<input type="hidden" name="no_note" value="1" />
						<input type="hidden" name="currency_code" value="USD" />
						<input type="hidden" name="lc" value="US" />
						<input type="hidden" name="bn" value="PP-BuyNowBF" />
						<input type="image" src="/assets/images/ui/buy-now.gif" alt="" name="submit" />
						<img src="https://www.paypal.com/en_US/i/scr/pixel.gif" alt="" width="1" height="1" />
								<img src="/assets/images/ui/cc_amex.gif" alt="" />
			<img src="/assets/images/ui/cc_disc.gif" alt="" />
			<img src="/assets/images/ui/cc_mc.gif" alt="" />
			<img src="/assets/images/ui/cc_visa.gif" alt="" />
		</form>
	</div>
	<div id="footer">
		<?php echo $kw; ?>
		&copy; 1997-2007 <a href="http://www.firecd.com/" title="FireCD - Pyrotechnique stock footage for film and video">FireCD.com</a> All Rights Reserved | Site by <a href="http://www.purecreate.net/"
			target="_blank">Purecreate</a>
	</div>

	<script src="http://www.google-analytics.com/urchin.js" type="text/javascript">
	</script>

	<script type="text/javascript">
_uacct = "UA-122204-10";
urchinTracker();
	</script>

</body>
</html>
