<?php
$age = 17;
$gender = "female";

if ($gender == "Female"){
     if ($age == 18){
        echo "you are female debutan";
    
    }else{
        echo"you are debutan";
    }

}
elseif ($gender == "male"){
    if($age == 21){
        echo "you are male debutan";
    } else{
        echo "you are not debutan";
    }
} else {
    echo "invalid gender and gender";
}
?>