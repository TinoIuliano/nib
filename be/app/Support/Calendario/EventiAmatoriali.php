<?php

namespace App\Support\Calendario;

/** Eventi di ciclismo amatoriale 2027: granfondo, cicloturistiche, gravel, randonnée. */
class EventiAmatoriali extends Calendario
{
    public static function fonti(): array
    {
        return [
            'UISP Ciclismo, calendario nazionale 2027' => 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027',
            'Cyclonline, calendario granfondo su strada 2027' => 'https://www.cyclonline.com/143-granfondo-2027-event-calendars/4940-italian-road-granfondo-calendar-2027-full-list',
            'Velunite, calendario gravel 2027' => 'https://www.velunite.it/it/calendario-2027/tipo/gravel',
            'Maratona dles Dolomites, scadenze 2027' => 'https://www.maratona.it/en/deadlines2027',
            'Audax Randonneur Italia (ARI)' => 'https://www.audaxitalia.it/index.php?pg=calendario_brevetti&bic=1',
        ];
    }

    protected static function righe(): array
    {
        $gf = 'Granfondo';
        $ct = 'Cicloturistica';
        $gr = 'Gravel';
        $rd = 'Randonnée';

        return [
            // Abruzzo
            ['2027-03-14', null, 'Granfondo Tratturo Magno', 'Rosciano', 'PE', 'Abruzzo', $gf, true, null, null],
            ['2027-06-05', null, 'Nova Eroica Gran Sasso', 'Castel del Monte', 'AQ', 'Abruzzo', $gr, false, null, 'https://www.eroica.cc/eventi/'],
            ['2027-06-13', null, 'GranFondo Blockhaus Marathon', 'Lettomanoppello', 'PE', 'Abruzzo', $gf, false, null, null],

            // Campania
            ['2027-05-21', null, 'Vesuvio Gravel', 'Pozzuoli', 'NA', 'Campania', $gr, true, 'Evento gravel in partenza da Pozzuoli, a due passi da Napoli.', 'https://www.vesuviogravel.it/'],

            // Emilia-Romagna
            ['2027-02-21', null, 'GranFondo del Po', 'Ferrara', 'FE', 'Emilia-Romagna', $gf, false, null, null],
            ['2027-03-21', null, 'Granfondo Città di Riccione', 'Riccione', 'RN', 'Emilia-Romagna', $gf, true, null, null],
            ['2027-03-28', null, 'Granfondo Inzani Isomec', 'Parma', 'PR', 'Emilia-Romagna', $gf, true, null, null],
            ['2027-04-04', null, 'Gran Fondo Via del Sale', 'Cervia', 'RA', 'Emilia-Romagna', $gf, true, null, null],
            ['2027-04-04', null, 'Criterium GF Cicloturistica UISP', 'Portomaggiore', 'FE', 'Emilia-Romagna', $ct, true, 'Prima prova del Criterium Gran Fondo Cicloturistiche UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-04-11', null, 'Gran Fondo Le Cime di Romagna', 'Faenza', 'RA', 'Emilia-Romagna', $gf, true, null, null],
            ['2027-04-11', null, 'GF Avis Faenza (UISP)', 'Faenza', 'RA', 'Emilia-Romagna', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-04-18', null, 'Gran Fondo Valle del Senio', 'Castel Bolognese', 'RA', 'Emilia-Romagna', $gf, true, null, null],
            ['2027-05-09', null, 'Giro Cicloturistico della Romagna', 'Lugo', 'RA', 'Emilia-Romagna', $ct, true, null, null],
            ['2027-05-09', null, 'GF Baracca (UISP)', 'Lugo', 'RA', 'Emilia-Romagna', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-05-16', null, 'GranFondo degli Squali', 'Cattolica', 'RN', 'Emilia-Romagna', $gf, false, null, null],
            ['2027-05-23', null, 'Gran Fondo Nove Colli', 'Cesenatico', 'FC', 'Emilia-Romagna', $gf, true, 'Iscrizioni aperte dal 5 dicembre 2026; quote a scaglioni indicativamente da 110 a 130 euro. Posti molto richiesti: iscriviti presto.', null],
            ['2027-05-30', null, 'GF Tozzona Città di Imola (UISP)', 'Imola', 'BO', 'Emilia-Romagna', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-07-04', null, 'GF Casartelli (UISP)', 'Forlì', 'FC', 'Emilia-Romagna', $ct, true, 'Campionato nazionale UISP di cicloturismo per società, con Memorial Casartelli; valida per il Criterium.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-08-29', null, 'GranFondo Matildica', 'Reggio Emilia', 'RE', 'Emilia-Romagna', $gf, false, null, null],
            ['2027-10-10', null, 'Strade Bianche del Sale', 'Cervia', 'RA', 'Emilia-Romagna', $gr, true, null, null],

            // Lazio
            ['2027-03-07', null, 'GranFondo Città di Cerveteri', 'Cerveteri', 'RM', 'Lazio', $gf, false, null, null],
            ['2027-03-28', null, 'Granfondo Città di Fara in Sabina', 'Passo Corese', 'RI', 'Lazio', $gf, true, null, null],
            ['2027-05-02', null, 'Gran Fondo Città di Subiaco - Monti Simbruini', 'Subiaco', 'RM', 'Lazio', $gf, true, null, null],
            ['2027-05-09', null, 'Gran Fondo Rerum Novarum', 'Carpineto Romano', 'RM', 'Lazio', $gf, true, null, null],
            ['2027-06-06', null, 'Terminillo Marathon', 'Rieti', 'RI', 'Lazio', $gf, false, null, null],
            ['2027-06-13', null, '16ª Randonnée del Parco', 'Posta Fibreno', 'FR', 'Lazio', $rd, true, '200 km con circa 3.000 m di dislivello, tempo massimo 13 h 30, partenza tra le 7:00 e le 8:00. Iscrizioni dal 13/04 al 12/06/2027: 25 euro online (22,50 euro soci ARI). Solo ciclisti tesserati; è richiesto il certificato medico (DataHealth).', 'https://www.audaxitalia.it/index.php?pg=calendario_brm_acp&org=300&obid=4203'],

            // Liguria
            ['2027-02-21', null, 'GranFondo Laigueglia', 'Laigueglia', 'SV', 'Liguria', $gf, false, null, null],
            ['2027-03-07', null, 'Gran Fondo Diano Marina', 'Diano Marina', 'IM', 'Liguria', $gf, true, null, null],
            ['2027-03-14', null, 'GranFondo Città di Loano', 'Loano', 'SV', 'Liguria', $gf, false, null, null],
            ['2027-03-21', null, 'Granfondo Sanremo-Sanremo «La Classicissima»', 'Sanremo', 'IM', 'Liguria', $gf, true, null, null],
            ['2027-03-28', null, 'GranFondo Città di Alassio', 'Alassio', 'SV', 'Liguria', $gf, false, null, null],
            ['2027-04-04', null, 'GranFondo El Diablo', 'Ceriale', 'SV', 'Liguria', $gf, false, null, null],
            ['2027-04-18', null, 'Cinque Terre Gran Fondo', 'La Spezia', 'SP', 'Liguria', $gf, true, null, null],
            ['2027-10-10', null, 'GranFondo Pietra Ligure', 'Pietra Ligure', 'SV', 'Liguria', $gf, false, null, null],

            // Lombardia
            ['2027-04-11', null, 'Granfondo Colnago Cycling Festival', 'Desenzano del Garda', 'BS', 'Lombardia', $gf, true, null, null],
            ['2027-04-18', null, 'Gonzaga Gravel', 'Castel Goffredo', 'MN', 'Lombardia', $gr, false, null, 'https://www.endu.net/events/gonzaga-gravel'],
            ['2027-04-25', null, 'GranFondo del Penice', 'Varzi', 'PV', 'Lombardia', $gf, false, null, null],
            ['2027-05-09', null, 'BGY Airport Granfondo (ex Felice Gimondi)', 'Bergamo', 'BG', 'Lombardia', $gf, true, null, null],
            ['2027-05-29', null, 'GravelZone', 'Castelleone', 'CR', 'Lombardia', $gr, false, null, 'https://www.endu.net/events/gravelzone-weekend'],
            ['2027-06-05', null, 'La Stelvio Santini - Gravel', 'Bormio', 'SO', 'Lombardia', $gr, true, null, 'https://sportive.com/event/la-stelvio-santini-2027/'],
            ['2027-06-13', null, 'La Stelvio Santini', 'Bormio', 'SO', 'Lombardia', $gf, false, null, null],
            ['2027-07-04', null, 'GranFondo Gavia e Mortirolo', 'Ponte di Legno', 'BS', 'Lombardia', $gf, false, null, null],
            ['2027-09-19', null, 'GranFondo Marco Pantani', 'Aprica', 'SO', 'Lombardia', $gf, false, null, null],
            ['2027-10-03', null, 'GranFondo Tre Valli Varesine', 'Varese', 'VA', 'Lombardia', $gf, false, null, null],
            ['2027-10-17', null, 'GF del Tartufo (UISP)', 'Pieve di Coriano', 'MN', 'Lombardia', $ct, true, 'Chiusura del Criterium Gran Fondo Cicloturistiche UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],

            // Marche
            ['2027-03-14', null, 'GranFondo Città di Ancona', 'Ancona', 'AN', 'Marche', $gf, false, null, null],
            ['2027-04-11', null, 'GranFondo Michele Scarponi', 'Filottrano', 'AN', 'Marche', $gf, false, null, null],
            ['2027-05-09', null, 'Granfondo San Benedetto del Tronto', 'San Benedetto del Tronto', 'AP', 'Marche', $gf, true, null, null],
            ['2027-06-06', null, 'GranFondo dei Sibillini', 'Caldarola', 'MC', 'Marche', $gf, false, null, null],
            ['2027-06-20', null, 'GranFondo Straducale', 'Urbino', 'PU', 'Marche', $gf, false, null, null],
            ['2027-09-19', null, 'GranFondo 5Mila Marche', 'Porto Recanati', 'MC', 'Marche', $gf, false, null, null],

            // Piemonte
            ['2027-02-28', null, 'Pomegranate Gravel', 'Ghemme', 'NO', 'Piemonte', $gr, true, null, 'https://www.granfondoguide.com/Events/Popup/13475'],
            ['2027-04-15', null, 'PiemontGravel', 'Piemonte', '', 'Piemonte', $gr, true, null, 'https://piemontgravel.it/'],
            ['2027-05-16', null, 'Granfondo Bra Bra Specialized', 'Bra', 'CN', 'Piemonte', $gf, true, null, null],
            ['2027-05-23', null, 'Gran Fondo delle Mele Pinerolese (UISP)', 'Cavour', 'TO', 'Piemonte', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-06-13', null, 'Giro delle Valli Monregalesi', 'Mondovì', 'CN', 'Piemonte', $ct, false, null, null],
            ['2027-06-27', null, 'GranFondo Internazionale La Fausto Coppi', 'Cuneo', 'CN', 'Piemonte', $gf, false, null, null],
            ['2027-07-04', null, 'GranFondo Sestriere Colle delle Finestre', 'Sestriere', 'TO', 'Piemonte', $gf, false, null, null],
            ['2027-07-17', null, 'Gravel Race Sestriere', 'Sestriere', 'TO', 'Piemonte', $gr, true, null, 'https://www.assiettalegend.it/'],
            ['2027-09-12', null, 'Nova Eroica Ivrea', 'Ivrea', 'TO', 'Piemonte', $gr, true, null, 'https://www.eroica.cc/en/events/'],

            // Puglia, Sardegna, Sicilia
            ['2027-10-01', null, 'Sardinia Gravel Race', 'Oristano', 'OR', 'Sardegna', $gr, false, null, 'https://www.endu.net/events/sardinia-gravel-race'],
            ['2027-04-11', null, 'Gran Fondo della Ceramica', 'Santo Stefano di Camastra', 'ME', 'Sicilia', $gf, true, null, null],
            ['2027-04-25', null, 'GranFondo dei Nebrodi', 'Sant\'Agata di Militello', 'ME', 'Sicilia', $gf, false, null, null],

            // Toscana
            ['2027-02-28', null, 'Gravel delle Crete Senesi', 'Asciano', 'SI', 'Toscana', $gr, false, null, null],
            ['2027-03-07', null, 'Gran Fondo Strade Bianche', 'Siena', 'SI', 'Toscana', $gf, true, 'Si corre il giorno dopo la Strade Bianche dei professionisti.', null],
            ['2027-03-14', null, 'Granfondo della Versilia', 'Viareggio', 'LU', 'Toscana', $gf, true, null, null],
            ['2027-03-28', null, 'GranFondo della Vernaccia', 'San Gimignano', 'SI', 'Toscana', $gf, false, null, null],
            ['2027-04-04', null, 'XIV Centochilometri della Granocchia', 'Paganico', 'GR', 'Toscana', $gf, true, null, null],
            ['2027-04-11', null, 'Green Fondo Paolo Bettini', 'Pomarance', 'PI', 'Toscana', $gf, true, null, null],
            ['2027-04-11', null, 'Nova Eroica', 'Buonconvento', 'SI', 'Toscana', $gr, true, null, 'https://www.eroica.cc/eventi/'],
            ['2027-04-11', null, 'Granfondo Puccini Città di Lucca', 'Lucca', 'LU', 'Toscana', $gf, true, null, null],
            ['2027-05-08', null, 'Campionato Nazionale Gravel Escursione (UISP)', 'Rapolano Terme', 'SI', 'Toscana', $gr, true, 'Prova escursionistica non competitiva del campionato nazionale UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-05-08', null, '80 Voglia di Gravel', 'Rapolano Terme', 'SI', 'Toscana', $gr, false, null, 'https://www.endu.net/events/80-voglia-di-gravel'],
            ['2027-05-16', null, 'Giro dei Due Bacini (UISP)', 'Prato', 'PO', 'Toscana', $ct, true, 'Data UISP; altri calendari indicano il 23 maggio. Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-05-19', null, 'Tuscany Trail', 'Campiglia Marittima', 'LI', 'Toscana', $gr, true, 'Bikepacking su sterrato attraverso la Toscana.', 'https://www.tuscanytrail.it/'],
            ['2027-05-23', null, 'Chianti Down Country', 'Greve in Chianti', 'FI', 'Toscana', $gr, true, null, 'https://chiantidowncountry.com/percorsi/'],
            ['2027-06-05', null, 'GeoGravel Tuscany', 'Pomarance', 'PI', 'Toscana', $gr, false, null, 'https://www.endu.net/events/geogravel-tuscany'],
            ['2027-06-13', null, 'GF di Santa Fiora (UISP)', 'Santa Fiora', 'GR', 'Toscana', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-06-20', null, 'GF del Mugello (UISP)', 'Mugello', 'FI', 'Toscana', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-09-05', null, 'Giro delle Crete Senesi (UISP)', 'Monteroni d\'Arbia', 'SI', 'Toscana', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-09-12', null, 'GF Città di Montevarchi (UISP)', 'Montevarchi', 'AR', 'Toscana', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],
            ['2027-09-26', null, 'GranFondo del Gallo Nero', 'Radda in Chianti', 'SI', 'Toscana', $gf, false, null, null],
            ['2027-10-02', null, 'L\'Eroica', 'Gaiole in Chianti', 'SI', 'Toscana', $ct, false, 'Cicloturistica d\'epoca su strade bianche, con bici storiche.', 'https://www.eroica.cc/eventi/'],

            // Trentino-Alto Adige
            ['2027-05-02', null, 'MAXXIS Gravel Garda Trentino', 'Riva del Garda', 'TN', 'Trentino-Alto Adige', $gr, false, 'Nell\'ambito del Bike Festival Riva del Garda.', 'https://www.endu.net/events/bike-festival-riva-del-garda-maxxis-gravel-garda-trentino'],
            ['2027-05-30', null, 'GranFondo Marcialonga Cycling Craft', 'Predazzo', 'TN', 'Trentino-Alto Adige', $gf, false, null, null],
            ['2027-06-05', null, 'Sellaronda Bike Day', 'Passi dolomitici', 'BZ', 'Trentino-Alto Adige', $ct, true, 'Giro dei quattro passi con strade chiuse al traffico; non competitivo. Replica l\'11 settembre.', 'https://www.maratona.it/en/deadlines2027'],
            ['2027-06-06', null, 'Top Dolomites Gran Fondo', 'Pinzolo', 'TN', 'Trentino-Alto Adige', $gf, false, null, null],
            ['2027-06-19', null, 'Dolomites Bike Day', 'Dolomiti', 'BZ', 'Trentino-Alto Adige', $ct, true, 'Giornata senza auto sui passi dolomitici.', 'https://www.maratona.it/en/deadlines2027'],
            ['2027-07-04', null, 'Maratona dles Dolomites - Enel (40ª edizione)', 'Corvara in Badia', 'BZ', 'Trentino-Alto Adige', $gf, true, 'Iscrizione tramite sorteggio; conferma iscrizione dal 10 febbraio 2027. Rider\'s Week dal 28 giugno al 3 luglio.', 'https://www.maratona.it/en/deadlines2027'],
            ['2027-09-11', null, 'Sellaronda Bike Day (edizione autunnale)', 'Corvara in Badia', 'BZ', 'Trentino-Alto Adige', $ct, true, null, 'https://www.maratona.it/en/deadlines2027'],
            ['2027-09-23', null, 'Trentino Gravel', 'Rovereto', 'TN', 'Trentino-Alto Adige', $gr, true, null, 'https://www.trentinogravel.com/'],

            // Umbria
            ['2027-02-21', null, 'GranFondo dell\'Amore Città di Terni', 'Terni', 'TR', 'Umbria', $gf, false, null, null],
            ['2027-05-09', null, 'Todi Bailey Gravel', 'Todi', 'PG', 'Umbria', $gr, true, null, 'https://www.todibaileygravel.it/'],
            ['2027-07-11', null, 'GF Sempre sui Pedali (UISP)', 'Cascia', 'PG', 'Umbria', $ct, true, 'Valida per il Criterium UISP.', 'https://www.uisp.it/ciclismo/pagina/calendario-nazionale-stagione-agonistica-e-turistica-2027'],

            // Veneto
            ['2027-03-14', null, 'Garda Bottecchia', 'Garda', 'VR', 'Veneto', $gf, false, null, null],
            ['2027-03-20', null, 'THE HILLS gravel race', 'Susegana', 'TV', 'Veneto', $gr, true, null, 'https://www.endu.net/events/the-hills-gravel-race'],
            ['2027-04-18', null, 'Granfondo Valdagno', 'Valdagno', 'VI', 'Veneto', $gf, true, null, null],
            ['2027-05-02', null, 'GranFondo Liotto', 'Valdagno', 'VI', 'Veneto', $gf, false, null, null],
            ['2027-05-02', null, 'Nova Eroica Prosecco Hills', 'Susegana', 'TV', 'Veneto', $gr, true, null, 'https://www.eroica.cc/eventi/nova-eroica-prosecco-hills/'],
            ['2027-05-07', null, 'Veneto Gravel', 'Bassano del Grappa', 'VI', 'Veneto', $gr, true, null, 'https://venetogravel.it/'],
            ['2027-05-29', null, 'Marca Bianca - La Prosecco Unbound', 'Pieve di Soligo', 'TV', 'Veneto', $gr, false, null, 'https://proseccounbound.marcabianca.bike/'],
            ['2027-06-20', null, 'Sportful Dolomiti Race', 'Feltre', 'BL', 'Veneto', $gf, false, null, null],
            ['2027-06-27', null, 'Alé La Merckx', 'Verona', 'VR', 'Veneto', $gf, false, null, null],
            ['2027-09-26', null, 'GranFondo Prosecco Cycling', 'Valdobbiadene', 'TV', 'Veneto', $gf, false, null, null],
            ['2027-10-10', null, 'GranFondo Dorelan Reactive Cycling', 'Peschiera del Garda', 'VR', 'Veneto', $gf, false, null, null],
        ];
    }
}
