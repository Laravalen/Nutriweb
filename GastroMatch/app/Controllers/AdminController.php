<?php
namespace App\Controllers;

use App\Core\View;
use App\Models\CreatorProfile;
use App\Models\User;

class AdminController {
    public function dashboard(): void {
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') {
            set_flash('error', 'Acesso restrito à equipe de curadoria GastroMatch.');
            redirect('/');
        }

        $profiles = CreatorProfile::allWithUsers();
        $users = User::allWithSubscription();
        View::render('pages/admin', compact('profiles', 'users'));
    }

    public function approveCreator(int $id): void {
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') {
            redirect('/');
        }

        CreatorProfile::approve($id, (int)$user['id']);
        set_flash('success', 'Criador aprovado e selo de conformidade ativado!');
        redirect('/admin');
    }

    public function rejectCreator(int $id): void {
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') {
            redirect('/');
        }

        CreatorProfile::reject($id, (int)$user['id']);
        set_flash('error', 'Solicitação reprovada.');
        redirect('/admin');
    }
    public function activateSubscription(int $id): void {
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') { redirect('/'); }
        User::setSubscription($id, true);
        set_flash('success', 'Assinatura marcada como ativa após validação administrativa.');
        redirect('/admin');
    }

    public function cancelSubscription(int $id): void {
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') { redirect('/'); }
        User::setSubscription($id, false);
        set_flash('success', 'Assinatura desativada.');
        redirect('/admin');
    }

}