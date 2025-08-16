<?php


require('actions/database.php');

//Validation du formulaire
if(isset($_POST['validate'])){ 
    
    //Vérifier si l'utilisateur a bien remplis tous les champs 
    if(!empty($_POST['pseudo']) AND !empty($_POST['password'])){

        //stockage des données rentrées par l'utilisaterur 
        $user_pseudo = htmlspecialchars($_POST['pseudo']) ;
        $user_password = htmlspecialchars($_POST['password']) ;
        
        //Vérifier si l'utilisateur existe 
        $checkIfUserExists = $bdd->prepare('SELECT * FROM users WHERE pseudo = ?');
        $checkIfUserExists->execute(array($user_pseudo));

        if($checkIfUserExists->rowCount() > 0){

            //Récupérer les données de l'utilisateur 
            $usersInfo = $checkIfUserExists->fetch();

            if(password_verify($user_password, $usersInfo['mdp'])){
                //Authentifier l'utilisateur sur le site et recupérer ses données dans des variables globales SESSION 
                $_SESSION['auth'] = true ;
                $_SESSION['id'] = $userInfos['id'];
                $_SESSION['pseudo'] = $userInfos['pseudo'];
                $_SESSION['lastname'] = $userInfos['nom'];
                $_SESSION['firstname'] = $userInfos['prenom'];

                //Rediriger l'utilisateur vers la page d'acceuil
                header('Location: index.php');
            }else{
                 $errorMsg = "Votre mot de passe est incorrect...";
            }

        }else{

             $errorMsg = "Votre pseudo est incorect ...";

        }


    }else{
        $errorMsg = "Veuillez remplir tous les champs SVP ...";
    }
}