<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Building;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Owner;
use App\Models\Partition;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  public function run()
  {
    $this->call([
      GeneralSettingSeeder::class,
      AdminSeeder::class,
      BasicSettingSeeder::class,
      UsersSeeder::class,
      LanguageSeeder::class,
      BlogSeeder::class,
      BlogCategorySeeder::class,
      BlogContentSeeder::class,
      BrandSeeder::class,
      CookieAlertSeeder::class,
      FacilitySeeder::class,
      FaqSeeder::class,
      FooterQuickLinkSeeder::class,
      FooterTextSeeder::class,
      GuestSeeder::class,
      HeroSliderSeeder::class,
      HeroStaticSeeder::class,
      HomeSectionSeeder::class,
      IntroCountInfoSeeder::class,
      IntroSectionSeeder::class,
      MailTemplateSeeder::class,
      MenuSeeder::class,
      OfflineGatewaySeeder::class,
      OnlineGatewaySeeder::class,
      PackagesTableSeeder::class,
      PackageBookingsTableSeeder::class,
      PackageCategoriesSeeder::class,
      PackageContentsSeeder::class,
      PackageCouponsSeeder::class,
      PackageLocationsSeeder::class,
      PackagePlanSeeder::class,
      PagesTableSeeder::class,
      PageContentsTableSeeder::class,
      PageHeadingsTableSeeder::class,
      PushSubscriptionsTableSeeder::class,
      RolesTableSeeder::class,
      RoomAmenitiesTableSeeder::class,
      RoomCategoriesTableSeeder::class,
      RoomCouponsSeeder::class,
      SectionHeadingsSeeder::class,
      SeosSeeder::class,
      ServicesSeeder::class,
      ServiceContentsSeeder::class,
      SocialLinksSeeder::class,
      TestimonialsSeeder::class,
      FrontendSeeder::class,
      ExtensionSeeder::class,
      PermissionSeeder::class,
    ]);

    // 1. Create base data FIRST
    $buildings = Building::factory(5)->create();
    $owners    = Owner::factory(5)->create();
    $agents    = Agent::factory(5)->create();
    $tenants   = Tenant::factory(5)->create();

    // 2. Rooms (after dependencies exist)
    // Room::factory()
    //   ->count(50)
    //   ->state(function () {
    //     return [
    //       'building_id' => Building::inRandomOrder()->value('id'),
    //       'owner_id'    => Owner::inRandomOrder()->value('id'),
    //       'agent_id'    => Agent::inRandomOrder()->value('id'),
    //     ];
    //   })
    //   ->create();

    // // 3. Departments + Employees
    // Department::factory()
    //   ->count(10)
    //   ->has(Employee::factory()->count(5))
    //   ->create();

    // // 4. Expense system
    // $categories = ExpenseCategory::factory()->count(9)->create();
    // $employees  = Employee::all();

    // Expense::factory()
    //   ->count(50)
    //   ->recycle($categories)
    //   ->recycle($employees)
    //   ->create();
  }
}
