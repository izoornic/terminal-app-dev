
# Version History

V 0.4.3.0 (22.7.2023.)
        - 'Osnovna licenca' ukinuta kao i sva funkcijonalnost vezana za nju. Dodavanje, brisanje licence terminalu.  
        - Brisanje licence na stranici 'Distributer terminal' brise licencu i u apiju

V 0.4.3.1 (28.7.2023.)
    - Zamenjena ikona 'Add to Blacklist' na stranici Terminali (Menager Licenci)
    - Napravljena funkcionalnost za brisanje korisnika (admin). Obrisanom korisniku se dodeljuje "Pozicija" - Obrisan i ostaje vidljiv na lisi korisnika bez mogućnosti editovanja. Vraćanje korisnika samo editom polja "pozicija_tipId" u bazi.

V 0.4.3.2 (11.8.2023.)
    - Dodat podatak o modelu i proizvodjaču na modalu HISTORY na stranicama: "licenca-terminali", "terminal", "tiketview"

V 0.4.3.3 (12.10.2023.)
    - Ispravljen bug kod dodavanja tiketa. Lista "Opis kvara" vis ne zavisi od tipa terminala.  

V 0.5.0 (23.12.2013.)
    - Nova tabela u bazi: distributer_user_indices
    - Dodat novi tip usera "Distributer" i napravljena funkcionalonost za Admina da može da dodaje takve korisnike. Novog korisnika vezuje za lokaciju tipa "Distributer" koja je povezana sa tabelom "licenca_distributer_tips".

V 0.5.1 (17.2.2024.)
    - Nova polja u tabelama "terminal_lokacijas", "terminal_lokacija_histories":  'distributerId'
        Stranice na kojima serviser vidi distributera:
            - Teminal -> "Terminal history" modal
            - Teminal -> "Novi tiket" modal
            - Tiket -> "Novi tiket" modal
            - Tiketview stranica

    - Nova tabela "distributer_lokacija_indices" veza izmedju tabela "licenca_distributer_tips" i "lokacijas"
    - Nova stranica "Distributer-lokacija" preko koje Menagerlicenci vezije distridutere za lokacije

    - Nova polja u tabeli "Lokacijas": 'mb', 'distributerId'
    - Nova polja u tabeli "licenca_distributer_tips": 'distributer_tr', 'distributer_banka', 'distributer_tel'

    - Nove stranice za ulogu "Distributer": Dashboard, Terminali, Lokacije, Licence
    - Promenjen naziv polja u tabeli "licenca_distributer_cenas": 'licenca_cena' u 'licenca_zeta_cena'
    - Dodato novo polje u tabelu "licenca_distributer_cenas": 'licenca_dist_cena'

    - Nova polja u tabeli "licenca_naplatas": 'datum_zaduzenja', 'dist_zaduzeno', 'dist_datum_zaduzenja', 'dist_razduzeno', 'dist_datum_razduzenja'
    
    - Kreiranje novog Usera dodata password rules (min(8)->letters()->numbers()->symbols())

    - Nova tabela "kurs_evras"

V 0.5.0.2  (17.2.2024.)
    - Ispravljen bug na stranici user.php prilikom poziva modala updateShowModal($id)

V 0.5.0.3  (18.2.2024.)
    - Ispravljen prikaz Terminal History na stranici Terminali za Menadžera licenci. Sada vidi naziv distributera kod koga je terminal.

V 0.5.0.5  (18.2.2024.)
    - Dodata funkcionalnost ya testUsera da moze da mu se menja Distributer

V 0.5.0.6 (19.2.2024.)
    - Update CSS i JS
    - Menager licenci ne vidi dugmice za dodavanja, brisanje i parametre licence
    - Menager licenci vidi sve terminale prebacene distributeru.

V 0.5.0.7 (25.2.2024.)
    - Hardkodovanom useru "Zeta test user" - tipa distributer dodat modal za promenu distributera na dashboard stranici
    - Menadger Licenci kada dodaje licencu distributeru unosi i preporucenu cenu za distributera
    - Menadžer Licenci na stranici zaduzenje-distributeri ne vidi dugme "ZADUŽI" ako je već zadužio distributera za taj mesec

V 0.5.0.8 (25.2.2024.)
    - Ispravka par slovnih greski i prikay ikonice "Nenaplativa licenca" na nalogu Distributera

V 0.5.0.9 (26.2.2024.)
    - Ispravljen BUG za dodavanje postojece lokacije distributeru.

V 0.5.1.0 (26.2.2024.)
    - spravljen bug sa paginatorom na stranici dist-terminali
    - preimenovan blade i controler distributer.dist-terminal (bio distributer.distributer-terminal)

V 0.5.1.1 (27.2.2024.)
    - Doato polje email u tabelu lokacije. Vidljivo u modalu edit i info. Vidljivo i na stranici "Tiketview"
    - Dodata pretraga tiketa po opisu kvara
    - Dodat zarez kao delimiter za decimalne brojeve prilikom unosa cene licence za ulogu "Distributer"

V 0.5.1.2 (6.3.2024.)
    - Dodata provera email adrese kada se menja ili dodaje da setuje NULL ako je los format

V 0.5.1.3 (6.4.2024.)
    - Ispravljen bug sa editom lokacije koja ima dodatu email adresu. Stranice "Lokacije" i "Dist-Lokacije"

V 0.5.1.4 (23.4.2024.)
    - Dodata funkcionalnost da Admin i Menager licenci ne mogu da premestaju terminale koji imaju dodatu licencu.
    - Dodata dva nova plja u tabelu "licenca_naplatas": 'aktivna', 'nenaplativ'
    - Izbacena tabela 'licenca_distributer_terminals' iz baze

        UPDATE licenca_naplatas ls, ( SELECT id, nenaplativ FROM licenca_distributer_terminals ) ldt
        SET ls.nenaplativ = 1
        WHERE ls.licenca_dist_terminalId = ldt.id
        AND ldt.nenaplativ = 1;

    - Dodata nova polja u tabelu "licenca_parametar_terminals" : 'terminal_lokacijaId', 'distributerId', 'licenca_distributer_cenaId'
    - Refaktor prememestanja terminala u jednu funkciju u modelu TerminalLokacija
    - Dodat update broja terminala za distributera prilikom premestanja terminala

V 0.5.1.5 (2.6.2024.)
    - Dodat novi modal "Pregled licenci" na stranici 'Terminali' za uloge 'admin' i 'menadzer licenci'

V 0.5.2.1 (2.6.2024.)
    - Ispravljen bug u blade fajlovima 'Terminali' za uloge 'admin' i 'menadzer licenci'

V 1.0.0.0 (16.11.2024.)
    - Prvi komit u branch Servisna licenca na novom repostriju Terminal-App-Dev sa Asus Kompa- u novom okruzenju

V 1.0.0.2 (18.11.2024.)
    -Dodata funkcija BLACKLIST distributerima - branch Black-lista-distributer

V 1.0.0.1 (18.11.2024.)
    - Komit na branch "Servisna licenca"  
        - dodata tabela "licenca_servisnas" gde se loguju servisne licence
        - Dodato polje u tabelu "licence_za_terminals" - "licenca_poreklo"

V 1.0.0.3 (19.11.2024.)
V 1.0.0.4 (19.11.2024.)
V 1.0.0.5 (19.11.2024.)
    - Vendor folder included in git...
    - composer updated na php 8.1 (neuspesno)
    - novi composer updete sa dependecima na 8.1 (uspesno)

V 1.0.0.7 (26.12.2024.)
    - Dodata nova tabela u bazu "licenca_servisnas" loguje servisne licence
    - Dodato polje u tabelu "licence_za_terminals" >> "licenca_poreklo"->default(1) zastavica za poreklo licence
    - Zavresena Servisna licenca.  
    - Refaktorovane funkcije na stranici DistLicence a manipulacija parametima apstrahovana u model LicencaParametarTerminal
    - Deploj na barnch Servisna-licenca-sa-novim-composerom.  
    - Odradio greskom composer update pa ima 1K fajlova za depliy

V 1.0.0.8 (26.12.2024.)
    - Promenjen cpanel.yml da bi deploj isao na dev adresu

V 1.0.0.9 (17.1.2025.)
    - Ispravljen bug na sevisnoj licenci, "Datum_prekoracenja" je bio pogresan u nizu za signature
    - Dodat "temp" parametar za sve servisne licence. Hardcoded u LicencaControler.php

V 1.0.1.2 (20.1.2025.)
    -Ispravljen bug sa parametrima kod produzenja licence za nalog distributera

V 1.0.1.3 (24.1.2025.)
    - Dodat Cron job koji brise servisne licence 3 dana posle isteka

V 1.0.1.4 (28.1.2025.)
    - Vracen serach na modal 'premesti terminal' za ulogu "distributer"

V 1.0.1.5 (30.1.2025.)
    - Menadzer licenci u pregledu terminala vidi "Servisne licence"

V 1.0.1.6 (4.2.2025.)
    - Dodat Error modal na stranici Dist-licenca za slucaj da se pokusa dodavanje licence na terminal za distributera koji nema dodeljene licence.

V 1.0.1.7 (10.2.2025.)
    - Dodata funkcija da se brise "Servisna licenca" kada se premesta terminal na stranici "Terminali"

V 1.0.1.8 (10.2.2025.)
    - Dodata funkcija da se brise "Servisna licenca" kada se premesta terminal na stranici "Lokacije"
    - Izdvojena logika brisanja servisnih licenci i parametara u clasu Ivan/SelectedTerminalInfo

V 1.0.1.9 (23.2.2025.)
    - Menadzeru licenci dodata opcija dodavanja novog terminala na stranci "Terminali". Terminale dodaje na fixnu lokaciju "Centralni servis"  
  
V 1.0.2.0 (27.2.2025.) @stanje-terminala branch
    - LARAVEL UPDATE 10.48.28 0 prelazak na noviu verziju 3k fajlova update - branch "Stanje-terminala-po-modelu"

V 1.0.2.5 (17.3.2025.) @stanje-terminala branch
    - Dodata funkcija za brisanje distributera
    - Dodata stranica "Terminali stanje" za Admina  

V 1.0.2.6 (26.3.2025.) @stanje-terminala branch
    - Dodata stranica "Licence grafika" za Menadzera licenci
    - Update dodavanje i produzetak licenci dodat update u polju "licenca_poreklo" za sva tri tipa licence
    - Izmenjen LicencaControler za API sada prikayur dva nova noda "tip" i "datum_trajne"

V 1.0.2.7 (29.3.2025.) @stanje-terminala branch
    - Grafici odvojeni u posebne fajlove
    - Dodat grafik za "Distributera" na pocetnoj stranici

v 1.0.3.0 (29.3.2025.) @Dodatna-oprema
    - Composer update PHP 8.2

V 1.0.3.1 (2.4.2025.)
    - ispravljen prikaz "privremene" licence na stranicama "terminali" i "Distributer-terminali"

V 1.0.3.2 (10.4.2025.) @stanje-terminala branch
    - Pomeren kraj isteka servisne licence sa wikenda na ponedeljak
    - Servisna licenca moze da se doda preko istekle trajne licence  
    - Dodata funkcionalnos za produzetak privremene licence  
  
V 1.0.3.2 (16.4.2025.) @stanje-terminala branch
    - Dodata opcija Export Excel za izvoz licenci koje su istekle ili uskoro isticu ya uloge Menadzer licenci i Distributer

V 1.0.3.4 (15.5.2025.) @main
    - Dodata opcija "Obrisi sve licence" ya Menadzera licenci

V 1.0.3.8 (21.5.2025.) @Statistika-licenci-prodaja
    - Statistika licenci za menagment dodate stranice:
        managment-distributeri (lista distributera)
            -- komponenta "komponente.sort-button" - sortiranje sa eventom
        managment-distributer-licence (grafik licenci prema datumu pocetka sa prikazom pojedinacnih na klik)
            -- komponenta "managment.pocetak-licence-grafik"  - grafik  
            -- komponenta "managment.prikaz-izabranih-licenci"  - Tabela licenci posle klika na grafik  

 V 1.0.3.9 (24.5.2025.) @Statistika-licenci-prodaja  
    - Dodati check boxovi (toogle) za prikay kategorija na grafiku

V 1.0.3.7 (21.5.2025.) @main
    - Ispravljen bug na stranici "ZaduzenjeDistributerMesec" gde je zaduzenje bilo 0

V 1.0.3.7.2 (20.6.2025.) @main
    - Dodtata tabela `licenca_sign_logs` logovanje potpisa u clasi "CryptoSign"

V 1.0.3.9 () @Statistika-licenci-prodaja  
    - Izmena u bazi "licenca_naplatas" dodata polja: 'nova_licenca', 'terminal_sn', 'licenca_naziv'
    - Refaktor koda na svoim stranicama za statistiku licenci za menagment

V 1.0.3.11 (23.6.2025.) @main merged @Statistika-licenci-prodaja

V 1.0.4 (1.7.2025.) @mapa-terminala-distibutera
    - Izmenjene stranice "Lokacije" (za Admina i Menadgera licenci) i stranica "distributer-tremina" dodata funkcija ya dodavanje koordinata
    - Za Admina dodata stranica "managment-distributer-mapa" na kojoj se na goole mapi prikazuju terminali

V 1.0.4.1 (20.7.2025.) @mapa-terminala-distibutera
    - Dodata mapa svih distributera sa pinovima koji pokayuju brog novih licenci prema kriterijumu iz filtera

V 1.0.4.3.1 (21.7.2025.) @mapa-terminala-distibutera
    - Promenjen izgled pinova (nijanse crvene boje) sa brojevima od 1 do 15+ sivi pinovi ya 0 i zuti za nove distributere sa 0 licenci

V 1.0.4.4  (21.7.2025.) @ Termina-kutija-komentar-lokacija-duplikat  
    - Promenjen Cron job za brisanje servisnih licenci... sada brise dan posle isteka prekoracenja...
    - Dodati komentari na terminal za Menagra licenci

V 1.0.4.5  (21.7.2025.) @ Termina-kutija-komentar-lokacija-duplikat  
    - komentari na terminalu zavrseni za sve uloge.  
        Menager licenci (add i edit) stranice: Terminali i distributer-terminali
        Admin, serviser, kol centar ( view ) stranice: Terminali i ticket-view

V 1.0.4.6  (25.7.2025.) @ Termina-kutija-komentar-lokacija-duplikat
    - Dodata funkcija Adminu da može da uključi ili isključi komentare na terminalu za Distributera

V 1.0.4.6.1  (25.7.2025.) @ Termina-kutija-komentar-lokacija-duplikat  
    - Mapa svih distributera na pinu dodat link "Statistika licenci"

V 1.0.4.6.2 (23.6.2025.) @main  
    - Menadzer licenci - Distributeri -> Terminali pretraga po nazivu: mesta, adresi, imenu lokacije

V 1.0.4.6.4 (11.8.2025.) @main  
    - Admin stranica "Terminali" dodata pretraga po Pib-u
    - Menadzer licenci "Terminali" dodata pretraga po Pib-u
    - Menadzer licenci "Distributeri" -> "Terminali" dodata pretraga po Pib-u
    - Distributer  "Licence" dodata pretraga po Pib-u

V 1.0.4.6.4 (11.8.2025.) @main  
    - Napravljena komponenta "Prikazzkomentara" i dodat prikay u vise redova

V 1.0.4.7 (11.8.2025.) @main  
    - Dodat modal edit terminal info za ulogu Admin na stranici "Terminali" -> History modal -> Edit

V 1.0.4.8 (30.8.2025.) @main  
    - Vise lokacija sa istim PIB-om za uloge Admin i Distributer.  
        Kada se radi Edit lokacije koja je duplirana naziv je fixan plus sufix, opciono
        Kada se edituje lokacija koja je duplirana naziv i pib se menjaju na svim duplikatima
        Duplikati su obelezeni crvenom * u prikazu
        U bazi je skinut index unique na polju email u tabeli lokacijas

V 1.0.5.1 (9.9.2025.) @main  
    - Terminal info komponenta implementirana na modalim gde se prikayuju podaci o terminalu
    - Konacno extrahovana read funkcija za stranicu 'licenca-terminal'  

V 1.0.5.2 (15.9.2025.) @bankomati  
    - 'pozicija_tips' - dodate 3 nove pozicije i polje u tabeli 'dashboard_path'

V 1.0.6.0 (22.9.2025.) @bankomati  
    - Novi deo aplikacije sa servisom Bankomata  4 od 5 stranica: Pocetna, Bankomati, Lokacije, Modeli bankomata

V 1.0.6.0 (28.9.2025.) @bankomati
    - Promenjeno sa Bankomata na Proizvodi i pripremljeno za unso Proizvoda i Lokacija

V 1.0.6.3 () @bankomati
    - Vise kontakt osoba na jednoj lokaciji
    - Sve vrste lokacija imaju kontakt osobe

V 1.0.6.4 (16.10.2025) @bankomati
    - Komponente pomerene u novi folder Bankomati/komponente

V 1.0.7.2 (28.10.2025) @bankomati
    - 80% servisa bankomata gotovo ( verzija da bi Role unosio proizvode )

V 1.0.7.4 (29.10.2025.) @bankomati
    - Konacno ispravljen bug sa dve iste komponente u jednom modalu - stranica PROIZVODI modal NOVI PROIZVOD

V 1.0.7.5 (31.10.2025.) @bankomati
    - Zavrsen servis bankomata za ulogu Admin

V 1.0.7.6 (9.11.2025.) @bankomati
    - Zavrsen servis bankomata za uloge Sef servisa i Serviser

V 1.0.7.7 (9.11.2025.) @bankomati
    - Izmenjeno pohresno ime polja u tabelama bankomat_tiket i bankomat_tiket_histroy

V 1.0.8.0 (10.11.2025.) @bankomati
    - Prva verzija bankomat servisa sa mailerom i fixevim koje je trazio Role

V 1.0.8.1 (12.11.2025.) @bankomati
    - Dodate kontakt osobe na komponentu BankomaiInfo

V 1.0.8.2 (20.11.2025.) @main
    - Merged Bankomati i Main i prvi deply na produkciju.
    - Dodata ikonica blacklista na stranicu dist-licence za ulogu "Distributer"

V 1.0.8.2 (22.11.2025.) @main
    - Promenjne FROM na mejlovima koji se salje servis bankomata.

V 1.0.8.4 (22.11.2025.) @Rezervni-delovi
    - Prvi komit 'Rezervni delovi' sa napravljenim modelima, migracijama, observerima...

V 1.0.9.0 (29.12.2025.) @Rezervni-delovi
    - Pva funkcionalna verzija samo za Admina

V 1.0.9.2 (8.1.2026.) @Rezervni-delovi
    - Update stranice "Terminali" - prikaz naziva distributera u tabeli

V 1.1.0 (12.1.2026.) @Rezervni-delovi
    - Dodata funkcionalnost "Vendor" u bazi i na stranici "Terminali"

V 1.1.1 (22.1.2026.) @Rezervni-delovi
    - Dodata funkcionalnost ugradnja rezervnih delova na stranici "Tiketwiev"
    - Nova tabela "tiket_part_types" loguje ugradjene rezervne delove

V 1.1.2 (4.2.2026.) @main
    - @Rezervni-delovi pull to main

V 1.1.3 (17.2.2026.) @Bnkomati_to_do
    - Roletova to do lista 80% gotova
    - Dodata uloga "Programer" i napravljena console akcija za sinch novih uloga php artisan pozicija:sync-roles
    - Dodato polje u tabeli "bankomat_tikets" - "naplata" i dugme za ukljucenje i iskljucenje naplate
    - Filteri na stranici "Tiketi" sa X dugmicima za gasenje a pretraga se cuva u sesiji
    - Dodata promena statusa kao komponenta i sada moguca i iz tiketa.
    - Didata promena vremena vremna za otvaranje i zatvaranje tiketa.
    - U History tikata dodtat opis kvara
    - Dodat TID u pregledu tiketa i tekstu maila za servis bankomata.

V 1.1.7 (27.2.2026.) @Bnkomati_to_do
    - Premestanje Proizvoda (Bakomata) zavisi od vlasnika prozvoda
    - Promenjena logika dodavanja lokacija i podlokacija. Sada dva dugmeta “Nova lokacija” i “Nova Podlokacija”
    - Podlokacija moguca samo za tip - Produkciona lokacija

V 1.1.8 (4.3.2026.) @Bnkomati_to_do
    - Uloga "Programer" - vidi sve proizvode i lokacije a tiket dodeljuje samo sebi.

V 1.1.9 (14.3.2026.) @Bnkomati_to_do
    - moguca promena email adrese lokacije.
    - Distributer koji vidi kometare moze da produzava licence preko check polja. Samo ESIR licence koje su u statusu aktivne.
    - Dodat obavezan komentar kod dodavnja i skidanja sa blackliste
    - Ispravljen bug sa adminom bankomata i filterom za region tiketa

V 1.1.10 (29.3.2026.) @Bnkomati_to_do
    - Dodaata nova komponenta "Istrorija lokacije" samo za lokacije tipa "Korisnik terminala" na stranici "Lokacije" za uloge Admin, Šef servisa, Serviser i Call center
    - Dodate "Kampanje" za ulogu Distributer. Kao i funkcionalnost da je kampanja obavezna prilikom premetanja terminala na lokaciju tipa "Korisnik terminala". Premeštanje terminala na lokaciju drugog tipa ili iz druge uloge setuje kampanju na null.
    - Rediyajnirana stranica Terminali za Menadzera licence i Admina

V 1.1.14 ( 5.4.2026.) @Bnkomati_ff
    - Ispravljen bug kod promene dodeljenog usera za ulogu Admin, sada vidi i programera
    - Dodati komentari u Histroy proizvoda kada je akcija "Zatvoren tiket"
    - Sklonjeno dugme "Zatvori"sa dna modala "Novi tiket" a dodat X u gornji desni ugao
    - Dodata dashboard stranica za Bankomate
    - Zamanjene ikonice za vrste lokacija za bankomate

V 1.1.15 ( 22.4.2026.) @Bnkomati_ff
    - Doadta akcija "Promeni vendora" za multiselected na stranici terminali za admina
    - Bankomati - dodta promena vlasnika sn-a i terminal_id u History proizvoda

V 1.1.16 ( 27.4.2026.) @Bnkomati_ff
    - Ispravljeno vreme tiketa. Forma prikazuje lokalno vreme a u bazu se upisuje UTC

V 2.0.0 ( 23.6.2026.) @upgrade/laravel11
    - Upgrade to Laravel 11

V 2.0.0.2 ( 29.6.2026.) @upgrade/laravel11
    - Upgrade to Laravel 11 ispravka bugova

V 2.0.0.3 ( 1.7.2026.) @upgrade/laravel11
    - Ispravljen bug Check All
    - Ispravljen Bug Produzi licencu - Check polja, datum kraja licence bio auto setovan na mesec dana.

V 2.0.0.4 ( 2.7.2026.) @upgrade/laravel11
    - Dodata 2FA recovery stranica za admina

V 2.0.0.5 ( 15.8.2026.) @main
    - Boost i clude.md update
    - Update php 8.4

V 2.1.0 ( 15.8.2026.) @upgrade/php84
    - Upgrade to Laravel 12 (12.66.0)
    - Reseni security advisory-ji koji nisu imali patch u Laravel 11 (Signed URL path confusion, CRLF u email rule)

V 2.2.0 ( 15.8.2026.) @upgrade/php84
    - Upgrade to Laravel 13 (13.25.0), Symfony 8.1
    - PHPUnit 12, laravel/tinker 3, laravel/boost 2
    - Uklonjen propaganistas/laravel-phone (nije bio koriscen ni na jednom mestu)
    - laravel-maps 0.19 -> 0.21 zbog L13 podrske - PAZNJA: prelazi na Google AdvancedMarkerElement, proveriti mape

V 2.2.1 ( 15.8.2026.) @upgrade/php84
    - Ispravljen bug kod isteka roka bankomat tiketa (is_time_expired). MySQL je TIME kolonu time_frame
      pretvarao u cifre HHMMSS umesto u sekunde, pa su se tiketi crvenili prekasno (Hitno 5h33min
      umesto 2h, Visok 2 dana 18h umesto 1 dan, Srednji 5 dana 13h umesto 2 dana). Sada ide kroz TIME_TO_SEC()
    - Dodat test tests/Feature/BankomatTiketExpiryTest.php

V 2.2.2 ( 16.8.2026.) @upgrade/php84
    - FAZA 6 upgrade-a: post-upgrade ciscenje
    - Ispravljena dinamicka svojstva (deprecirana u PHP 8.2, fatalna u PHP 9):
        - DistPredracunControler::vrstaDokumenta() - anonimna klasa dobijala 4 dinamicka svojstva,
          sada deklarisana. PDF izlaz bajt-identican.
        - DistributerLokacija::$modelId - nedeklarisano svojstvo koje Livewire ne serijalizuje,
          pa vrednost nije prezivljavala zahtev. Dodato public $modelId;
    - Dodat test tests/Unit/DinamickaSvojstvaTest.php
    - BrowserSessionsTest dobio asercije (PHPUnit ga je prijavljivao kao risky)
    - composer.json minimum-stability: dev -> stable (rupa kroz koju je framework bio na 11.x-dev)
    - Verifikovano automatski na stvarnim podacima: dompdf v3 (oba PDF kontrolera) i Excel export
    - .cpanel.yml sada sam bira DEPLOYPATH po grani (main -> servis-epos-app, sve ostalo ->
      develop-servis-epos-app), pa se vise ne prebacuje rucno pri merge-u. Fallback ide na develop,
      tako da promasaj nikad ne gadja produkciju. Uklonjen .cpanel.yml iz .gitignore - bio je bez
      efekta (fajl je tracked) i opasno navodio na zakljucak da sme da ostane van gita.
    - PAZNJA (nije ispravljeno): dugme "Ukloni lokaciju" u distributer-lokacija.blade.php zove
      wire:click="delete", a komponenta DistributerLokacija nema delete() metodu -> puca na sretnom putu.
      Nije regresija upgrade-a, ceka odluku o implementaciji.

V 2.2.3 ( 16.8.2026.) @upgrade/php84
    - Ispravljen bug u API-ju /api/licenca/{sn}: parametri licence se nisu vracali za vecinu licenci.
      Provera "da li licenca uopste ima parametre" gledala je licenca_parametars.id umesto
      licenca_parametars.licenca_tipId, pa je poredila dva nepovezana ID prostora. Radilo je samo
      slucajno - za licencu "esir" (licenca_tips.id = 1) jer u licenca_parametars postoji red sa id = 1.
      Za "Test licenca" (licenca_tips.id = 12) nije radilo jer nema parametra sa id = 12.
      Primer: terminal A26-12RB-1K13445 sada vraca ["Param 1","Param 2"] umesto praznog niza.
    - Dodat test tests/Feature/Api/LicencaParametriTest.php
    - Preimenovana metoda getGatumKrajLicence -> getDatumKrajLicence (kozmeticki, typo)

V 2.2.4 ( 16.8.2026.) @upgrade/php84
    - Uklonjeno nefunkcionalno brisanje lokacije distributera sa stranice "Distributer-lokacija".
      Dugme "Ukloni lokaciju" je zvalo wire:click="delete", a komponenta DistributerLokacija nikada
      nije imala delete() metodu, pa je pucalo MethodNotFoundException - i to bas kada je brisanje
      bilo dozvoljeno (dugme se prikazivalo samo ako nema gresaka). Obrisano: dugme u redu tabele,
      modal za brisanje, deleteShowModal(), svojstva modalDeleteLocVisible/modelId/l_naziv/delete_error
      i importi User/TerminalLokacija koji su ostali neiskorisceni.
    - Usput ispravljen nevazeci HTML: dugme je otvarano kao <x-jet-danger-button>, zatvarano kao </x-jet-button>
    - Iz tests/Unit/DinamickaSvojstvaTest.php uklonjen test za DistributerLokacija::$modelId
      jer to svojstvo vise ne postoji. Dio koji pokriva DistPredracunControler ostaje.

V 2.2.5 ( 16.8.2026.) @upgrade/php84
    - .cpanel.yml: "cp -a *" zamenjen sa "rsync -a --delete". Stari deploy je samo prepisivao fajlove
      i nikada nije brisao one uklonjene iz repozitorijuma, pa se na serverima gomilao otpad -
      npr. paketi propaganistas/laravel-phone i giggsey/libphonenumber-for-php-lite, uklonjeni u
      FAZI 5, i dalje su tamo. Uz to je rsync znatno brzi jer salje samo izmenjene fajlove
      (deploy je 15623 fajla, od toga 14813 vendor).
    - Iskljuceni iz sinhronizacije (postoje na serveru, nema ih u gitu - brisanje bi bio gubitak podataka):
        --exclude='/.*'              svi dotfajlovi u korenu: .env, .htaccess, .user.ini, .git
                                     (cp -a * ih ionako nikada nije kopirao)
        --exclude=/storage/          logovi, sesije, storage/app/public/blacklist.txt
        --exclude=/public/bl/        blacklist.txt koji generise TerminalBacklist.php i citaju terminali
        --exclude=/public/predracuni/, /public/storage, /public/hot, /node_modules/
    - Zadnji task (brisanje storage/framework/views/*.php) ostaje nuzan bas zato sto je storage/
      iskljucen iz rsync-a, pa stare kompajlirane blade sablone rsync ne moze da pocisti.
    - PRE UPOTREBE NA MAIN-U: pustiti isti rsync sa --dry-run -v preko SSH-a i procitati listu
      brisanja. Prvi deploy brise godine nakupljenog otpada odjednom. Proveriti i "which rsync"
      (putanja moze biti drukcija od /usr/bin/rsync).

V 2.2.6 ( 2.9.2026.) @main
    - Ispravljen bug: distributer je u pretrazi po adresi (i po mestu) video terminale koji mu ne pripadaju.
      U TerminaliReadActions::DistributerTerminaliRead() OR uslovi za mesto/adresu/naziv nisu bili grupisani,
      pa se zbog prioriteta AND nad OR uslov "distributerId = X" vezivao samo za poslednji clan (l_naziv).
      Posledica: svaki terminal cija adresa ili mesto sadrze trazeni tekst prolazio je kroz filter, bez obzira
      na distributera, uz ponistene ostale filtere (SN, broj kutije, PIB, tip licence). Pretraga po nazivu
      lokacije je izgledala ispravno jer je taj clan bio poslednji, pa jedini ANDovan sa distributerom.
      Pogadjalo je stranice DistLicence, DistributerTerminal i LicencaTerminal.
    - Isti propust ispravljen i u Managment/PrikazIzabranihLicenci.php (mesto OR naziv lokacije), gde je
      curilo preko filtera distId, aktivna i esir.
    - Novi test tests/Feature/Terminali/DistributerTerminaliReadTest.php pokriva pretragu po adresi, mestu,
      nazivu i kombinaciju adresa + PIB.

V 2.2.7 ( 21.9.2026.) @Tiketi-ponovo-otvori-vrsta-kvara
    - Nova funkcija: ponovno otvaranje zatvorenog tiketa (stranica tiketview, dugme "ponovo otvori tiket").
      Dozvoljeno samo pozicijama Admin i Call centar (provera i na serveru, ne samo u prikazu).
      Tiket se vraca u status "Dodeljen" ako je dodeljen korisniku, inace u "Otvoren"; korisnik_zatvorio_id se brise.
      Pre izmene se u tiket_histories upisuje snapshot zatvorenog tiketa, a dodaje se komentar
      "Tiket je ponovo otvoren. Razlog: ..." od korisnika koji ga je otvorio. Salje se mail "Ponovo otvoren tiket #".
    - Tiket se ne moze ponovo otvoriti ako terminal u medjuvremenu vec ima drugi otvoren tiket.
    - Logika u app/Actions/Tiket/TiketPonovoOtvori.php, test tests/Feature/Tiket/TiketPonovoOtvoriTest.php.
    - Nova funkcija: promena vrste kvara na tiketu (stranica tiketview, dugme "Promeni vrstu kvara" pored reda "Kvar").
      Dozvoljeno samo pozicijama Admin i Call centar (provera i na serveru), i samo za tiket koji nije zatvoren.
      Pre izmene se u tiket_histories upisuje snapshot tiketa, a dodaje se komentar
      "Promenjena vrsta kvara: stara -> nova" od korisnika koji je promenio. Dodela tiketa se ne menja.
      Logika u app/Actions/Tiket/TiketPromeniVrstuKvara.php, test tests/Feature/Tiket/TiketPromeniVrstuKvaraTest.php.
    - Lista tiketa: novo polje za pretragu "Dodeljen" (po imenu korisnika kome je tiket dodeljen), vraca listu na prvu stranu.
      Test tests/Feature/Tiket/TiketsPretragaTest.php.
    - Lista tiketa: public polja pretrage dobila tipove. searchRegion je ?int jer opcija "---" salje prazan string;
      sa int bi Livewire uradio unset() i lista bi pukla (PropertyNotFoundException). Pokriveno u TiketsPretragaTest.

V 2.2.8 ( 22.9.2026.) @Tiketi-ponovo-otvori-vrsta-kvara
    - Stranica tiketi: dugme "Novi tiket" premesteno u header stranice (komponenta add-new-item-button, event newTiketEvent),
      staro dugme iznad tabele zakomentarisano. Ispravljen listener u Tikets: nedostajao je use Livewire\Attributes\On.
      Dugme vide samo pozicije cija je akcija "kreira tiket" "sve" ili "region" (Admin, Call centar, Sef servisa).
    - Pravo na kreiranje tiketa proverava se i na serveru (TiketAkcijaKorisnikPozicija::daliPozicijaMozeKreiratiTiket).
      Bez prava newTiketShowModal, create/createTiket, createCallCentar i createCallCentarClosedTiket vracaju 403,
      u komponentama Tikets i Terminal.
    - Stranica terminal: kolona "Tiket" (novi tiket za terminal) vidljiva samo pozicijama koje smeju da kreiraju tiket;
      Serviser je vise ne vidi.
    - Bezbednost: svojstva s pravima korisnika zakljucana s #[Locked] i ne mogu se menjati iz browsera:
      Tikets i Terminal (tiketAkcija, userRegion, userPozicija), Tiketview (tikid, validTiket, tiketAkcija, userRegion, tiketRegion).
      Ranije je korisnik iz konzole ($wire.set) mogao da vidi sve tikete, ili da promenom tikid otvori tudji tiket.
    - Mail obavestenja (MailToUser, BankomatTiketMailingActions): neuspelo slanje (npr. SMTP nedostupan) se loguje
      i ne rusi akciju nad tiketom, niti prekida slanje ostalim primaocima. Ranije je pad SMTP-a davao gresku korisniku
      (Mail::failures() ne postoji od Laravel 9), a kod online prijave je ponistavao ceo tiket.
    - Obrisan neiskorisceni debug kontroler SendEmailController (ruta je bila zakomentarisana).
    - Header stranice tiketi: dugme "Nova vrsta kvara" (u izradi, jos nema funkciju).
    - Testovi: Tiket/TiketNoviTiketDugmeTest, Tiket/TiketZakljucanaSvojstvaTest, Tiket/MailToUserTest,
      Terminali/TerminalNoviTiketTest, BankomatTiketMailingTest; zajednicki trait tests/NedostupanSmtp.php.

V 2.2.9 ( 22.9.2026.) @Tiketi-ponovo-otvori-vrsta-kvara
    - Nova stranica "Vrste kvara" (ruta tiket-vrste-kvara): lista vrsta kvara (naziv, nadleznost kod online prijave,
      redosled, broj tiketa) s pretragom, dodavanje i izmena u modalu. Naziv mora biti jedinstven, nova vrsta ide na kraj
      liste (termnal_tipId = 1). Brisanje samo za vrstu koju ne koristi nijedan tiket; brisu se i koraci za servisera
      (tiket_opis_akcija_indices).
    - Stranicu vide samo Admin i Call centar. Pristup je u pozicija_prikaz_stranicas (show_in_meni = 0, nije u meniju);
      svaka akcija komponente proverava isto pravo, jer Livewire zahtevi ne prolaze kroz accessrole middleware.
    - Stranica tiketi: dugme "Nova vrsta kvara" zamenjeno linkom "Vrste kvara", vidljiv po istom pravu kao ruta.
    - Na svakoj bazi rucno pokrenuti SQL koji dodaje red u stranicas i prava za pozicije 1 i 2 (bez njega ruta vraca 403).
    - Test tests/Feature/Tiket/TiketVrsteKvaraTest.php.

V 2.2.10 ( 23.9.2026.) @Tiketi-ponovo-otvori-vrsta-kvara
    - Premestanje vise izabranih terminala (stranice Terminali, Licenca terminali, Distributer terminali):
      status u modalu se uzima sa prvog izabranog reda, a ako tog reda nema nudi se "Instaliran".
      Ranije je nedostajuci red rusio stranicu (citanje svojstva nad null), a na stranici Distributer terminali
      se tragalo po pogresnoj koloni (terminalId umesto id, a checkbox nosi id reda terminal_lokacijas),
      pa se dobijao status tudjeg terminala ili null.
    - Logika izdvojena u App\Actions\Terminali\StatusZaPremestanje; sva tri mesta zovu istu akciju.
    - Testovi: Terminali/StatusZaPremestanjeTest, Terminali/DistTerminalPremestiTest.

V 2.2.11 ( 29.10.2026.) @HALK-terminal-acq
    - Header (navigation-menu) zavisi od APP_ENV: van produkcije (APP_ENV != production) traka je zuta s crvenom
      donjom ivicom i oznakom "TEST" pored logoa; u produkciji ostaje bela kao ranije.
    - Pre deploy-a na main na produkciji postaviti APP_ENV=production (i APP_DEBUG=false) pa php artisan config:clear,
      inace i produkcija prikazuje oznaku TEST. Develop server ostaje APP_ENV=local.
    - Test tests/Feature/TestOkruzenjeHeaderTest.php.
    - Ispravka: mobilni meni (navigation-menu) nije proveravao Route::has kao desktop meni, pa je stranica u bazi
      bez rute u kodu obarala svaku stranicu ("Route [...] not defined"). Pojavilo se na develop-u posle
      sinhronizacije test baze. Test tests/Feature/NavigacijaMeniTest.php.

V 2.3.0 ( 31.10.2026.) @HALK-terminal-acq
    - Nova evidencija terminala po ACQ TID-u (HALK): tabela terminal_acq (jedan red po TID-u) i terminal_acq_histories.
      Dok je TID pod uredjajem, status i lokacija se citaju sa uredjaja (terminal_lokacijas); sopstveni status i
      lokaciju TID ima samo kad nema uredjaj (Za instalaciju, Ceka prekonfiguraciju, Deinstaliran, Prekonfigurisan,
      Opozvan). Novi statusi samo za TID (terminal_status_tips.ts_za_uredjaj = 0) se ne nude u listama statusa uredjaja.
    - lokacijas: nove kolone acq_mid, mcc, ptt, precizna_lokacija; lokacija_kontakt_osobas.tel 16 -> 32 znaka.
    - Stranica "ACQ terminali" (ruta acq-terminali, Admin, Call centar, Sef servisa i Serviser; u meniju posle
      Terminala). Svi: lista, detalj, dodela uredjaja, izvrsenje prekonfiguracije, deinstalacija. Dodaj terminal,
      rucna prekonfiguracija i opoziv traze pravo acq-terminali-upravljanje (red u stranicas bez rute i menija,
      samo Admin i Call centar). Lista TID-ova sa pretragom i filterima,
      detalj sa istorijom, Dodaj terminal, Dodeli uredjaj, Izvrsi prekonfiguraciju, Prekonfigurisi (rucno, za zahtev
      stigao mailom), Deinstaliraj (TID se zatvara i uredjaj premesta u servis/magacin), Opozovi,
      Premesti uredjaj (TID ostaje; samo na lokaciju korisnika terminala, upozorenje kad ciljna lokacija ima drugi
      PIB ili MID; Admin, Call centar i servis).
    - Komentari TID-a na stranici ACQ terminali (tabela terminal_acq_comments, brojac br_komentara na terminal_acq):
      kolona "Komentari" sa brojem (i brojem komentara uredjaja), modal sa komentarima TID-a i, samo za citanje,
      komentarima uredjaja. Dodaju svi sa pravom na stranicu; brise autor, Admin ili Call centar (meko, is_active = 0).
    - Opcije TID-a: sifarnik na stranici "Opcije ACQ terminala" (ruta acq-opcije, samo Admin, dugme na stranici ACQ
      terminali; opcija se ne brise nego deaktivira; pocetne: CNP predautorizacija, Cashback, Rucni unos). U detalju
      TID-a check polja (svi sa pravom na stranicu, snima se odmah; veza pamti ko je i kada poslednji menjao);
      zatvoren TID samo prikaz; novi TID iz zahteva za prekonfiguraciju preuzima opcije starog. Filter "Opcija"
      u listi (pored brzih filtera, sa brojem TID-ova po opciji).
    - Brzi filteri "Integrator" i "Integrator telekom" (inventarni broj TID-a umesto broja).
    - Stranica "Uvoz zahteva banke" (ruta acq-uvoz-zahteva, Admin i Call centar, dugme na stranici ACQ terminali): Excel zahtev za
      instalaciju ili prekonfiguraciju -> pregled po redu -> upis; fajlovi se arhiviraju u storage/app/acq-zahtevi/.
    - Uredjaj pod aktivnim TID-om se vise ne premesta sa stranica Terminali, Licence, Lokacije i Distributer
      (premesta se kroz ACQ terminali); promena samo statusa uredjaja ostaje dozvoljena.
    - TID se prikazuje u komponenti Terminal info i na stranici tiketa; redovi sa TID-om su svetloplavi na
      stranicama Terminali, Licence i Distributer; pretraga po SN-u trazi i po TID-u (liste terminala, tiketi,
      modal Novi tiket); forma lokacije ima blok "Podaci banke (ACQ)" (kod Distributera samo prikaz).
    - Meni: stranice sa istim menu_order se sortiraju po id-u (User::userPozicijeList), pa redosled vise ne zavisi
      od baze. Test tests/Feature/NavigacijaMeniTest.php.
    - Artisan komande (jednokratni uvoz glavne HALK tabele): halk:provera (izvestaj, bez upisa),
      halk:ispravi-status (uredjaji kod trgovca sa statusom "Za instalaciju" -> "Instaliran"),
      halk:uvoz (uvoz TID-ova). Bez --potvrdi sve tri samo prave CSV izvestaj u storage/app/halk/.
      halk:uvoz Excel tretira kao izvor istine za lokaciju aktivnog TID-a: drugi PIB na istoj adresi ispravlja PIB
      lokacije; uredjaj kod druge firme ili u servisu/magacinu, a u Excelu "Instaliran", premesta se kod trgovca iz
      Excela (postojeca lokacija po PIB-u ili nova, region po mestu) sa statusom "Instaliran". Uredjaj sa licencom
      ili mesto bez ijedne lokacije u bazi se ne premesta (razlog je u CSV izvestaju).
      Kolona "dodatna usluga" postaje opcije TID-a (ECR, cashback -> Cashback, CNP -> CNP predautorizacija);
      kolone "Napomena", "deinstaliran uredjaj" i "Bolji nacin" ("da" -> Bolji nacin 2025, "2" -> Bolji nacin 2026)
      idu u napomenu TID-a. Nova opcija ECR (povezivanje sa kasom) dolazi migracijom.
    - DEPLOY (redosled je vazan):
        1. Na serveru rucno: php artisan migrate --force (5 migracija 2026_10_20_*, indeks 2026_11_01_* na
           terminal_lokacijas.terminalId, bez njega je stranica ACQ terminali na MariaDB jako spora, komentari
           i opcije TID-a 2026_11_14_*, opcija ECR 2026_12_02_*). Migracije moraju
           pre ili odmah uz deploy koda: TerminalStatusTip::tipoviList() cita kolonu ts_za_uredjaj.
        2. Rucno pokrenuti SQL za stranice database/sql/V2.3.0_acq_stranice.sql (idempotentan; npr.
           mysql <baza> < database/sql/V2.3.0_acq_stranice.sql ili kroz phpMyAdmin): acq-terminali (menu_order 5, pozicije 1-4),
           acq-terminali-upravljanje i acq-uvoz-zahteva (bez menija, pozicije 1 i 2), acq-opcije (bez menija,
           samo pozicija 1) i Tiketi sa menu_order 5 na 6,
           da ACQ terminali stoje posle Terminala;
           na develop serveru u /home/eposrs/db-sync/posle-uvoza.sql dodati
           SOURCE /home/eposrs/develop-servis-epos-app/database/sql/V2.3.0_acq_stranice.sql; (inace ga nocna
           sinhronizacija brise).
        3. Na produkciji APP_ENV=production pa php artisan config:clear (inace header prikazuje oznaku TEST, V 2.2.11).
        4. Jednokratno, nad konacnom HALK tabelom: halk:provera -> halk:ispravi-status (pregled liste, pa --potvrdi
           --korisnik=<id>) -> halk:uvoz (pregled izvestaja, pa --potvrdi --korisnik=<id>).
    - Testovi: tests/Feature/Terminali/ (TerminalAcqModelTest, HalkProveraTest, HalkIspravkaStatusaTest,
      HalkUvozTest, DodajTerminalAcqTest, ZahtevBankeTest, UvozZahtevaStranicaTest, AcqTerminaliStranicaTest,
      AcqAkcijeTest, AcqPravaServisaTest, AcqKomentariTest, AcqOpcijeTest, RucnaPrekonfiguracijaTest, ZabranaPremestanjaAcqTest, TerminalInfoAcqTest, LokacijaAcqPoljaTest),
      tests/Unit/HalkNormalizatorTest, dopuna Tiket/TiketsPretragaTest.
