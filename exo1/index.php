<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiants-Note</title>
</head>
<body>
    <?php
//Tableau associatif — slide 64
    $etudiantsNote=[
        "JOHN" => 9,
        "BOB" =>15.5,
        "RAYANE" => 7,
        "ROSIE" => 13
    ];
//FUNCTION - slide 71
    function estAdmissible($note){
        return $note >= 10;
    }
    ?>
    <table id="table1" border="1">
        <tr>
            <th>Nom</th>
            <th>Note</th>
        </tr>    

    <?php

//boucle foreach - slide 69
        foreach($etudiantsNote as $etudiant => $note){
            // Condition if / else — slide 67
            if(estAdmissible($note)){
                $color = "green";
            }else{
                $color="red";
            }
            
//affichage des information -echo - slide 25
            echo"<tr>";
            echo"<td>$etudiant</td>";
            echo"<td style='background-color:$color'>$note</td>";
            echo"</tr>";
        }
        ?>
       </table> 
</body>
</html>