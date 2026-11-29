<?php

$grade = 65;

if($grade >= 95){
    echo "Outstanding";
}elseif($grade >= 85 && $grade < 95){
    echo "Satisfactory";
}elseif($grade >= 75 && $grade < 85){
    echo "Passed";
}else{
    echo "Failed";
}
?>