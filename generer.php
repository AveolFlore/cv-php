<?php

//nettoyage
function clean($data){
    return htmlspecialchars(trim($data));
}
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$age = clean($_POST['age'] ?? '');
$gender = clean($_POST['gender'] ?? '');
$bio = clean($_POST['bio'] ?? '');
$level = clean($_POST['level'] ?? '');
$edu = clean($_POST['education'] ?? '');
$uni = clean($_POST['university'] ?? '');
$projects = clean($_POST['projects'] ?? '');
$skills = $_POST['selected_skills'] ?? [];

//validation
if(!$name || !$email || !$age || !$gender || !$bio){
    echo "<h2 style='color:red'> Champs Obligatoires manquants </h2>";
    echo "<a href='index.php'>Retour</a>";
    exit;
    }
?>
<!DOCTYPE html>
   <html>
        <head>
            <title>CV</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <div class="cv">
            <div class="left">
                <h2><?= $name ?></h2>
                <p><?= $email ?></p>
                <p><?= $age ?> ans</p>
                <p><?= $gender ?></p>
                <h3>Compétences</h3>
                <?php foreach ($skills as $skill): ?>
                    <span class="badge"><?= $skill ?></span>
                <?php endforeach; ?>
            </div>
            <div class="right">
                <h2>Profil</h2>
                <p><?= $bio ?></p>
                <h2>Niveau</h2>
                <span class="level"><?= $level ?></span>
                <h2>Formation</h2>
                <p><b>Niveau :</b> <?= $edu ?></p>
                <p><b>Université :</b> <?= $uni ?></p>
                <h2>Projets</h2>
                <p><?= $projects ?></p>
            </div>
        </div>
        </body>
        </html>