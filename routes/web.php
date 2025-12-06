<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Employe\EmployeController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Employe\CmsPageEmployeController;

use App\Http\Controllers\Employe\CongeController;
use App\Http\Controllers\Admin\CongeAdminController;
use App\Http\Controllers\Admin\CertificatController;
use App\Http\Controllers\Employe\AbsenceController;
use App\Http\Controllers\Employe\NotificationController;
use App\Http\Controllers\Admin\AbsenceAdminController;
use App\Http\Controllers\Admin\CalendarAdminController;
use App\Http\Controllers\Employe\CalendarController;











Route::match(['get','post'] , 'login' , 'App\Http\Controllers\Admin\AdminController@login')->name('login');

// Routes pour l'admin

Route::prefix('/admin')->namespace('App\Http\Controllers\Admin')->group(function(){


    // Routes protégées par le middleware 'auth:admin'
    Route::middleware(['admin'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard']);
    Route::match(['get','post'] ,'update-password', [AdminController::class, 'updatePassword'])->name('admin.update-password');
    Route::match(['get','post'],'update-details', [AdminController::class, 'updateDetails'])->name('admin.update-details');
    Route::post('check-current-password', [AdminController::class, 'checkCurrentPassword']);
    Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');


    // display cms page (CRUD - READ)
    Route::get('cms-pages', 'CmsPageController@index')->name('admin.cms-pages');
    Route::post('update-cms-pages-status', [CmsPageController::class, 'update']);
    Route::match(['get','post'] ,'add-edit-cms-page/{id?}', [CmsPageController::class, 'edit']);
    Route::get('delete-cms-page/{id?}', [CmsPageController::class, 'destroy']);

    // gestion des employes
    Route::match(['get','post'] ,'gestion-employe/{id?}', 'AdminController@gestionEmploye')->name('admin.gestion-employe');
    //Route::match(['get','post'] ,'add-edit-employe/{id?}', [AdminController::class, 'gestionEmploye']);
    Route::get('delete-employe/{id?}', [AdminController::class, 'deleteEmploye']);


      // congés (CRUD - READ)

      Route::get('demande-conges', 'CongeAdminController@demandeConge')->name('admin.demande-conges');
     
      Route::post('accepter-conge-status', [CongeAdminController::class, 'accepterCongeStatut']);
      Route::post('refuser-conge-status', [CongeAdminController::class, 'refuserCongeStatut']);
      Route::get('marquer-tout-lu', [CongeAdminController::class, 'markAllAsRead'])->name('admin.marquer-tout-lu');
      Route::get('/telecharger-certificat/{id}', 'CertificatController@telechargerCertificat')->name('telecharger.certificat');
      Route::get('liste-conges', [CongeAdminController::class, 'CongeTraités'])->name('admin.liste-conges');

     
      Route::post('liste-conges/detail/{id}', [CongeAdminController::class, 'enregisterDetail'])->name('detail-conge');

      // absences (CRUD - READ)

      Route::get('demande-absences', 'AbsenceAdminController@demandeRemplacementNotifications')->name('admin.demande-absences');
      Route::get('liste-absences', [AbsenceAdminController::class, 'listeAbsences'])->name('employe.liste-absences');
      Route::post('accepter-remplacement-absence-status', [AbsenceAdminController::class, 'accepterRemplacementAbsenceStatut']);
      Route::post('refuser-remplacement-absence-status', [AbsenceAdminController::class, 'refuserRemplacementAbsenceStatut']);


      // horaires (CRUD - READ)
      Route::get('gestion-horaires', [CalendarAdminController::class, 'gestionHoraires'])->name('admin.gestion-horaires');
      Route::get('fetch-events', [CalendarAdminController::class, 'fetchEvents'])->name('admin.fetch-events');

      Route::post('ajouter-horaires', [CalendarAdminController::class, 'AjouterHoraires'])->name('admin.ajouter-horaires');
      Route::patch('update-horaires/{id}', [CalendarAdminController::class, 'UpdateHoraires'])->name('admin.update-horaires');
      Route::delete('delete-horaires/{id}', [CalendarAdminController::class, 'DeleteHoraires'])->name('admin.delete-horaires');



     });
    

});


// Routes pour les employés

Route::prefix('/employe')->namespace('App\Http\Controllers\Employe')->group(function() {


   // Routes protégées par le middleware 'auth:employe'
   Route::middleware(['employe'])->group(function () {
      Route::get('dashboard_employe', [EmployeController::class, 'dashboard_employe']);
      Route::match(['get','post'] ,'update-password-employe', [EmployeController::class, 'updatePasswordEmlploye'])->name('employe.update-password-employe');
      Route::post('check-current-password', [EmployeController::class, 'checkCurrentPassword']);
      Route::match(['get','post'],'update-details-employe', [EmployeController::class, 'updateDetailsEmlploye'])->name('employe.update-details-employe');


      Route::get('logout', [EmployeController::class, 'logout'])->name('employe.logout');

       // display cms page (CRUD - READ)
       Route::get('cms-pages-employe', 'CmsPageEmployeController@index')->name('admin.cms-pages');
       Route::post('update-cms-pages-status', [CmsPageEmployeController::class, 'update']);
       Route::match(['get','post'] ,'add-edit-cms-page-employe/{id?}', [CmsPageEmployeController::class, 'edit']);
       Route::get('delete-cms-page-employe/{id?}', [CmsPageEmployeController::class, 'destroy']);

       
       // congés (CRUD - READ)

       Route::match(['get','post'] ,'gestion-conges/{id?}', 'CongeController@gestionConge')->name('employe.gestion-conges');
       //Route::match(['get','post'] ,'add-edit-conge/{id?}', [CongeController::class, 'DemanderEditConge']);
       Route::match(['get','post'] ,'suivre-statut-conges', [CongeController::class, 'SuivreStatutConges'])->name('employe.suivre-statut-conges');
       Route::get('liste-conges', [CongeController::class, 'ListeConges'])->name('employe.liste-conges');

       Route::get('delete-conge/{id?}', [CongeController::class, 'deleteConge']);
       Route::get('marquer-tout-lu', [NotificationController::class, 'markAllAsRead'])->name('employe.marquer-tout-lu');


       // absences (CRUD - READ)
       Route::match(['get','post'] ,'gestion-absences/{id?}', 'AbsenceController@gestionAbsence')->name('employe.gestion-absences');
       Route::get('delete-absence/{id?}', [AbsenceController::class, 'deleteAbsence']);

       Route::get('liste-absence', [AbsenceController::class, 'ListeAbsences'])->name('employe.liste-absence');
       Route::get('absences-notifications', [AbsenceController::class, 'AbsencesNotifications'])->name('employe.absences-notifications');
       Route::post('demande-remplacement', [AbsenceController::class, 'NotifierRemplacement']);


// horaires (CRUD - READ)
Route::get('horaires', [CalendarController::class, 'Horaires'])->name('employe.horaires');
Route::get('fetch-colleagues', [CalendarController::class, 'fetchColleagues'])->name('employe.fetch-colleagues');







     });

   
  
});





