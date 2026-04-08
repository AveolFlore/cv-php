<?php
$skills = $_POST['skills'] ?? [];
$selectedSkills = $_POST['selected_skills'] ?? [];
$message = "";

//nettoyage
function clean($data){
    return htmlspecialchars(trim($data));
}

//ajouter compétence
if(isset($_POST['add_skill'])){
    $newSkill = clean($_POST['new_skill']);

    if (!empty($newSkill)) {
        if(!in_array($newSkill, $skills)){
            $skills[] = $newSkill;
        }else {
            $message = 'Compétence existe déjà';
        }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>créer ton Cv développeur</h1>
        <form action="generer.php" method="POST">

        <h2>Infos personnelles </h2>
        <input type="text" name="name" placeholder="Nom" value="<?= $_POST['name'] ?? '' ?>">
        <input type="text" name="email" placeholder="Email" value="<?= $_POST['email'] ?? '' ?>">
        <input type="text" name="age" placeholder="Age" value="<?= $_POST['age'] ?? '' ?>">
        <label for="genre">
            <input type="radio" name="gender" id="gender" value="Homme">Homme
        </label>
        <label for="genre">
            <input type="radio" name="gender" id="gender" value="Femme">Femme
        </label>

        <!-- COMPETENCES -->
        <h2>Compétences</h2>
        <input type="text" name="new_skill" placeholder="Nouvelle compétence">
        <button type="submit" name="add_skill" formaction="index.php">Ajouter</button>
        <div class="skills">
            <?php foreach ($skills as $skill): ?>
                <label>
                    <input type="checkbox" name="selected_skills[]" value="<?= $skill ?>"
                        <?= in_array($skill, $selectedSkills) ? 'checked' : '' ?>>
                    <?= $skill ?>
                </label><br>
                <input type="hidden" name="skills[]" value="<?= $skill ?>">
            <?php endforeach; ?>
        </div>
        <!-- NIVEAU -->
        <h2>Niveau</h2>
        <select name="level">
            <option>Junior</option>
            <option <?= (($_POST['level'] ?? '') == 'Intermédiaire') ? 'selected' : '' ?>>Intermédiaire</option>
            <option>Senior</option>
        </select>
        <!-- FORMATION -->
        <h2>Parcours académique</h2>
        <select name="education">
            <option>Licence</option>
            <option>Master</option>
            <option>Doctorat</option>
        </select>
        <input type="text" name="university" placeholder="Université" value="<?= $_POST['university'] ?? '' ?>">
        <!-- PROJETS -->
        <h2>Projets</h2>
        <textarea name="projects"><?= $_POST['projects'] ?? '' ?></textarea>
        <!-- BIO -->
        <h2>Bio</h2>
        <textarea name="bio"><?= $_POST['bio'] ?? '' ?></textarea>
        <br><br>
        <button type="submit" name="submit_cv">Générer CV</button>
        </form>
        <p style="color:red"><?=$message?></p>
        
    </div>
</body>
</html>