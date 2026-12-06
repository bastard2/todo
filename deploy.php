<?php
namespace Deployer;
require 'recipe/laravel.php';

// Nom del Projecte
set('application', 'todo-vsha');

// Repositori on es troba el nostre projecte
set('repository', 'https://github.com/bastard2/todo');

// Assignar tty for git clone
set('git_tty', true);

// Fitxers i directoris compartits (heretats de la plantilla Laravel)
add('shared_dirs', []);
add('shared_files', []);

// Directoris amb permisos d'escriptura (heretats de la plantilla Laravel)
add('writable_dirs', []);

// Host de desplegament
host('54.235.22.79')
    ->set('remote_user', 'vsha-deployer')
    ->set('identity_file', '~/.ssh/id_rsa')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-vsha/html');

// Si el desplegament falla, fem unlock
after('deploy:failed', 'deploy:unlock');

// Migració de BBDD abans de l'enllaç simbòlic
before('deploy:symlink', 'artisan:migrate');

// DIRECTIVA TEMPORAL PER AL PRIMER DESPLEGAMENT (sense .env)
task('artisan:migrate', function () {
    writeln('Skipping artisan:migrate');
});
