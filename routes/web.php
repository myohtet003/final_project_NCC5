<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');

//start category
Route::get('/admin/category/list', [App\Http\Controllers\CategoryController::class, 'listCategory'])->name('category.list')->middleware('auth');

Route::post('/admin/category/add', [App\Http\Controllers\CategoryController::class, 'createCategory'])->name('category.create')->middleware('auth');

Route::get('/admin/category/del/{id}', [App\Http\Controllers\CategoryController::class, 'deleteCategory'])->name('category.delete')->middleware('auth');

Route::get('/admin/category/upd/{id}', [App\Http\Controllers\CategoryController::class, 'updCategory'])->name('category.upd')->middleware('auth');
Route::post('/admin/category/upd/{id}', [App\Http\Controllers\CategoryController::class, 'updateCategory'])->name('category.update')->middleware('auth');

//end category


//start publisher
Route::get('/admin/publisher/list', [App\Http\Controllers\PublisherController::class, 'listPublisher'])->name('publisher.list')->middleware('auth');

Route::post('/admin/publisher/add', [App\Http\Controllers\PublisherController::class, 'createPublisher'])->name('publisher.create')->middleware('auth');

Route::get('/admin/publisher/del/{id}', [App\Http\Controllers\PublisherController::class, 'deletePublisher'])->name('publisher.delete')->middleware('auth');

Route::get('/admin/publisher/upd/{id}', [App\Http\Controllers\PublisherController::class, 'updPublisher'])->name('publisher.upd')->middleware('auth');
Route::post('/admin/publisher/upd/{id}', [App\Http\Controllers\PublisherController::class, 'updatePublisher'])->name('publisher.update')->middleware('auth');

//end publisher

//start Author
Route::get('/admin/author/list', [App\Http\Controllers\AuthorController::class, 'listAuthor'])->name('author.list')->middleware('auth');

Route::post('/admin/author/add', [App\Http\Controllers\AuthorController::class, 'createAuthor'])->name('author.create')->middleware('auth');

Route::get('/admin/author/del/{id}', [App\Http\Controllers\AuthorController::class, 'deleteAuthor'])->name('author.delete')->middleware('auth');

Route::get('/admin/author/upd/{id}', [App\Http\Controllers\AuthorController::class, 'updAuthor'])->name('author.upd')->middleware('auth');
Route::post('/admin/author/upd/{id}', [App\Http\Controllers\AuthorController::class, 'updateAuthor'])->name('author.update')->middleware('auth');

//end Author


//start Book
Route::get('/admin/book/list', [App\Http\Controllers\BookController::class, 'listBook'])->name('book.list')->middleware('auth');

Route::post('/admin/book/add', [App\Http\Controllers\BookController::class, 'createBook'])->name('book.create')->middleware('auth');

Route::get('/admin/book/del/{id}', [App\Http\Controllers\BookController::class, 'deleteBook'])->name('book.delete')->middleware('auth');

Route::get('/admin/book/upd/{id}', [App\Http\Controllers\BookController::class, 'updBook'])->name('book.upd')->middleware('auth');
Route::post('/admin/book/upd/{id}', [App\Http\Controllers\BookController::class, 'updateBook'])->name('book.update')->middleware('auth');

//end Book

//Category View
Route::get('/category/{id}/book/view', [App\Http\Controllers\FrontController::class, 'categoryView']);
//Category View

//Detail View
Route::get('/book/{id}/detail', [App\Http\Controllers\FrontController::class, 'detailView']);
//Detail View

//addToCartQty
Route::get('/book/addToCartQty/{id}',[App\Http\Controllers\FrontController::class, 'getAddToCartQty']);
//addToCartQty


//shoppingCart
Route::get('/book/shoppingCart',[App\Http\Controllers\FrontController::class, 'getCart']);
//shoppingCart

//Minus (-) shoppingCart
Route::get('/book/subToCart/{id}',[App\Http\Controllers\FrontController::class, 'getSubToCart']); 
//Minus (-) shoppingCart


//Plus (+) shoppingCart
Route::get('/book/addToCart/{id}',[App\Http\Controllers\FrontController::class, 'getAddToCart']); 
//Plus (+) shoppingCart

//Remove shoppingCart
Route::get('/book/removeFromCart/{id}',[App\Http\Controllers\FrontController::class, 'getRemoveFromCart']);
//Remove shoppingCart

//Clear shoppingCart
Route::get('/product/clearCart',[App\Http\Controllers\FrontController::class, 'getClearCart']);
//Clear shoppingCart


//checkout
Route::get('/checkout',[App\Http\Controllers\FrontController::class, 'getCheckout'])->middleware('auth');
Route::post('/checkout',[App\Http\Controllers\FrontController::class, 'postCheckout'])->middleware('auth');

//Order
Route::get('/order',[App\Http\Controllers\FrontController::class, 'getOrder'])->middleware('auth');
//Order


//Payment
Route::get('/payment',[App\Http\Controllers\FrontController::class, 'getPayment']);
Route::post('/payment',[App\Http\Controllers\FrontController::class, 'createPayment']);
//Payment

//OrderViewAdmin
Route::get('/admin/order/list', [App\Http\Controllers\OrderDetailController::class, 'listOrder'])->name('order.list')->middleware('auth');

Route::get('/admin/order/del/{id}', [App\Http\Controllers\OrderDetailController::class, 'deleteOrder'])->name('order.delete')->middleware('auth');
Route::get('/admin/order/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updOrder'])->name('order.upd')->middleware('auth');
Route::post('/admin/order/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updateOrder'])->name('order.update')->middleware('auth');
//OrderViewAdmin

//Order_itemViewAdmin
Route::get('/admin/order_item/list', [App\Http\Controllers\OrderDetailController::class, 'listOrder_Item'])->name('order_item.list')->middleware('auth');

Route::get('/admin/order_item/del/{id}', [App\Http\Controllers\OrderDetailController::class, 'deleteOrder_Item'])->name('order_item.delete')->middleware('auth');
Route::get('/admin/order_item/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updOrder_Item'])->name('order_item.upd')->middleware('auth');
Route::post('/admin/order_item/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updateOrder_Item'])->name('order_item.update')->middleware('auth');

//Order_itemViewAdmin


//PaymentViewAdmin
Route::get('/admin/payment/list', [App\Http\Controllers\OrderDetailController::class, 'listpayment'])->name('payment.list')->middleware('auth');

Route::get('/admin/payment/del/{id}', [App\Http\Controllers\OrderDetailController::class, 'deletepayment'])->name('payment.delete')->middleware('auth');
Route::get('/admin/payment/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updpayment'])->name('payment.upd')->middleware('auth');
Route::post('/admin/payment/upd/{id}', [App\Http\Controllers\OrderDetailController::class, 'updatepayment'])->name('payment.update')->middleware('auth');

//PaymentViewAdmin


//view user history order 

Route::get('/history/list', [App\Http\Controllers\FrontController::class, 'listhistory'])->name('history.list')->middleware('auth');

//view user history order 

//view user history payment 

Route::get('/paymenthistory/list', [App\Http\Controllers\FrontController::class, 'paymenthistory'])->name('paymenthistory.list')->middleware('auth');

//view user history payment

// book search

Route::get('/books', [App\Http\Controllers\BookController::class, 'index'])->name('book.index');
Route::get('/books/search', [App\Http\Controllers\BookController::class, 'search'])->name('books.search');


//