<?php

use App\Http\Controllers\Admin\AppointmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Reports\InventoryReportController;
use App\Http\Controllers\Reports\OrderReportController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Reports\ProductReportController;
use App\Http\Controllers\Reports\TaxReportController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\Permission\Models\Permission;
// Islamic App Controllers
use App\Http\Controllers\Admin\SheikhController;
use App\Http\Controllers\Admin\AdhkarCategoryController;
use App\Http\Controllers\Admin\AdhkarController;
use App\Http\Controllers\Admin\SermonController;
use App\Http\Controllers\Admin\LessonCategoryController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\CompetitionController;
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

define('PAGINATION_COUNT',11);
Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']], function () {



 Route::group(['prefix'=>'admin','middleware'=>'auth:admin'],function(){
 Route::get('/',[DashboardController::class,'index'])->name('admin.dashboard');
 Route::get('logout',[LoginController::class,'logout'])->name('admin.logout');







/*         start  update login admin                 */
Route::get('/admin/edit/{id}',[LoginController::class,'editlogin'])->name('admin.login.edit');
Route::post('/admin/update/{id}',[LoginController::class,'updatelogin'])->name('admin.login.update');
/*         end  update login admin                */

/// Role and permission
Route::resource('employee', 'App\Http\Controllers\Admin\EmployeeController',[ 'as' => 'admin']);
Route::get('role', 'App\Http\Controllers\Admin\RoleController@index')->name('admin.role.index');
Route::get('role/create', 'App\Http\Controllers\Admin\RoleController@create')->name('admin.role.create');
Route::get('role/{id}/edit', 'App\Http\Controllers\Admin\RoleController@edit')->name('admin.role.edit');
Route::patch('role/{id}', 'App\Http\Controllers\Admin\RoleController@update')->name('admin.role.update');
Route::post('role', 'App\Http\Controllers\Admin\RoleController@store')->name('admin.role.store');
Route::post('admin/role/delete', 'App\Http\Controllers\Admin\RoleController@delete')->name('admin.role.delete');

Route::get('/permissions/{guard_name}', function($guard_name){
    return response()->json(Permission::where('guard_name',$guard_name)->get());
});


/*         start  setting                */
Route::get('/setting/index',[SettingController::class,'index'])->name('admin.setting.index');
Route::get('/setting/create',[SettingController::class,'create'])->name('admin.setting.create');
Route::post('/setting/store',[SettingController::class,'store'])->name('admin.setting.store');
Route::get('/setting/edit/{id}',[SettingController::class,'edit'])->name('admin.setting.edit');
Route::post('/setting/update/{id}',[SettingController::class,'update'])->name('admin.setting.update');

/*         end  setting                */


//Reports


// Resource Route
Route::resource('users', UserController::class);

// ── Islamic App Routes ────────────────────────────────────────────────

// Sheikhs
Route::resource('sheikhs', SheikhController::class, ['as' => 'admin']);

// Adhkar
Route::resource('adhkar-categories', AdhkarCategoryController::class, ['as' => 'admin'])
    ->except(['create', 'edit', 'show']);
Route::resource('adhkars', AdhkarController::class, ['as' => 'admin']);

// Sermons (خطب الجمعة)
Route::resource('sermons', SermonController::class, ['as' => 'admin'])
    ->except(['show']);

// Lessons (دروس الشيخ)
Route::resource('lesson-categories', LessonCategoryController::class, ['as' => 'admin'])
    ->except(['create', 'edit', 'show']);
Route::resource('lessons', LessonController::class, ['as' => 'admin'])
    ->except(['show']);

// Community Q&A
Route::prefix('questions')->name('admin.questions.')->group(function () {
    Route::get('/',                             [QuestionController::class, 'index'])->name('index');
    Route::get('/{question}',                   [QuestionController::class, 'show'])->name('show');
    Route::patch('/{question}/toggle-publish',  [QuestionController::class, 'togglePublish'])->name('toggle-publish');
    Route::delete('/{question}',                [QuestionController::class, 'destroy'])->name('destroy');
    Route::patch('/answers/{answer}/best',      [QuestionController::class, 'markBestAnswer'])->name('best-answer');
    Route::delete('/answers/{answer}',          [QuestionController::class, 'destroyAnswer'])->name('destroy-answer');
});

// Competitions (مسابقات قرآنية)
Route::resource('competitions', CompetitionController::class, ['as' => 'admin']);
Route::delete('competition-questions/{question}', [CompetitionController::class, 'destroyQuestion'])
    ->name('admin.competitions.destroy-question');


});
});



Route::group(['namespace'=>'Admin','prefix'=>'admin','middleware'=>'guest:admin'],function(){
    Route::get('login',[LoginController::class,'show_login_view'])->name('admin.showlogin');
    Route::post('login',[LoginController::class,'login'])->name('admin.login');

});







