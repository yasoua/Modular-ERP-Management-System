<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Cadre;
use App\Models\Career_title;
use App\Models\Role;
use App\Models\School;
use App\Models\School_Type;
use App\Models\Specialist;
use App\Models\Statu;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $role = new Role();
        $role->name = 'مدير';
        $role->save();

        $role = new Role();
        $role->name = 'مسوؤل';
        $role->save();

        $role = new Role();
        $role->name = 'موظف';
        $role->save();

        $user = new User();
        $user->name = 'yasoua';
        $user->email = 'yasoua.bhnan@infinitsofts.com';
        $user->password = '$2y$10$ACezKqPWJAQmUXXWMGRA2uLP7PRBjxaIpMTEmVrY3JWlG96sqJS.W';
        $user->role_id = 1;
        $user->school_id = 1;
        $user->status = 1;
        $user->pass = '123123123';
        $user->save();

        $cadre = new Cadre();
        $cadre->name = 'الحمدانية';
        $cadre->save();

        $cadre = new Cadre();
        $cadre->name = 'برطلة';
        $cadre->save();

        $cadre = new Cadre();
        $cadre->name = 'كوير';
        $cadre->save();

        $School_Type = new School_Type();
        $School_Type->name = 'ابتدائي';
        $School_Type->save();

        $School_Type = new School_Type();
        $School_Type->name = 'متوسط';
        $School_Type->save();

        $School_Type = new School_Type();
        $School_Type->name = 'ثانوي';
        $School_Type->save();

        $School_Type = new School_Type();
        $School_Type->name = 'اعدادي';
        $School_Type->save();

        $role = new Status();
        $role->name = 'لا يوجد';
        $role->color = 'bg-primary';
        $role->save();

        $role = new Status();
        $role->name = 'في انتظار الموافقة';
        $role->color = 'bg-warning';
        $role->save();

        $role = new Status();
        $role->name = 'تنسيب';
        $role->color = 'bg-danger';
        $role->save();

        $role = new Status();
        $role->name = 'تكملة نصاب';
        $role->color = 'bg-secondary';
        $role->save();

        $role = new Status();
        $role->name = 'تمت الموافقة';
        $role->color = 'bg-success';
        $role->save();

        $role = new Status();
        $role->name = 'رفض';
        $role->color = 'bg-success';
        $role->save();

        $role = new Status();
        $role->name = 'اجازة';
        $role->color = 'bg-info text-dark';
        $role->save();

        $role = new Status();
        $role->name = 'تقاعد';
        $role->color = 'bg-light text-dark border border-dark';
        $role->save();

        $school = new School();
        $school->name = 'لا يوجد';
        //$school->school_type_id = 'bg-white';
        $school->save();

        $career = new Career_title();
        $career->name = 'مدير/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'معاون/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'معاون/ة ملاحظ/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'مرشد/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'معلم/ة جامعي/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'مدرس/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'معلم/ة';
        $career->save();
        $career = new Career_title();
        $career->name = 'مدرس/ة مساعد/ة';
        $career->save();

        $career = new Specialist();
        $career->name = 'اللغة العربية';
        $career->save();
        $career = new Specialist();
        $career->name = 'اللغة الانكليزية';
        $career->save();
        $career = new Specialist();
        $career->name = 'اللغة السريانية';
        $career->save();
        $career = new Specialist();
        $career->name = 'اللغة الكردية';
        $career->save();
        $career = new Specialist();
        $career->name = 'التربية المسيحية';
        $career->save();
        $career = new Specialist();
        $career->name = 'التربية الاسلامية';
        $career->save();
        $career = new Specialist();
        $career->name = 'الرياضيات';
        $career->save();
        $career = new Specialist();
        $career->name = 'علوم الحاسوب';
        $career->save();
        $career = new Specialist();
        $career->name = 'التربية الرياضية';
        $career->save();
        $career = new Specialist();
        $career->name = 'الاحياء';
        $career->save();
        $career = new Specialist();
        $career->name = 'الفيزياء';
        $career->save();
        $career = new Specialist();
        $career->name = 'الكيمياء';
        $career->save();
        $career = new Specialist();
        $career->name = 'الاجتماعيات';
        $career->save();
        $career = new Specialist();
        $career->name = 'التربية الفنية';
        $career->save();



    }


}
