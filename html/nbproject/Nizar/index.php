<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $identites = array();
    $identites [0] = array('id' => 'id', 'prenom' => 'prenom', 'date_de_naissance' => 'date_de_naissance');
    $identites [1] = array('id' => '1', 'prenom' => 'Cyrille', 'date_de_naissance' => '08/04/1980');
    $identites [2] = array('id' => '2', 'prenom' => 'Agathe', 'date_de_naissance' => '01/05/1988');
    $identites [3] = array('id' => '3', 'prenom' => 'Marie', 'date_de_naissance' => '03/09/1985');
    $identites [4] = array('id' => '4', 'prenom' => 'Yvan', 'date_de_naissance' => '06/08/1976');
    $identites [5] = array('id' => '5', 'prenom' => 'Stéphane', 'date_de_naissance' => '08/02/1976');

    $identitesJson = json_encode ($identites);
    echo $identitesJson;
</body>
</html>