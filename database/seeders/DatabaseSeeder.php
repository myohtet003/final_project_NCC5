<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // Start User
        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password'=> Hash::make('admin12345'),

        ]);

        \App\Models\User::factory()->create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password'=> Hash::make('user12345'),

        ]);

        // End User

        // Start Category

        \App\Models\Category::factory()->create([
            'name' => 'Fiction',
            'photo' => 'fiction.png',
            'description' => 'Novels, short stories, and literature based on imagination',

        ]);

        \App\Models\Category::factory()->create([
            'name' => 'Non-fiction',
            'photo' => 'non_fiction.png',
            'description' => 'Factual books like biographies, history, self-help',

        ]);

        \App\Models\Category::factory()->create([
            'name' => 'Education',      
            'photo' => 'education.png',
            'description' => 'Textbooks, reference books, exam guides',

        ]);

        
        \App\Models\Category::factory()->create([
            'name' => 'Romance',
            'photo' => 'romance.png',
            'description' => 'Love stories and romantic fiction',

        ]);

        // End Category

        // Start Publisher

         \App\Models\Publisher::factory()->create([
            'name' => 'Seikku Cho Cho Publishing',
            'email' => 'info@seikkuchochopublishing.com',
            'phone' => '09-421234567',
            'address' => '73rd Street, Mandalay',            

        ]);

         \App\Models\Publisher::factory()->create([
            'name' => 'Lwin Oo Publishing House',
            'email' => 'lwinoo.books@gmail.com',
            'phone' => '09-258764321',
            'address' => 'Pazundaung Township, Yangon',            

        ]);

         \App\Models\Publisher::factory()->create([
            'name' => 'Ngwe Hmone Publishing',
            'email' => 'contact@ngwehmonebooks.com',
            'phone' => '09-43012345',
            'address' => 'Hledan, Kamayut Township, Yangon',            

        ]);

          \App\Models\Publisher::factory()->create([
            'name' => 'Myat Hmone Publishing House',
            'email' => 'info@myathmone.com',
            'phone' => '09-794567890',
            'address' => 'Pyay Road, Yangon University Campus',            

        ]);

          \App\Models\Publisher::factory()->create([
            'name' => 'Top Pan Publishing',
            'email' => 'toppanpublisher@gmail.com',
            'phone' => '09-456789012',
            'address' => '33rd Street, Kyauktada Township, Yangon',            

        ]);

        // End Publisher

        //Start Author
          \App\Models\Author::factory()->create([
            'name' => 'တက္ကသိုလ် ဘုန်းနိုင်',                    

        ]);

           \App\Models\Author::factory()->create([
            'name' => 'ရွှေဥဒေါင်း',                    

        ]);

          \App\Models\Author::factory()->create([
            'name' => 'ဆရာမ ဂျူး',                    

        ]);

         \App\Models\Author::factory()->create([
            'name' => 'Journal Kyaw Ma Ma Lay ',                    

        ]);

        \App\Models\Author::factory()->create([
            'name' => 'ခင်နှင်းယု',                    

        ]);

        \App\Models\Author::factory()->create([
            'name' => 'မြသန်းတင့်',                    

        ]);


        //End Author

        // Start Book

        \App\Models\Book::factory()->create([
            'name'          =>'မွန်ဟော်စီ',
            'category_id'   =>'1',
            'author_id'     =>'4',
            'publisher_id'  =>'3',
            'price'         =>'6500',
            'qty'           =>'0',
            'photo'         =>'mon.png',
            'description'   =>'စိတ်မှာ အလွှာတွေ အထပ်ထပ်ရှိသည်…။ စိတ်မှာ အခန်းငယ်ကလေးတွေ ရှိသည်…။',
            'status'        =>'',
            'remark'        =>'',
        ]);

        \App\Models\Book::factory()->create([
            'name'          =>'အမှတ်တရ',
            'category_id'   =>'4',
            'author_id'     =>'3',
            'publisher_id'  =>'2',
            'price'         =>'6000',
            'qty'           =>'15',
            'photo'         =>'juu.png',
            'description'   =>'အစစအရာရာ ဆန့်ကျင်နေသည့် ကျွန်မတို့ နှစ်ဦးအတွက် တစ်သက်တာ ခွဲခွာရခြင်းသည် သိပ်တောင် အံ့ဩစရာ မရှိဘူး ထင်ပါရဲ့လေ..',
            'status'        =>'',
            'remark'        =>'',

        ]);

       \App\Models\Book::factory()->create([
            'name'          => 'လေလွင့်သူ',
            'category_id'   => '1', 
            'author_id'     => '6', 
            'publisher_id'  => '3', 
            'price'         => '6500',
            'qty'           => '12',
            'photo'         => 'The_Catcher_In_the_Rye.jpg',
            'description'   => 'A coming-of-age novel about teenage alienation.',
            'status'        => '',
            'remark'        => '',
        ]);

        \App\Models\Book::factory()->create([
            'name'          =>'သူလိုလူ',
            'category_id'   =>'2',
            'author_id'     =>'5',
            'publisher_id'  =>'5',
            'price'         =>'3800',
            'qty'           =>'10',
            'photo'         =>'thu_lo_lu.jpg',
            'description'   =>'',
            'status'        =>'',
            'remark'        =>'',

        ]);

        \App\Models\Book::factory()->create([
            'name'          =>'ပျားရည်အိုင်',
            'category_id'   =>'4',
            'author_id'     =>'5',
            'publisher_id'  =>'4',
            'price'         =>'4200',
            'qty'           =>'10',
            'photo'         =>'pyar_yay_eai.jpg',
            'description'   =>'Romantic fiction novel.',
            'status'        =>'',
            'remark'        =>'',

        ]);

      
        // End Book
    }
}
