<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdopterController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\LogsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VetController;
use App\Http\Controllers\VetMedicalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about');
Route::view('/blog', 'blog');
Route::view('/blog_details', 'blog_details');
Route::view('/contact', 'contact');
Route::view('/user-types-demo', 'user-types-demo');
Route::post('/contact', [UserController::class, 'ContactForm']);

// Test route for debugging CSRF
Route::get('/test-csrf', function() {
    return response()->json(['csrf_token' => csrf_token()]);
});

// Admin route to view contact submissions
Route::get('/admin/contacts', function() {
    $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get();
    return view('admin.contacts', compact('contacts'));
});
Route::view('/services', 'services');
Route::view('/login', 'login');
Route::view('/signup', 'signup');
Route::view('/addpet', 'addpet');

Route::post('/signup', [UserController::class, 'SignUp']);
Route::post('/login', [UserController::class, 'Login']);
Route::get('/logout', [UserController::class, 'Logout']);
Route::get('/profile', [UserController::class, 'UserProfile']);
Route::post('/edit-profile/{id}', [UserController::class, 'EditProfile']);
Route::get('/appointment', [AppointmentController::class, 'Appointment']);
Route::get('/appointments', [AppointmentController::class, 'Appointment']); // Alias for backward compatibility
Route::post('/make-appointment', [AppointmentController::class, 'MakeAppointment']);

Route::post('/addpet', [PetController::class, 'AddPet']);
Route::get('/mypets', [PetController::class, 'MyPets']);
Route::get('/search/pets', [PetController::class, 'SearchPets']);
Route::post('/search/pets', [PetController::class, 'SearchPets']);
Route::post('/search/products', [ProductController::class, 'SearchProducts']);
Route::get('/delete-pet/{id}', [PetController::class, 'DeletePet']);
Route::get('/find-pet/{id}', [PetController::class, 'FindPet']);
Route::post('/edit-pet/{id}', [PetController::class, 'EditPet']);
Route::get('/products', [ProductController::class, 'PetProducts']);
Route::get('/addtocart/{id}', [OrderController::class, "AddToCart"]);
Route::get('/shoppingcart', [OrderController::class, "ShoppingCart"]);
Route::get('/deletecart/{id}', [OrderController::class, "DeleteCart"]);
Route::get('/addqty/{id}', [OrderController::class, "PlusQty"]);
Route::get('/removeqty/{id}', [OrderController::class, "MinusQty"]);
Route::get('/checkout', [OrderController::class, "Order"]);
Route::get('/adoptepets', [AdoptionController::class, "AllPets"]);
Route::get('/search/adopte', [AdoptionController::class, "SearchAdopte"]);
Route::post('/search/adopte', [AdoptionController::class, "SearchAdopte"]);
Route::view('/adopter/{id}',"adopter");
Route::post('/adopter/{id}',[AdopterController::class,"MakeAdoption"]);

//Owner Routes
Route::get('/owner/home', [OwnerController::class,"Dashboard"]);
Route::get('/owner/appointments', [OwnerController::class,"Appointments"]);
Route::get('/owner/orders', [OwnerController::class,"Orders"]);
Route::get('/owner/reports', [OwnerController::class,"Reports"]);

//Shelter Routes
Route::get('/shelter/home', [ShelterController::class,"Dashboard"]);
// Removed separate shelter signup - now handled by main signup page
Route::get('/shelter/profile', [ShelterController::class,"Profile"]);
Route::post('/shelter/editprofile/{id}', [ShelterController::class,"EditProfile"]);
Route::get('/shelter/registerpets', [AdoptionController::class,"Pets"]);
Route::view('/shelter/addpets', 'Shelter.addpets');
Route::post("/shelter/addpets",[AdoptionController::class,"AddPets"]);
Route::get("/shelter/deletepets/{id}",[AdoptionController::class,"DeletePets"]);
Route::get("/shelter/findpets/{id}",[AdoptionController::class,"FindPets"]);
Route::post("/shelter/editpets/{id}",[AdoptionController::class,"EditPets"]);
Route::get('/shelter/logs', [LogsController::class,"Logs"]);
Route::get('/shelter/addlogs', [LogsController::class,"showLogs"]);
Route::post('/shelter/addlogs', [LogsController::class,"AddLogs"]);
Route::get('/shelter/deletelogs/{id}', [LogsController::class,"DeleteLogs"]);
Route::get('/shelter/findlogs/{id}', [LogsController::class,"FindLogs"]);
Route::post('/shelter/editlogs/{id}', [LogsController::class,"editLogs"]);
Route::get('/shelter/adopter', [AdopterController::class,"MyAdopters"]);
Route::get('/shelter/approve/{id}', [AdopterController::class,"Approved"]);
Route::get('/shelter/reject/{id}', [AdopterController::class,"Rejected"]);


//Veterinator Routes
Route::get('/veterinator/home', [VetController::class,"Dashboard"]);
// Removed separate veterinarian signup - now handled by main signup page
Route::get('/veterinator/profile', [VetController::class,"Profile"]);
Route::post('/veterinator/editprofile/{id}', [VetController::class,"EditProfile"]);
Route::get('/veterinator/appointments', [AppointmentController::class,"ViewAppointments"]);
Route::post('/veterinator/status/{id}', [AppointmentController::class,"ChangeStatus"]);
Route::get('/veterinator/pending', [AppointmentController::class,"pendingAppointment"]);
Route::get('/veterinator/confirmed', [AppointmentController::class,"confirmedAppointment"]);
Route::get('/veterinator/completed', [AppointmentController::class,"completedAppointment"]);
Route::get('/veterinator/cancelled', [AppointmentController::class,"cancelledAppointment"]);
Route::view('/veterinator/report/{name}/{id}',"Veterinator.report");
Route::post('/veterinator/reports', [ReportController::class,"ReportGenerate"]);

// Veterinarian Medical Records Routes
Route::get('/veterinator/medical-history/{petId}', [VetMedicalController::class, 'viewPetMedicalHistory'])->name('vet.medical.history');
Route::post('/veterinator/medical-record/create', [VetMedicalController::class, 'createMedicalRecord'])->name('vet.medical.create');
Route::post('/veterinator/medical-record/update/{id}', [VetMedicalController::class, 'updateMedicalRecord'])->name('vet.medical.update');
Route::post('/veterinator/treatment-log/create', [VetMedicalController::class, 'createTreatmentLog'])->name('vet.treatment.create');
Route::post('/veterinator/treatment-log/update/{id}', [VetMedicalController::class, 'updateTreatmentLog'])->name('vet.treatment.update');
Route::get('/veterinator/accessible-pets', [VetMedicalController::class, 'getAccessiblePets'])->name('vet.accessible.pets');

//AdminPanel Routes
Route::get('/admin', [AdminController::class, 'Dashboard']);
Route::get('/admin/products', [ProductController::class, 'Products']);
Route::view('/admin/addproducts', 'AdminPanel.addproduct');
Route::post('/admin/addproducts', [ProductController::class, 'AddProduct']);
Route::get('/admin/delete-products/{id}', [ProductController::class, 'DeteteProducts']);
Route::get('/admin/find-products/{id}', [ProductController::class, 'FindProducts']);
Route::post('/admin/edit-products/{id}', [ProductController::class, 'EditProducts']);
Route::get('/admin/allusers', [AdminController::class, 'AllUsers']);
Route::get('/admin/allorders', [AdminController::class, 'AllOrders']);
