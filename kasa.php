<?php
	session_name("PROJEKT_KASA");
	session_start();

	$_SESSION["decyzja"] = false;

	$los1 = rand(1,12);
	$los2 = rand(1,12);
	$los3 = rand(1,12);
	while(($los1 == $los2) || ($los1 == $los3) || ($los2 == $los3)){
		$los1 = rand(1,12);
		$los2 = rand(1,12);
		$los3 = rand(1,12);
	}

	$los4 = rand(1,12);
	$los5 = rand(1,12);
	$los6 = rand(1,12);
	while(($los4 == $los5) || ($los4 == $los6) || ($los5 == $los6)){
		$los4 = rand(1,12);
		$los5 = rand(1,12);
		$los6 = rand(1,12);
	}
	
	@$xml = simplexml_load_file("https://static.nbp.pl/dane/kursy/xml/LastC.xml");

	function pokaz1(int $los, mixed $plik){
		if($plik == false){
			echo "<br/><b><i><u>Wystąpił błąd przy ładowaniu danych.</u></i></b>";
		}else{
			switch($los){
				case 1: $zmienione = floatval(str_replace(",",".",$plik->pozycja[0]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> USD</i>"; break;
				case 2: $zmienione = floatval(str_replace(",",".",$plik->pozycja[1]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> AUD</i>"; break;
				case 3: $zmienione = floatval(str_replace(",",".",$plik->pozycja[2]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> CAD</i>"; break;
				case 4: $zmienione = floatval(str_replace(",",".",$plik->pozycja[3]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> EUR</i>"; break;
				case 5: $zmienione = floatval(str_replace(",",".",$plik->pozycja[4]->kurs_kupna)); $podsumowanie = round(100/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> HUF</i>"; break;
				case 6: $zmienione = floatval(str_replace(",",".",$plik->pozycja[5]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> CHF</i>"; break;
				case 7: $zmienione = floatval(str_replace(",",".",$plik->pozycja[6]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> GBP</i>"; break;
				case 8: $zmienione = floatval(str_replace(",",".",$plik->pozycja[7]->kurs_kupna)); $podsumowanie = round(100/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> JPY</i>"; break;
				case 9: $zmienione = floatval(str_replace(",",".",$plik->pozycja[8]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> CZK</i>"; break;
				case 10: $zmienione = floatval(str_replace(",",".",$plik->pozycja[9]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> DKK</i>"; break;
				case 11: $zmienione = floatval(str_replace(",",".",$plik->pozycja[10]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> NOK</i>"; break;
				case 12: $zmienione = floatval(str_replace(",",".",$plik->pozycja[11]->kurs_kupna)); $podsumowanie = round(1/$zmienione,2); echo "<br/><b>1 </b><i>PLN</i> - <b>".$podsumowanie."</b><i> SEK</i>";
			}
		}
	}

	function pokaz2(int $los, mixed $plik){
		if($plik == false){
			echo "<br/><b><i><u>Wystąpił błąd przy ładowaniu danych.</u></i></b>";
		}else{
			switch($los){
				case 1: $zmienione = floatval(str_replace(",",".",$plik->pozycja[0]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>USD</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 2: $zmienione = floatval(str_replace(",",".",$plik->pozycja[1]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>AUD</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 3: $zmienione = floatval(str_replace(",",".",$plik->pozycja[2]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>CAD</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 4: $zmienione = floatval(str_replace(",",".",$plik->pozycja[3]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>EUR</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 5: $zmienione = floatval(str_replace(",",".",$plik->pozycja[4]->kurs_sprzedazy)); $podsumowanie = round($zmienione/100,2); echo "<br/><b>1 </b><i>HUF</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 6: $zmienione = floatval(str_replace(",",".",$plik->pozycja[5]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>CHF</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 7: $zmienione = floatval(str_replace(",",".",$plik->pozycja[6]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>GBP</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 8: $zmienione = floatval(str_replace(",",".",$plik->pozycja[7]->kurs_sprzedazy)); $podsumowanie = round($zmienione/100,2); echo "<br/><b>1 </b><i>JPY</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 9: $zmienione = floatval(str_replace(",",".",$plik->pozycja[8]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>CZK</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 10: $zmienione = floatval(str_replace(",",".",$plik->pozycja[9]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>DKK</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 11: $zmienione = floatval(str_replace(",",".",$plik->pozycja[10]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>NOK</i> - <b>".$podsumowanie."</b><i> PLN</i>"; break;
				case 12: $zmienione = floatval(str_replace(",",".",$plik->pozycja[11]->kurs_sprzedazy)); $podsumowanie = round($zmienione,2); echo "<br/><b>1 </b><i>SEK</i> - <b>".$podsumowanie."</b><i> PLN</i>";
			}
		}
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
      		<meta property="og:url" content="https://szulczyk.pl/projekt-17/kasa"/>
      		<meta property="og:title" content="Szulczyk.pl | Projekt 17"/>
      		<meta property="og:description" content="Przelicznik Walut"/>
      		<meta property="og:image" content="../favicon-512x512.webp"/>

			<title>Przelicznik Walut</title>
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
					<div id="naglowek">Przelicznik Walut</div>
					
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

					<?php
						echo "<div id='wylosowane'>Różne losowe przeliczenia <i>PLN</i> na <i>Obcą Walutę</i>:";
						pokaz1($los1,$xml);
						pokaz1($los2,$xml);
						pokaz1($los3,$xml);
						echo "<br/><br/>";

						echo "Różne losowe przeliczenia <i>Obcych Walut</i> na <i>PLN</i>:";
						pokaz2($los4,$xml);
						pokaz2($los5,$xml);
						pokaz2($los6,$xml);
						echo "</div><br/>";

						echo "<div id='zmiana'>Wszystkie kursy i przeliczenia walut pochodzą ze strony NBP i są aktualizowane w każdy dzień roboczy w godzinach <u>7:45 - 8:15</u>.<br/>";
						if($xml == false){
							$data = "<b><i>Wystąpił błąd przy ładowaniu danych.</i></b>";
						}else{
							$data = date_format(date_create($xml->data_publikacji),"d.m.Y");
						}
						echo "Ostatnia aktualizacja wartości walut: <u>".$data."</u></div>";
					?>
					
					<div id="stopka">&copy; 2025 Szulczyk - Przemysław Szułczyński</div>
				</div>
			</body>
	</html>