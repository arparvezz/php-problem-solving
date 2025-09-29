<?php
echo "\n=== PHP Daily Coding Test (Junior → Mid-Level) ===\n";

/*
Q1. File Word Counter
Write a function countWordsInFile($file) that reads a text file
and counts how many words are in it.
*/
function countWordsInFile($file){
    $file = fopen($file)
}

/*
Q2. Array Difference
Given two arrays, return values that exist in the first array
but not in the second (without using array_diff).
*/
$arr = [12,34,56,67];
$arr2 = [12,67];

function arrDiff($arr,$arr2){
    $result = [];
    for($i = 0; $i < count($arr); $i++){
        if(!in_array($arr[$i], $arr2)){
            $result[] = $arr[$i];
        }
    }

    return $result;
}

var_dump(arrDiff($arr,$arr2));
/*
Q3. Custom Autoloader
Write a simple autoloader function that loads a class file automatically
from a classes/ folder when you create an object.
*/


/*
Q4. Even Digit Sum
Write a function that calculates the sum of all even digits in a number.
Example: 48291 → 14
*/
function calculateEvnSum($n){
    $strArr = str_split($n);
    $result = 0;
    for($i = 0; $i < count($strArr); $i++){
        if($strArr[$i] % 2 == 0){
            $result += $strArr[$i];
        }
    }

    return $result;
}

/*
Q5. Mini Cache (Session)
Store API data (https://jsonplaceholder.typicode.com/todos/1) in session.
If the session already has it, print “Loaded from cache” instead of fetching again.
*/


/*
Q6. Simple Encryption
Write a function encrypt($str, $key) that shifts each character by $key in ASCII.
Example: "abc", 1 → "bcd".
*/


/*
Q7. Employee Class
Create a class Employee with:
- Properties: name, salary
- Method: bonus($percent) that increases salary by given percent.
*/

class Employee {
    public $name;
    public $salary;

    public function __construct($name,$salary){
        $this->name = $name;
        $this->salary = $salary;
    }
    public function bonus($percent){
        $this->salary += ($this->salary / 100) * $percent;
    }
}
/*
Q8. Array Flatten
Write a function flatten($arr) that converts a nested array into a single flat array.
Example: [1,[2,3],[4,[5]]] → [1,2,3,4,5]
*/

function flatten($arr){
    $result = [];

    for($i = 0; $i < count($arr); $i++){
        if(is_array($arr[$i])){
            for($j = 0; $j < count($arr[$i]); $j++){
                
                if(is_array($arr[$j])){
                    for($k = 0; $k < count($arr[$j]); $k++){
                        $result[] = $arr[$k];
                    }
                }else{
                    $result[] = $arr[$j];
                }
            }
        }else{
            $result[] = $arr[$i];
        }
    }
    return $result;
}

var_dump(flatten([1,[2,3],[4,[5]]]));
/*
Q9. Top 3 Frequent Words
Write a function that takes a paragraph and prints
the top 3 most frequent words.
*/

function findFrequentWords($str){
    $filterStr = str_replace(",","",$str);
    $strArr = explode(" ", $filterStr);
    $calcArr = [];
    for($i = 0; $i < count($strArr); $i++){
        if(in_array($strArr[$i], array_keys($calcArr))){
            $calcArr[$strArr[$i]] += 1;
        }else{
           $calcArr[$strArr[$i]] = 1;
        }
    }
    arsort($calcArr);
    // return join(", " array_keys(array_slice($calcArr,0,3)));
    return implode(", ",array_keys(array_slice($calcArr,0,3)));
}

print_r(findFrequentWords("Good design makes a website easy to use,
while great design also makes it memorable. When you focus on design, 
users naturally enjoy the experience and stay longer."));


/*
Q10. Custom Sort
Sort an array of associative arrays by a specific key
(e.g., sort users by "age") without using usort().
Input:
$users = [
    ["name" => "Parvez", "age" => 25],
    ["name" => "Arif", "age" => 30],
    ["name" => "Raju", "age" => 22],
];
Output: 
[
    ["name" => "Raju", "age" => 22],
    ["name" => "Parvez", "age" => 25],
    ["name" => "Arif", "age" => 30],
]

*/
$mans = [
    ["name" => "Raju", "age" => 22],
    ["name" => "Parvez", "age" => 25],
    ["name" => "Arif", "age" => 30],
    ["name" => "Hasan", "age" => 12]
];

function customSort($arr){
    $result = [];
    for($i = 0; $i < count($arr); $i++){
      if($i == 0){
        $result[] = $arr[$i];
      }else if($arr[$i]['age'] > $arr[$i - 1]['age']){
        array_push($result,$arr[$i]);
      }else if($arr[$i]['age'] < $arr[$i - 1]['age']){
        array_unshift($result,$arr[$i]);
      }
      
      
    }
    return $result;
}

print_r(customSort($mans));


echo "\n=== End of Test ===\n";
?>
