<?php

/*
    Le fichier signupAction.php contient le code pour la gestion des informations 
    renseignées par l'utimisateur ainsi que sont stockage dans la base de donnée.


*/

require('actions/database.php');

if(isset($_POST['validate'])){ //Pour vérifier si le bouton d'envoie des données est cliqué...
    /*
        On stock les données renseillées par l'utilisateur dans des variables 
    */
    if(!empty($_POST['pseudo']) AND !empty($_POST['lastname']) AND !empty($_POST['firstname']) AND !empty($_POST['password'])){
        $user_pseudo = htmlspecialchars($_POST['pseudo']) ;
        $user_lastname = htmlspecialchars($_POST['lastname']) ;
        $user_firstname = htmlspecialchars($_POST['firstname']) ;
        $user_password = password_hash($_POST['password'], PASSWORD_DEFAULT) ;

        /* Vérifier si l'utilisateur est déjà inscrit sur le site */
        $checkIfUsersAlreadyExists = $bdd ->prepare('SELECT pseudo FROM users WHERE pseudo = ?');
        $checkIfUsersAlreadyExists->execute(array($user_pseudo));

        //Vérifier le nombre d'occurence trouvé dans la table 
        if($checkIfUsersAlreadyExists->rowCount() == 0){
            //Insérer les informations de l'utilisateyr dans la base de donnée
            $insertUserOnWebsite = $bdd ->prepare('INSERT INTO users(pseudo, nom, prenom, mdp) VALUE(?, ?, ?, ?)') ;
            $insertUserOnWebsite -> execute(array($user_pseudo, $user_lastname, $user_firstname, $user_password));

            //Récupérer les informations de l'utilisateur 
            $getInfosOfThisUserReq = $bdd->prepare('SELECT id, pseudo, nom, prenom FROM users WHERE nom = ? AND prenom =?  AND pseudo = ?');
            $getInfosOfThisUserReq -> execute(array($user_lastname, $user_firstname, $user_pseudo));

            $userInfos = $getInfosOfThisUserReq->fetch();

            //Authentifier l'utilisateur sur le site et recupérer ses données dans des variables globales SESSION 
            $_SESSION['auth'] = true ;
            $_SESSION['id'] = $userInfos['id'];
            $_SESSION['pseudo'] = $userInfos['pseudo'];
            $_SESSION['lastname'] = $userInfos['nom'];
            $_SESSION['firstname'] = $userInfos['prenom'];

            //Rediriger l'utilisateur vers la page d'acceuil
            header('Location: index.php');

        }else{
            $errorMsg = "Cet utilisateur existe déjà sur le site...";
        }

    }else{
        $errorMsg = "Veuillez remplir tous les champs SVP ...";
    }
}