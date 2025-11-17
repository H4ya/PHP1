<!--I was trying every idea that comes to my mind :)-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!--took it from a random learning website-->
    <title>Hello PHP!</title>
</head>
<body>
    <form method = "POST" action = ""> <!--took it from https://www.w3schools.com/php/php_forms.asp -->
        <label for= "name">Name:</label><br>
        <input name="name" id= "name" type= "text"><br><br>
        <label for= "Age">Age:</label><br>
        <input name="Age" id= "Age" type= "number"><br><br>
        
        <!--this down is radio!-->
        
        <label for = "Gender">Gender:</label><br><br>
        <input name = "Gender" id= "GenderF" type= "radio" value="F">
        <label for = "GenderF">F</label><br>
        <input name = "Gender" id= "GenderM" type= "radio" value="M">
        <label for = "GenderM">M</label><br><br><br>
        <input id= "submit" value ="submit" type= "submit"><br>
        

    </form>
    <h1>
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $name = $_POST["name"];
                $age = $_POST["Age"];
                $g = $_POST["Gender"];
            }
            else{ <!--this doesn't work.. YET-->
                $name = "haya";
                $label= array("age","gender");
                $age = 27;
                $g= 'F'; 
            }
            switch ($g){
                case 'F':
                    echo "Hello ms. ".$name;
                    $label[1] = "lady";
                    break;
                case 'M':
                    echo "Hello mr. ".$name;
                    $label[1] = "man";
                    break;
                default:
                    echo "are you joking or you are a joke?"; 
            } 
        ?>
    </h1>
    <h3>
        <?php
            if ($age < 25){
                $label[0]= "young";
                echo "Wow! you are such a " . $label[0] ." ". $label[1];
            }
            else {
                $label[0]= "old";
                echo "yep. I know an ". $label[0] ." ". $label[1] . " when I see one";
            }
            
            
        ?>
    </h3>

</body>
</html>
<!--open google and type http://localhost/hello.php -->
