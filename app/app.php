<?php

function file1(){
    $rows = [];
    

    if(!file_exists('../files/budget1.csv')){
        echo 'File Not Found';
    }else{

        $file = fopen('../files/budget1.csv','r');
    $header = true;
    while(($line = fgetcsv($file)) !== false){
        if($header){
            $header = false;
            continue;
        }
       $rows[] = $line;
       echo '<br>';
       }
       
       fclose($file);
       return $rows;
    }     
}



echo '<hr>';

function file2(){

if(!file_exists('../files/budget2.csv')){
    echo 'File Not Found';
}
    $file = fopen('../files/budget2.csv','r');
    $rows = [];
    
    $header = true;
while(($line2 = fgetcsv($file)) !== false){
    if($header){
        $header = false;
        continue;
    }
    $rows[] = $line2;
    echo '<br>';
    }
    // $path = '../files/budget2.csv';
    // $data = "Hello, World!";
    // file_put_contents($path,$data,FILE_APPEND);
    return $rows;
    fclose($file);
    
}



echo '<hr>';

$data1 = file1();
$data2 = file2();

$combined = array_merge($data1,$data2);



echo'<h2>COMBINED DATA</h2>';
echo '<hr>';


    
        echo'<pre>';
        // print_r($combined);
        echo'<pre />';


$income = 0;
$count = count($combined)-1;
$i=0;
while($i <= $count){
  
    if((int)$combined[$i][2] > 0){

        $income += (int)$combined[$i][2];
        }
$i++;
}

$expense = 0;
$count = count($combined)-1;
$i=0;
while($i <= $count){

    if((int)$combined[$i][2] < 0){

        $expense += (int)$combined[$i][2];
        }
$i++;
}
echo'<h2>INCOME AND EXPENSES</h2>';
echo"    <table border='1'>
        <tr>
            <th>Date</th>
            <th>Description</th>
            <th>Amount</th>
        </tr>"
        ?>

      <?php
      $i = 0;
      while  ($i <= $count){

        echo"<tr>
            <td>".$combined[$i][0]."</td>
            <td>".$combined[$i][1]."</td>
            <td>$".$combined[$i][2]."</td>
        </tr>";
        $i++;
        }
        ?>
    <?php
    echo "
        <tr>
            <td colspan='3'><h2>INCOME:$$income</h2></td>
        </tr>
        <tr>
            <td colspan='3'><h2>EXPENSE:$$expense</h2></td>
        </tr>
        <tr>
            <td colspan='3'><h2>NET TOTAL: $" . ($income + $expense) . "</h2></td>
        </tr>
    </table>";


$combine_file = fopen('../files/Combined_file.csv','w');
fputcsv($combine_file,['Date','Description','Amount']);
foreach($combined as $row){
    fputcsv($combine_file,$row);

    }
    fclose($combine_file);
    
?>