<?php
	session_name("PROJEKT_KASA");
	session_start();

	if($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["ile"]) || !isset($_POST["jakie"])){
		header("Location: kasa"); exit();
	}

	$ile_pieniedzy = filter_var($_POST["ile"] ?? null, FILTER_VALIDATE_FLOAT);
	if($ile_pieniedzy == false || $ile_pieniedzy <= 0 || $ile_pieniedzy > 1000000000){
		header("Location: kasa"); exit();
	}

	$na_jaka_wartosc = filter_var($_POST["jakie"] ?? null, FILTER_VALIDATE_FLOAT);
	if($na_jaka_wartosc == false || $na_jaka_wartosc <= 0 || $na_jaka_wartosc > 24){
		header("Location: kasa"); exit();
	}

	$_SESSION["decyzja"] = true;

	@$xml = simplexml_load_file("https://static.nbp.pl/dane/kursy/xml/LastC.xml");
		
	if($xml == false){
		$_SESSION["przeliczone"] = "<b><i><u>Wystąpił błąd przy ładowaniu danych.</u></i></b>";
	}else{
		switch($na_jaka_wartosc){
			case 1: $zmienione = floatval(str_replace(",",".",$xml->pozycja[0]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> USD</i>"; break;
			case 2: $zmienione = floatval(str_replace(",",".",$xml->pozycja[1]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> AUD</i>"; break;
			case 3: $zmienione = floatval(str_replace(",",".",$xml->pozycja[2]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> CAD</i>"; break;
			case 4: $zmienione = floatval(str_replace(",",".",$xml->pozycja[3]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> EUR</i>"; break;
			case 5: $zmienione = floatval(str_replace(",",".",$xml->pozycja[4]->kurs_kupna)); $podsumowanie = round(($ile_pieniedzy*100)/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> HUF</i>"; break;
			case 6: $zmienione = floatval(str_replace(",",".",$xml->pozycja[5]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> CHF</i>"; break;
			case 7: $zmienione = floatval(str_replace(",",".",$xml->pozycja[6]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> GBP</i>"; break;
			case 8: $zmienione = floatval(str_replace(",",".",$xml->pozycja[7]->kurs_kupna)); $podsumowanie = round(($ile_pieniedzy*100)/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> JPY</i>"; break;
			case 9: $zmienione = floatval(str_replace(",",".",$xml->pozycja[8]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> CZK</i>"; break;
			case 10: $zmienione = floatval(str_replace(",",".",$xml->pozycja[9]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> DKK</i>"; break;
			case 11: $zmienione = floatval(str_replace(",",".",$xml->pozycja[10]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> NOK</i>"; break;
			case 12: $zmienione = floatval(str_replace(",",".",$xml->pozycja[11]->kurs_kupna)); $podsumowanie = round($ile_pieniedzy/$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> PLN</i> to po przeliczeniu <b>".$podsumowanie."</b><i> SEK</i>"; break;

			case 13: $zmienione = floatval(str_replace(",",".",$xml->pozycja[0]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> USD</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 14: $zmienione = floatval(str_replace(",",".",$xml->pozycja[1]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> AUD</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 15: $zmienione = floatval(str_replace(",",".",$xml->pozycja[2]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> CAD</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 16: $zmienione = floatval(str_replace(",",".",$xml->pozycja[3]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> EUR</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 17: $zmienione = floatval(str_replace(",",".",$xml->pozycja[4]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*($zmienione/100),2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> HUF</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 18: $zmienione = floatval(str_replace(",",".",$xml->pozycja[5]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> CHF</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 19: $zmienione = floatval(str_replace(",",".",$xml->pozycja[6]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> GBP</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 20: $zmienione = floatval(str_replace(",",".",$xml->pozycja[7]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*($zmienione/100),2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> JPY</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 21: $zmienione = floatval(str_replace(",",".",$xml->pozycja[8]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> CZK</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 22: $zmienione = floatval(str_replace(",",".",$xml->pozycja[9]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> DKK</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 23: $zmienione = floatval(str_replace(",",".",$xml->pozycja[10]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> NOK</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>"; break;
			case 24: $zmienione = floatval(str_replace(",",".",$xml->pozycja[11]->kurs_sprzedazy)); $podsumowanie = round($ile_pieniedzy*$zmienione,2); $_SESSION["przeliczone"] = "<b>".$ile_pieniedzy."</b><i> SEK</i> to po przeliczeniu <b>".$podsumowanie."</b><i> PLN</i>";
		}
	}

	header("Location: przeliczone"); exit();
?>