 <?php

$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10 , 11 , 12];

$counter = 0;
$total = 0;


foreach($numbers as $number){
    if ($number % 2 == 0) {
        $total += $number;
        $counter++;
        # code...
    }
}

echo $total / $counter;
/* $users = [
  ['name' => 'alessio', 'surname' => 'sepe', 'gender' => 'NB'],
  ['name' => 'Davide', 'surname' => 'perillo', 'gender' => 'NB'],
  ['name' => 'rossita', 'surname' => 'bucciero', 'gender' => 'F'],
  ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'M'],
  ['name' => 'Danilla', 'surname' => 'di domenico', 'gender' => 'F'],
  ['name' => 'partorina', 'surname' => 'di domenico', 'gender' => 'M'],
]; 


foreach($users as $user){
    if ($user['gender']== 'M') {

    echo "buongiorno sig." . $user['name'] . " "  .  $user['surname'] . " \n"; 
        # code...
    }elseif ($user['gender']=='F') {

        
    echo "buongiorno sig.ra " . $user['name'] . " " . $user['surname'] . " \n"; 
        # code...
    }else{
         echo "buongiorno  " . $user['name'] . " "  .  $user['surname'] . " \n"; 
    }
} */


/* 

$words1 = [
  'vostro',
  67,
  'essere',
  'colle',
  'mi',
  'sempre',
[
  'oscura',
  'era',
  89,
  [
  'mezzo',
   'E'
  ],
'ritrovai',
'per'
],
'diritta'
];

$words2 = [
  'elemento1' => 25.89,
  'elemento2' => 'possa',
  'elemento3' => [
    'Virgilio',
    'Favore',
    'favore',
    ['fortuna']
  ],
 'fine' => '!'
];

$words1[]= "la";
$words1[]= "a";

$results = $words1[6][3][1] . " " . $words2['elemento2'] . " " . $words1[8] . " " . $words2['elemento3'][3][0] . " " . $words1[2] ." " . $words1[5] . " " . $words1[9] . " " . $words1[0] . " " . $words2['elemento3'][2] . " " . $words2['fine'] ." \n";

echo $results; */

/* 
$text1 = "Marco";
$text2 = "hai";
$text3 = "sete";
$text4 = "?";
$text5 = "Perchè";
$text6 = "$text2";
$text7 = 'bevuto';
$text8 = "tutto";



$textconcatenato = $text1 . " "  . $text2 . " " .  $text3 . $text4 . " "  . $text5 . " " . $text6 . " " .  $text7 . " " . $text8 . " \n";


echo $textconcatenato; */