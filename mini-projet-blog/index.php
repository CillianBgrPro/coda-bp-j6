<?php
require 'models/users.php';
require 'models/categories.php';
require 'models/posts.php';

require 'managers/AbstractManager.php';
require 'managers/UserManager.php';

use managers\UserManager;

$user = new User(
    'JohnDoe',
    'john@example.com',
    'password123',
    'USER',
    new DateTime('2024-01-15 10:30:00')
);
var_dump($user);

$category = new Category(
    'Technologie',
    'Articles sur la technologie et l\'innovation'
);
var_dump($category);

$post = new Post(
    'Mon premier article',
    'Ceci est un extrait de mon premier article',
    'Contenu complet de mon premier article...',
    $user,
    new DateTime('2024-01-20 14:00:00')
);
var_dump($post);


$post->addCategory($category);
var_dump($post);

$category->addPost($post);
var_dump($category);

$post->removeCategory($category);
var_dump($post);


$userManager = new UserManager();

$allUsers = $userManager->findAll();
foreach ($allUsers as $u) {
    echo "- ID: " . $u->getId() . " | Username: " . $u->getUsername() . "<br>";
}

$foundUser = $userManager->findOne(1);
if ($foundUser) {
    var_dump($foundUser);
}

$newUser = new User(
    'TestUser',
    'testuser@example.com',
    password_hash('testpass', PASSWORD_DEFAULT),
    'USER',
    new DateTime()
);
$userManager->create($newUser);
echo "Utilisateur créé avec l'ID : " . $newUser->getId() . "<br>";

$newUser->setUsername('UpdatedUser');
$userManager->update($newUser);
echo "Utilisateur mis à jour<br>";

$userManager->delete($newUser->getId());
echo "Utilisateur supprimé<br>";