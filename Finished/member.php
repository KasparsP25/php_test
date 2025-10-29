<?php
// Problēmas risinājums
// Klubs uztur biedru sarakstu. Katrs biedrs tiek attēlots kā objekts ar četrām īpašībām: vārds, uzvārds, loma un stundas. Lomas var būt "leader" (vadītājs) vai "member" (biedrs). Stundas nosaka brīvprātīgo stundu skaitu mēnesī katram biedram.

// Izveidojiet testa datus, lai jūsu izveidotā programma spētu veikt uzdevumu.
// Ir jāizveido saraksts, kurā ir 2 vadītāji un 5 biedri.

// Programmai jāsniedz atbildes uz trim jautājumiem:
// 1. Kas ir vadītāji?
// Izdrukājiett konsolē visus biedrus, kuriem ir loma "leader".

// 2. Cik liels ir kopējais brīvprātīgo stundu skaits?
// Aprēķiniet un izvadiet summu visiem biedriem kopā.

// 3. Kuri saņems balvu “Zvaigžņu brīvprātīgais”?
// Balvu saņem biedrs, kuram ir vismaz 20 stundas un kurš nav vadītājs.
// Izdrukājiet konsolē šo biedru vārdus.
// Ja balvu nesaņem neviens, tad izmainiet testa datus, lai būtu vismaz viens biedrs, kurš atbilst kritērijiem.
// P.S. Izvadot datus konsolē izmantojiet pilnu vārdu
// // Izpildiet šo uzdevumu ar PHP (esam to darījuši jau ar JS) //


$memberList = [
    ["firstName" => "Jānis",   "lastName" => "Bērziņš", "role" => "leader", "hours" => 8], 
    ["firstName" => "Evika",   "lastName" => "Siliņa", "role" => "leader", "hours" => 8], 
    ["firstName" => "Anna",   "lastName" => "Kalniņa", "role" => "member", "hours" => 16], 
    ["firstName" => "Antra",   "lastName" => "Vāgnere", "role" => "member", "hours" => 24], 
    ["firstName" => "Elons",   "lastName" => "Masks", "role" => "member", "hours" => 30], 
];

$sum = 0;
echo ("===Līderu saraksts===
");
foreach ($memberList as $member) {
    if ($member["role"] == "leader") 
    echo $member["firstName"] . " " . $member["lastName"] . " - " . $member["role"] . "\n";
    $sum = $sum + $member["hours"];
    // -------------------------
        if($member["hours"] >= 20 && $member["role"] != "leader") {
            echo("Zvaigžņu brīvprātīgais' balvu saņem: ". fullName($member["firstName"], $member["lastName"]) . "\n");
        }
    
    }
    echo("Kopējās stundas: ". $sum . "\n");
    
    
    function fullName($first, $last){
        return $first . " " . $last;
}











?>