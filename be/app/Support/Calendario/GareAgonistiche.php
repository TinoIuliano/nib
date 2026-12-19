<?php

namespace App\Support\Calendario;

/** Gare di livello agonistico 2027 in Italia: calendari UCI (professionisti, donne, under 23, juniores) e campionati nazionali UISP e CSI. */
class GareAgonistiche extends Calendario
{
    public static function fonti(): array
    {
        return [
            'La Nazione, calendari UCI delle gare internazionali in Italia 2027' => 'https://www.lanazione.it/sport/altri-sport/ciclismo-calendario-gare-internazionali-d5b00f03',
            'Giro d\'Italia 2027, il percorso' => 'https://sport.sky.it/ciclismo/2026/11/03/giro-d-italia-2027-percorso-tappe',
            'UISP Ciclismo, calendario nazionale 2027' => 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027',
            'CSI, Campionati nazionali 2027 (calendario ciclismo aggiornato al 16 dicembre 2026)' => 'https://www.centrosportivoitaliano.it/eventi/campionatinazionali2027',
            'UCI Cycling calendar 2027' => 'https://www.procyclingstats.com/calendar/uci/year-calendar',
        ];
    }

    protected static function righe(): array
    {
        $pro = 'Professionisti élite';
        $don = 'Donne élite';
        $u23 = 'Under 23';
        $jun = 'Juniores';
        $uisp = 'Campionato nazionale UISP';
        $csi = 'Campionato nazionale CSI';
        $piu = self::PIU_REGIONI;

        return [
            // Campionati nazionali CSI: calendario ciclismo del Centro Sportivo Italiano aggiornato al 16 dicembre 2026
            ['2027-01-31', null, 'Campionato Nazionale di Ciclocross (CSI)', 'Santa Marinella', 'RM', 'Lazio', $csi, true, null, null],
            ['2027-04-11', null, 'Campionato Nazionale di MTB Marathon (CSI)', 'Pico', 'FR', 'Lazio', $csi, true, null, null],
            ['2027-04-18', null, 'Campionato Nazionale di Gran Fondo MTB (CSI)', 'Sperlonga', 'LT', 'Lazio', $csi, true, null, null],
            ['2027-07-04', null, 'Campionato Nazionale di Endurance MTB (CSI)', 'Valentano', 'VT', 'Lazio', $csi, true, null, null],
            ['2027-09-19', null, 'Campionato Nazionale di Escursionismo MTB (CSI)', 'Ferentino', 'FR', 'Lazio', $csi, true, null, null],
            ['2027-03-14', null, 'Campionato Nazionale di Cronometro, individuale e coppie (CSI)', 'Paestum', 'SA', 'Campania', $csi, true, null, null],
            ['2027-05-30', null, 'Campionato Nazionale di Medio Fondo Strada (CSI)', 'Pianopoli', 'CZ', 'Calabria', $csi, true, null, null],
            ['2027-06-05', null, 'Campionato Nazionale di Strada (CSI)', 'Pasturana', 'AL', 'Piemonte', $csi, true, null, null],
            ['2027-06-26', '2027-06-27', 'Campionato Nazionale di Cronoscalata e Ciclo scalata, campionato montagna (CSI)', 'Montefalcone Appennino', 'FM', 'Marche', $csi, true, null, null],
            ['2027-08-29', null, 'Campionato Nazionale di Gravel (CSI)', 'Montorio al Vomano', 'TE', 'Abruzzo', $csi, true, null, null],
            [null, null, 'Campionato Nazionale di Cicloturismo Strada (CSI)', 'Sede da definire', '', 'Da definire', $csi, false, 'Data e sede non ancora comunicate dal CSI.', null],
            [null, null, 'Campionato Nazionale di Strada Seconda Serie (CSI)', 'Sede da definire', '', 'Da definire', $csi, false, 'Data e sede non ancora comunicate dal CSI.', null],
            [null, null, 'Campionato Nazionale di MTB XC (CSI)', 'Sede da definire', '', 'Da definire', $csi, false, 'Data e sede non ancora comunicate dal CSI.', null],

            // Più regioni
            ['2027-03-08', '2027-03-14', 'Tirreno-Adriatico', 'Italia centrale', '', $piu, $pro, true, 'Corsa a tappe UCI WorldTour.', null],
            ['2027-03-17', null, 'Milano-Torino', 'Lombardia – Piemonte', '', $piu, $pro, true, null, null],
            ['2027-03-20', null, 'Milano-Sanremo', 'Milano – Sanremo', '', $piu, $pro, true, 'Classica Monumento, UCI WorldTour.', null],
            ['2027-03-20', null, 'Milano-Sanremo Donne', 'Sanremo', '', $piu, $don, true, null, null],
            ['2027-03-24', '2027-03-28', 'Settimana Internazionale Coppi e Bartali', 'Italia', '', $piu, $pro, true, null, null],
            ['2027-04-19', '2027-04-23', 'Tour of the Alps', 'Trentino-Alto Adige / Tirolo', '', $piu, $pro, true, null, null],
            ['2027-05-08', '2027-05-30', 'Giro d\'Italia (110ª edizione)', 'Italia (partenza da Trieste)', '', $piu, $pro, true, 'Grande Partenza da Trieste con sconfinamento in Slovenia (tappe 1 e 2). L\'8ª tappa, Trasacco – Napoli, arriva a Napoli.', 'https://www.giroditalia.it/il-percorso/'],
            ['2027-05-29', '2027-06-06', 'Giro d\'Italia Women', 'Italia', '', $piu, $don, true, null, null],
            ['2027-06-13', '2027-06-20', 'Giro d\'Italia Next Gen', 'Italia', '', $piu, $u23, true, null, null],
            ['2027-09-07', '2027-09-11', 'Giro della Lunigiana', 'Luni', 'SP', $piu, $jun, true, 'Corsa a tappe internazionale juniores.', null],

            // Abruzzo
            ['2027-09-14', '2027-09-17', 'Il Giro d\'Abruzzo', 'Abruzzo', '', 'Abruzzo', $pro, true, null, null],

            // Emilia-Romagna
            ['2027-09-11', null, 'Memorial Marco Pantani', 'Cesenatico', 'FC', 'Emilia-Romagna', $pro, true, null, null],
            ['2027-10-02', null, 'Giro dell\'Emilia', 'Emilia-Romagna', '', 'Emilia-Romagna', $pro, true, null, null],
            ['2027-10-02', null, 'Giro dell\'Emilia Internazionale Donne', 'Emilia-Romagna', '', 'Emilia-Romagna', $don, true, null, null],
            ['2027-05-09', null, 'Campionato Nazionale Cronometro Individuale (UISP)', 'Pianoro', 'BO', 'Emilia-Romagna', $uisp, true, null, null],
            ['2027-06-02', null, 'Campionato Nazionale Cronoscalata (UISP)', 'Monzuno', 'BO', 'Emilia-Romagna', $uisp, true, null, null],
            ['2027-09-05', null, 'Campionato Nazionale Cronometro a Coppie (UISP)', 'Villafontana', 'BO', 'Emilia-Romagna', $uisp, true, null, null],

            // Friuli-Venezia Giulia
            ['2027-04-25', null, 'Coppa Montes - Gran Premio della Resistenza', 'Monfalcone', 'GO', 'Friuli-Venezia Giulia', $jun, true, null, null],
            ['2027-06-12', null, 'Trofeo Emozione', 'Pordenone', 'PN', 'Friuli-Venezia Giulia', $jun, true, null, null],
            ['2027-09-02', '2027-09-05', 'Giro della Regione Friuli-Venezia Giulia', 'Friuli-Venezia Giulia', '', 'Friuli-Venezia Giulia', $pro, true, null, null],
            ['2027-10-05', null, 'Coppa Città di San Daniele del Friuli', 'San Daniele del Friuli', 'UD', 'Friuli-Venezia Giulia', $u23, true, null, null],

            // Lazio
            ['2027-04-24', null, 'Liberazione Juniores', 'Roma', 'RM', 'Lazio', $jun, true, null, null],
            ['2027-04-25', null, 'Gran Premio della Liberazione', 'Roma', 'RM', 'Lazio', $u23, true, 'Prova internazionale per under 23 e donne élite.', null],

            // Liguria
            ['2027-03-21', null, 'Giro dell\'Appennino Donne', 'Genova', 'GE', 'Liguria', $don, true, null, null],
            ['2027-04-25', null, 'Giro dell\'Appennino', 'Genova', 'GE', 'Liguria', $pro, true, null, null],

            // Lombardia
            ['2027-03-14', null, 'Trofeo Alfredo Binda - Comune di Cittiglio', 'Cittiglio', 'VA', 'Lombardia', $don, true, null, null],
            ['2027-03-29', null, 'Gran Premio del Perdono', 'Melegnano', 'MI', 'Lombardia', $jun, true, null, null],
            ['2027-05-16', null, 'Circuito del Porto - Trofeo Arvedi', 'Cremona', 'CR', 'Lombardia', $pro, true, null, null],
            ['2027-07-06', null, 'Trofeo Città di Brescia - Memorial Rino Fiori', 'Brescia', 'BS', 'Lombardia', $pro, true, null, null],
            ['2027-07-29', null, 'Piccola Tre Valli Varesine', 'Casale Litta', 'VA', 'Lombardia', $jun, true, null, null],
            ['2027-08-28', null, 'Trofeo Comune di Vertova', 'Vertova', 'BG', 'Lombardia', $jun, true, null, null],
            ['2027-08-29', null, 'Trofeo Emilio Paganessi', 'Vertova', 'BG', 'Lombardia', $jun, true, null, null],
            ['2027-10-02', null, 'Il Lombardia Under 23', 'Lombardia', '', 'Lombardia', $u23, true, null, null],
            ['2027-10-03', null, 'Coppa Agostoni - Giro delle Brianze', 'Lissone', 'MB', 'Lombardia', $pro, true, null, null],
            ['2027-10-04', null, 'Coppa Bernocchi - GP Banco BPM', 'Legnano', 'MI', 'Lombardia', $pro, true, null, null],
            ['2027-10-05', null, 'Tre Valli Varesine', 'Varese', 'VA', 'Lombardia', $pro, true, null, null],
            ['2027-10-05', null, 'Tre Valli Varesine Women\'s Race', 'Varese', 'VA', 'Lombardia', $don, true, null, null],
            ['2027-10-09', null, 'Il Lombardia', 'Lombardia', '', 'Lombardia', $pro, true, 'Classica Monumento, UCI WorldTour.', null],

            // Marche
            ['2027-03-14', null, 'G.P. San Giuseppe', 'Montecassiano', 'MC', 'Marche', $u23, true, null, null],
            ['2027-05-22', '2027-05-23', 'Due Giorni Marchigiana (G.P. Santa Rita / Trofeo Città di Castelfidardo)', 'Marche', '', 'Marche', $pro, true, null, null],
            ['2027-01-10', null, 'Campionato Nazionale Ciclocross (UISP)', 'Moresco', 'FM', 'Marche', $uisp, true, null, null],

            // Piemonte
            ['2027-04-18', null, 'Giro della Provincia di Biella', 'Biella', 'BI', 'Piemonte', $pro, true, null, null],
            ['2027-04-11', null, 'Monsterrato Gravel Race (UCI Gravel World Series)', 'Quattordio', 'AL', 'Piemonte', 'Gravel', false, 'Data da confermare.', null],
            ['2027-10-07', null, 'Gran Piemonte', 'Piemonte', '', 'Piemonte', $pro, true, null, null],

            // Puglia
            ['2027-09-05', null, 'Campionato Nazionale MTB Cross Country (UISP)', 'Fasano', 'BR', 'Puglia', $uisp, true, null, null],

            // Sardegna
            ['2027-02-24', '2027-02-28', 'Giro di Sardegna', 'Sardegna', '', 'Sardegna', $pro, true, null, null],

            // Toscana
            ['2027-03-06', null, 'Strade Bianche', 'Siena', 'SI', 'Toscana', $pro, true, 'Classica UCI WorldTour sulle strade bianche senesi.', null],
            ['2027-03-06', null, 'Strade Bianche Donne', 'Siena', 'SI', 'Toscana', $don, true, null, null],
            ['2027-03-07', null, 'Trofeo Oro in Euro - Women\'s Bike Race', 'Cinquale', 'MS', 'Toscana', $don, true, null, null],
            ['2027-05-23', null, 'Eroica Juniores - Coppa Andrea Meneghelli', 'Montalcino', 'SI', 'Toscana', $jun, true, null, null],
            ['2027-06-13', null, 'Campionato Nazionale su Strada (UISP)', 'Agliana', 'PT', 'Toscana', $uisp, true, null, null],
            ['2027-01-17', null, 'Campionato Nazionale MTB Invernale (UISP)', 'Rosignano Marittimo', 'LI', 'Toscana', $uisp, true, null, null],
            ['2027-08-26', '2027-08-29', 'Premondiale Giro della Toscana - Memorial Michela Fanini', 'Toscana', '', 'Toscana', $don, true, null, null],
            ['2027-09-16', null, 'GP Industria & Artigianato', 'Larciano', 'PT', 'Toscana', $pro, true, null, null],
            ['2027-10-03', null, 'Gran Premio Ezio Del Rosso', 'Montecatini Terme', 'PT', 'Toscana', $pro, true, null, null],

            // Trentino-Alto Adige
            ['2027-06-02', null, 'Trofeo Alcide De Gasperi', 'Trento', 'TN', 'Trentino-Alto Adige', $pro, true, null, null],

            // Veneto
            ['2027-03-21', null, 'Popolarissima', 'Treviso', 'TV', 'Veneto', $pro, true, null, null],
            ['2027-03-30', null, 'G.P. Palio del Recioto', 'Valpolicella', 'VR', 'Veneto', $u23, true, null, null],
            ['2027-04-03', null, 'Trofeo Piva', 'Col San Martino', 'TV', 'Veneto', $pro, true, null, null],
            ['2027-04-04', null, 'Trofeo Città di San Vendemiano - GP Industria & Commercio', 'San Vendemiano', 'TV', 'Veneto', $pro, true, null, null],
            ['2027-04-18', null, 'Giro di Primavera - Trofeo Gino Mazzer', 'San Vendemiano', 'TV', 'Veneto', $jun, true, null, null],
            ['2027-06-13', null, 'Trofeo GD Dorigo - M.O. Sogno Veneto', 'Pieve di Soligo', 'TV', 'Veneto', $jun, true, null, null],
            ['2027-07-04', null, 'Giro del Medio Brenta', 'Villa del Conte', 'PD', 'Veneto', $pro, true, null, null],
            ['2027-07-25', null, 'Bassano - Monte Grappa', 'Bassano del Grappa', 'VI', 'Veneto', $u23, true, null, null],
            ['2027-08-08', null, 'Gran Premio Sportivi di Poggiana', 'Poggiana', 'TV', 'Veneto', $u23, true, null, null],
            ['2027-10-13', null, 'Giro del Veneto', 'Marostica', 'VI', 'Veneto', $pro, true, null, null],
            ['2027-10-13', null, 'Veneto Women', 'Marostica', 'VI', 'Veneto', $don, true, null, null],
            ['2027-10-17', null, 'Veneto Classic', 'Marostica', 'VI', 'Veneto', $pro, true, null, null],
        ];
    }
}
