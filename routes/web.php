<?php

use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Models\job;


// Route::controller(JobController::class)->group(function () {
//     Route::view('/', 'welcome');
//     Route::view('/pages/about', 'pages.about');
//     Route::view('/pages/contact', 'pages.contact');
//     //index
//     Route::get('/pages/service', 'index');
// });

//or
// Route::resource('jobs', JobController::class,
//     ['except' => ['index','show','create', 'edit','store', 'update', 'delete']]
// );
//or

//main
Route::view('/', 'welcome');
//about
Route::view('/pages/about', 'pages.about');
//contact
Route::view('/pages/contact', 'pages.contact');
//index
Route::get('/pages/service', [JobController::class, 'index']);
//create
Route::get('/pages/service/create',[JobController::class, 'create']);
//show
Route::get('/pages/service/{job}', [JobController::class, 'show']);
//store
Route::post('/pages/service', [JobController::class, 'store']);
//edit
Route::get('/pages/service/{job}/edit', [JobController::class, 'edit']);
//update or patch 
Route::patch('/pages/service/{job}', [JobController::class, 'update']);
//delete or destroy
Route::delete('/pages/service/{job}', [JobController::class, 'delete']);

///////////////////////////////////////////////////////////////////////////////////////////
// Route::get('/', function () {
//     return view('welcome',);
// });
// Route::get('/pages/about', function () {
//     return view('pages.about');
//     // return "About page";
// });
// Route::get('/pages/contact', function () {
//     return view('pages.contact');
// });

// //index
// // the best method to make code clean
// Route::get('/pages/service', function () {
//     // $jobs = job::all();
//     // $jobs = Job::with('employer')->get();
//     $jobs = Job::with('employer')->latest()->paginate(3);
//     // dd($jobs);
//     return view('pages.service',['jobs'=>$jobs]
//     );
// });
// //create
// Route::get('/pages/service/create',function () {
//     return view('pages.create');
// });
// //show
// Route::get('/pages/service/{id}', function ($id) {
//     // Arr::first($jobs, function($job) use ($id){ return $job['id']= $id;});
//     // option of blade is so shortcut
//     $job = job::find($id);
//     // dump($id);
//     // dd($job); //dd mean dump and die
//     return view('pages.job', ['job' => $job]);
// });
// //store
// Route::post('/pages/service', function(){
//     request()->validate([
//         'title' => 'required|min:3|max:50',//['required', 'min:3']
//         'salary' => 'required|numeric|min:1000|max:100000',
//     ]);
//     // dd("kakakak");
//     Job::create([
//         'title' => request('title'),
//         'salary' => request('salary'),
//         'employer_id' => 1, // assuming you have an employer with ID 1
//     ]);
//     return redirect('pages/service');
// });
// //show
// Route::get('/pages/service/{id}/edit', function ($id) {
//     $job = job::find($id);
//     return view('pages.edit', ['job' => $job]);
// });
// //update or patch 
// Route::patch('/pages/service/{id}', function (Request $request, $id) {
//     $request->validate([
//         'title' => 'required|min:3|max:50',
//         'salary' => 'required|numeric|min:1000|max:100000',
//     ]);
//     $job = job::findOrFail($id);
//     $job->update([
//         'title' => $request->input('title'),
//         'salary' => $request->input('salary'),
//     ]);
//     return redirect("/pages/service/{$id}");
// });

// //delete or destroy
// Route::delete('/pages/service/{id}', function ($id) {
//     $job = job::findOrFail($id);
//     $job->delete();
//     return redirect('/pages/service');
// });


// third method
// class job{
//     public static function all():array {
//         return[
//             [
//                 'id' => 1,
//                 'title' => 'software',
//                 'salary' => '2000$',
//             ],
//             [
//                 'id' => 2,
//                 'title' => 'programmer',
//                 'salary' => '4000$',
//             ],
//             [
//                 'id' => 3,
//                 'title' => 'teacher',
//                 'salary' => '3000$',
//             ]
//         ];
//     }
// }
// Route::get('/pages/service', function () {
//     return view('pages.service',['jobs'=>job::all(),]
//     );
// });
// Route::get('/pages/service/{id}', function ($id) {
//     // Arr::first($jobs, function($job) use ($id){ return $job['id']= $id;});
//     // option of blade is so shortcut
//     $job = Arr::first(job::all(), fn($job) => $job['id'] == $id);

//     // dump($id);
//     // dd($job); //dd mean dump and die
//     return view('pages.job', ['job' => $job]);
// });

// // second method
// $jobs = [
//     [
//         'id' => 1,
//         'title' => 'software',
//         'salary' => '2000$',
//     ],
//     [
//         'id' => 2,
//         'title' => 'programmer',
//         'salary' => '4000$',
//     ],
//     [
//         'id' => 3,
//         'title' => 'teacher',
//         'salary' => '3000$',
//     ]
// ];
// Route::get('/pages/service', function () use ($jobs){
//     return view('pages.service',['jobs'=>$jobs,]
//     );
// });
// Route::get('/pages/service/{id}', function ($id) use ($jobs){
//     // Arr::first($jobs, function($job) use ($id){ return $job['id']= $id;});
//     // option of blade is so shortcut
//     $job = Arr::first($jobs, fn($job) => $job['id'] == $id);

//     // dump($id);
//     // dd($job); //dd mean dump and die
//     return view('pages.job', ['job' => $job]);
// });

//  basic method

// Route::get('/pages/service', function () {
//     return view(
//         'pages.service',
//         [
//             'jobs' => [
//                 [
//                     'id' => 1,
//                     'title' => 'software',
//                     'salary' => '2000$',
//                 ],
//                 [
//                     'id' => 2,
//                     'title' => 'programmer',
//                     'salary' => '4000$',
//                 ],
//                 [
//                     'id' => 3,
//                     'title' => 'teacher',
//                     'salary' => '3000$',
//                 ]
//             ]
//         ]
//     );
// });
// Route::get('/pages/service/{id}', function ($id) {
//     $jobs = [
//         [
//             'id' => 1,
//             'title' => 'software',
//             'salary' => '2000$',
//         ],
//         [
//             'id' => 2,
//             'title' => 'programmer',
//             'salary' => '4000$',
//         ],
//         [
//             'id' => 3,
//             'title' => 'teacher',
//             'salary' => '3000$',
//         ]
//     ];
//     // Arr::first($jobs, function($job) use ($id){ return $job['id']= $id;});
//     // option of blade is so shortcut
//     $job = Arr::first($jobs, fn($job) => $job['id'] == $id);

//     // dump($id);
//     // dd($job); //dd mean dump and die
//     return view('pages.job', ['job' => $job]);
// });




















// ///////////////////////////////////////////////////////////////////////
// // GET route
// Route::get('/home', function () {
//     return view('home');
// });

// // POST route
// Route::post('/submit', function () {
//     // handle form submission
// });

// // PUT route
// Route::put('/update', function () {
//     // update data
// });

// // PATCH route
// Route::patch('/modify', function () {
//     // modify data
// });

// // DELETE route
// Route::delete('/delete', function () {
//     // delete data
// });

// // OPTIONS route
// Route::options('/info', function () {
//     // return options
// });

// // Match multiple methods
// Route::match(['get', 'post'], '/match', function () {
//     return 'This route responds to GET and POST';
// });

// // Respond to any method
// Route::any('/any', function () {
//     return 'This route responds to ANY method';
// });
