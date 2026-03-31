<?php 
    $montant="";
    $euro="";
    $dollard="";
    if(isset($_POST['btn']) && $_POST['btn']="Convertir"){
        
        //$_POST['case1']=$montant;
        $montant=floatval($_POST['case1']);
        $_POST['case2']=$euro;
        $_POST['case3']=$dollard;
        $euro= $montant / 655;
        $dollard= $euro /1.1;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>convertisseur de devise</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>Devise Center</h2>
    </header>
    <div class="Convertisseur">
        <div class="Convertisseur_top">
            <h3>Convertisseur de devise</h3>
            <p>Convertisser instantanément vos devise aux taux du marché en direct</p>
        </div>
        <div class="Convertisseur_center">
            <form method="POST" action="index.php">
                <div class="convertir">
                    <div class="formulaire_left">
                        <h4>Entrées</h4>
                        <hr>
                        <div class="utilisateurs">
                            <select name="devise3" id="">
                                <option value="XOF">XOF</option>
                            </select>
                            <input type="text" name="case1" placeholder="entrer la valeur a convertir" value='<?= $montant ?>'>
                        </div>
                    </div>
                    <div class="direction">
                        <h4>&rightarrow;</h4>
                        <p>vers</p>
                    </div>
                    <div class="formulaire_right">
                        <h4>Sortie</h4>
                        <hr>
                        <div class="input">
                            <select name="devise2" id="">
                                <option value="EUR">EUR</option>
                            </select>
                            <input name="case2" type="text" value='<?= $euro ?>'>
                        </div>
                        <div class="input">
                            <select name="devise3" id="">
                                <option value="USD">USD</option>
                            </select>
                            <input name="case3" type="text" value='<?= $dollard ?>'>
                        </div>
                    </div>
                </div>
                <div class="Convertisseur_bottom">
                    <input name="btn" type="submit" value="Convertir">
                </div>
            </form>
        </div>
    </div>
</body>
</html>