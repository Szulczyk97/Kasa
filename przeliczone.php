<?php
	session_name("PROJEKT_KASA");
	session_start();

	if(!isset($_SESSION["decyzja"]) || $_SESSION["decyzja"] == false){
		header("Location: kasa"); exit();
	}
?>
<!doctype html>
	<html lang="pl">
		<head>
			<meta charset="UTF-8"/>
			<meta name="author" content="Przemysław Szułczyński"/>
			<meta name="robots" content="index, follow"/>
			<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
			<meta name="description" content="Projekt Kasa - program pozwalający na przeliczenie pieniędzy na obcą walutę lub na walutę ojczystą."/>

			<meta property="og:type" content="website"/>
      		<meta property="og:url" content="https://szulczyk.pl/projekt-17/przeliczone"/>
      		<meta property="og:title" content="Szulczyk.pl | Projekt 17: Wynik"/>
      		<meta property="og:description" content="Wynik Przeliczenia"/>
      		<meta property="og:image" content="../favicon-512x512.webp"/>

			<title>Wynik Przeliczenia</title>
			<link rel="stylesheet" media="(width >= 1350px)" href="./css_kasa/kasa_domyslne.css"/>
			<link rel="stylesheet" media="(1000px <= width < 1350px)" href="./css_kasa/kasa_maly_komputer.css"/>
			<link rel="stylesheet" media="(640px <= width < 1000px)" href="./css_kasa/kasa_tablet.css"/>
			<link rel="stylesheet" media="(width < 640px)" href="./css_kasa/kasa_telefon.css"/>
			<link rel="apple-touch-icon" sizes="180x180" href="../favicon-touch-icon.webp"/>
      		<link rel="icon" type="image/webp" sizes="32x32" href="../favicon-32x32.webp"/>
      		<link rel="icon" type="image/webp" sizes="16x16" href="../favicon-16x16.webp"/>
			<link rel="shortcut icon" href="../favicon.ico"/>
		</head>
			<body>
				<div id="kontener">
					<div id="naglowek">Wynik Przeliczenia</div>
					
					<div id="przelicznik">
						<form action="przelicz" method="post">
							<p class="nadaj">Ile chcesz przeliczyć?<br/><input type="number" step="0.01" min="0.01" max="1000000000" placeholder="50000" name="ile" autocomplete="off" required/></p>
							<p class="nadaj">Wybierz, na jaką walutę chcesz przeliczyć:<br/>
								<select name="jakie" autocomplete="off">
									<optgroup label="Polski Złoty na Obcą Walutę:">
										<option value="1">PLN na USD - USA</option>
										<option value="2">PLN na AUD - Australia</option>
										<option value="3">PLN na CAD - Kanada</option>
										<option value="4" selected>PLN na EUR - Unia Europejska</option>
										<option value="5">PLN na HUF - Węgry</option>
										<option value="6">PLN na CHF - Szwajcaria</option>
										<option value="7">PLN na GBP - Wielka Brytania</option>
										<option value="8">PLN na JPY - Japonia</option>
										<option value="9">PLN na CZK - Czechy</option>
										<option value="10">PLN na DKK - Dania</option>
										<option value="11">PLN na NOK - Norwegia</option>
										<option value="12">PLN na SEK - Szwecja</option>
									</optgroup>
									
									<optgroup label="Obca Waluta na Polskie Złote:">
										<option value="13">USD - USA na PLN</option>
										<option value="14">AUD - Australia na PLN</option>
										<option value="15">CAD - Kanada na PLN</option>
										<option value="16">EUR - Unia Europejska na PLN</option>
										<option value="17">HUF - Węgry na PLN</option>
										<option value="18">CHF - Szwajcaria na PLN</option>
										<option value="19">GBP - Wielka Brytania na PLN</option>
										<option value="20">JPY - Japonia na PLN</option>
										<option value="21">CZK - Czechy na PLN</option>
										<option value="22">DKK - Dania na PLN</option>
										<option value="23">NOK - Norwegia na PLN</option>
										<option value="24">SEK - Szwecja na PLN</option>
									</optgroup>
								</select>
							</p>
							<input type="submit" value="Przelicz"/>
						</form>
					</div>

					<div id="powrot"><a href="kasa">Powrót do Strony Głównej Przelicznika Walut</a></div>

					<?php
						echo "<div id='wynik'>".$_SESSION["przeliczone"]."</div>";
					?>
					
					<div id="stopka">&copy; 2025 Szulczyk - Przemysław Szułczyński</div>
				</div>
			</body>
	</html>