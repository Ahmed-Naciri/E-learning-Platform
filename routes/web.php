<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnseignantController;

use App\Http\Controllers\FormationController;
use App\Http\Controllers\CourController;

use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\LessonController;


use App\Http\Controllers\ContactController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\QuizManageController;
use App\Http\Controllers\QuestionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// all front-end actions
Route::get('home',[HomeController::class,'home']);
//  Route::get('service/{id}',[HomeController::class,'service_detail']);
//  Route::get('frontservice',[HomeController::class,'frontservice']);
//  Route::get('aboutus',[HomeController::class,'AboutUs']);
//  Route::get('rooms',[HomeController::class,'ROOM']);
//  
//  
//contact US
Route::get('contact-us',[ContactController::class,'contact_us']);
//  Route::post('savecontact-us',[ContactController::class,'savecontact_us']);

//Team
Route::get('team',[ContactController::class,'team']);

//about
Route::get('about',[ContactController::class,'about']);

//  
//  // admin login
Route::get('admin/login',[AdminController::class,'login']);
Route::post('admin/login',[AdminController::class,'check_login']);//La méthode POST est utilisée pour envoyer des données
Route::get('admin/logout',[AdminController::class,'logout']);

// admin dashboard
Route::get('admin',[AdminController::class,'dashboard']);

// Enseignant Routes
Route::get('admin/enseignant/{id}/delete',[EnseignantController::class,'destroy']);
Route::resource('admin/enseignant',EnseignantController::class); //resource:call all the actions in the controller
//  
//  //Route::get('admin/roomtype/create', function () {
//  //return view('roomtype.create');});
//  

 // Formation Routes
 Route::get('admin/formations/{id}/delete',[FormationController::class,'destroy']);
 Route::get('admin/valider/{id}',[FormationController::class,'valider']);
 Route::resource('admin/formations',FormationController::class);//toutes ces actions sont générées lorsque vous utilisez Route::resource. 
 Route::get('admin/validerformations',[FormationController::class,'indexvalider']);
 
 // Cour Routes
 Route::get('admin/cours/{id}/delete',[CourController::class,'destroy']);

 Route::resource('admin/cours',CourController::class);//toutes ces actions sont générées lorsque vous utilisez Route::resource. 

 // FrontCour Routes
 Route::get('courses',[CourController::class,'courses']);

  // FrontLessons Routes
  //Route::resource('front',LessonController::class);
  Route::get('lessons/{id}',[LessonController::class,'afficherCoursPourFormation']);

  


 // Apprenant Routes(admin)
 Route::get('admin/apprenant/{id}/delete',[ApprenantController::class,'destroy']);
 Route::resource('admin/apprenant',ApprenantController::class); 
 

 // Apprenant Routes(front)
Route::get('login',[ApprenantController::class,'login']);
Route::post('apprenant/login',[ApprenantController::class,'apprenant_login']);
Route::get('register',[ApprenantController::class,'register']);
Route::get('logout',[ApprenantController::class,'logout']);
//  







//frontQui
//Route::get('quizzes/{id}',[QuizManageController::class,'quizzes']);


//Route::get('formations/{formationId}/quizzes', [QuizManageController::class, 'quizzesByFormation'])->name('quizzes.byFormation');

//quiz
Route::get('/admin/quiz/create', [QuizManageController::class, 'ManageQuiz']);
Route::post('/createQuiz', [QuizManageController::class, 'createQuiz'])->name('createQuiz');
Route::get('quiz',[QuizManageController::class,'quiz']);
Route::get('admin/quiz/index', [QuizManageController::class, 'index'])->name('quizzes.index');
Route::get('admin/quiz/edit/{id}', [QuizManageController::class, 'editQuiz']);
Route::post('admin/quiz/update/{id}', [QuizManageController::class, 'updateQuiz']);
Route::delete('admin/quiz/delete/{id}', [QuizManageController::class, 'deleteQuiz']);

//question
Route::get('/admin/question/show', [QuestionController::class, 'show'])->name('question.show');
Route::post('/admin/question/create', [QuestionController::class, 'createQuestion'])->name('createQuestion');
Route::get('quiz/{quizId}', [QuestionController::class, 'displayQuiz'])->name('display');
Route::post('quiz/{quizId}/submit', [QuestionController::class, 'submitQuiz'])->name('quiz.submit');
Route::get('admin/question/index/{id}', [QuestionController::class, 'index']);
Route::get('admin/question/edit/{id}', [QuestionController::class, 'editQuestion']);
Route::post('admin/question/update/{id}', [QuestionController::class, 'updateQuestion']);
Route::delete('admin/question/delete/{id}', [QuestionController::class, 'deleteQuestion']);

//certificat

Route::get('/generate-certificate/{quizId}', [QuestionController::class, 'generateCertificate'])->name('generate-certificate');

//contact 
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/admin/messages', [ContactController::class, 'showMessages']);