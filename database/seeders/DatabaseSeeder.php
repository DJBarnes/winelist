<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use App\Models\UserLevel;
use Illuminate\Database\Seeder;

/**
 * The original's starting data: the three user levels, the admin user and
 * the wine list. The admin's password is config('winelist.demo_password')
 * (the original's was laravel4).
 */
class DatabaseSeeder extends Seeder
{
    /** [item number, name, pack, slot location], as in the original seeder. */
    private const ITEMS = [
        ['11482', 'Gallo Livingston Cellars Cabernet Sauvignon', '1.5 lit', 'F22C01'],
        ['11732', 'Gallo Livingston Cellars Merlot', '1.5 lit', 'F13A03'],
        ['11492', 'Gallo Livingston Cellars Chardonnay', '1.5 lit', 'F03B02'],
        ['11412', 'Gallo Livingston Cellars White Zin', '1.5 lit', 'G15A02'],
        ['11392', 'Gallo Livingston Cellars Chianti', '1.5 lit', 'C10C05'],
        ['11422', 'Gallo Livingston Cellars Burgundy', '1.5 lit', 'C27B02'],
        ['11432', 'Gallo Livingston Cellars Rhine', '1.5 lit', 'F11A03'],
        ['11462', 'Gallo Livingston Cellars Chablis Blanc', '1.5 lit', 'D17A02'],
        ['11472', 'Gallo Livingston Cellars Red Rose', '1.5 lit', 'F07A01'],
        ['11692', 'Gallo Livingston Cellars Blush Chablis', '1.5 lit', 'C04D02'],
        ['11483', 'Gallo Livingston Cellars Cabernet Sauvignon', '3.0 lit', 'C18A01'],
        ['11733', 'Gallo Livingston Cellars Merlot', '3.0 lit', 'C08A01'],
        ['11493', 'Gallo Livingston Cellars Chardonnay', '3.0 lit', 'C14A06'],
        ['11413', 'Gallo Livingston Cellars White Zin', '3.0 lit', 'C23B02'],
        ['11393', 'Gallo Livingston Cellars Chianti', '3.0 lit', 'F04A01'],
        ['11423', 'Gallo Livingston Cellars Burgundy', '3.0 lit', 'G08A01'],
        ['11433', 'Gallo Livingston Cellars Rhine', '3.0 lit', 'G20A06'],
        ['11463', 'Gallo Livingston Cellars Chablis Blanc', '3.0 lit', 'D20A03'],
        ['11473', 'Gallo Livingston Cellars Red Rose', '3.0 lit', 'G05B01'],
        ['11581', 'Gallo Twin Valley Cabernet Sauvignon', '750 ml', 'D02C04'],
        ['11661', 'Gallo Twin Valley Merlot', '750 ml', 'G04C03'],
        ['11591', 'Gallo Twin Valley Chardonnay', '750 ml', 'F16C07'],
        ['11582', 'Gallo Twin Valley Cabernet Sauvignon', '1.5 lit', 'D08C07'],
        ['11662', 'Gallo Twin Valley Merlot', '1.5 lit', 'G10C03'],
        ['11702', 'Gallo Twin Valley Cafe\' Zinfandel', '1.5 lit', 'F04C07'],
        ['11592', 'Gallo Twin Valley Chardonnay', '1.5 lit', 'E53B05'],
        ['11682', 'Gallo Twin Valley Hearty Burgundy', '1.5 lit', 'E59A05'],
        ['11651', 'Gallo Twin Valley White Zinfandel', '750 ml', 'D20C07'],
        ['11751', 'Gallo Twin Valley White Merlot', '750 ml', 'F20C04'],
        ['11772', 'Gallo Twin Valley Sauvignon Blanc', '1.5 lit', 'C14A02'],
        ['11652', 'Gallo Twin Valley White Zinfandel', '1.5 lit', 'F23A02'],
        ['11752', 'Gallo Twin Valley White Merlot', '1.5 lit', 'D14C01'],
        ['11611', 'Gallo Vermouth, Sweet', '750 ml', 'C07B03'],
        ['11621', 'Gallo Vermouth, Dry', '750 ml', 'D23A03'],
        ['11586', 'Gallo Twin Valley Cabernet Sauvignon', '6/4/187 ml', 'F08D01'],
        ['11666', 'Gallo Twin Valley Merlot', '6/4/187 ml', 'G25A01'],
        ['11596', 'Gallo Twin Valley Chardonnay', '6/4/187 ml', 'C03B03'],
        ['11656', 'Gallo Twin Valley White Zinfandel', '6/4/187 ml', 'G09B02'],
        ['11201', 'Gallo Fairbanks Sherry', '750 ml', 'D26C06'],
        ['11211', 'Gallo Fairbanks Cream Sherry', '750 ml', 'F10C03'],
        ['11221', 'Gallo Fairbanks White Port', '750 ml', 'C18C06'],
        ['11231', 'Gallo Fairbanks Dark Port', '750 ml', 'D24C03'],
        ['11202', 'Gallo Fairbanks Sherry', '1.5 lit', 'G10D04'],
        ['11212', 'Gallo Fairbanks Cream Sherry', '1.5 lit', 'G26C05'],
        ['11222', 'Gallo Fairbanks White Port', '1.5 lit', 'C02C04'],
        ['11232', 'Gallo Fairbanks Dark Port', '1.5 lit', 'D11A03'],
        ['11242', 'Gallo Fairbanks Pale Dry Sherry', '1.5 lit', 'E38A04'],
        ['11941', 'Andre\' Dry Champagne', '750 ml', 'C23A03'],
        ['11981', 'Andre\' Brut', '750 ml', 'E48B02'],
        ['11501', 'Andre\' Spumante', '750 ml', 'C07B01'],
        ['11511', 'Andre\' Strawberry', '750 ml', 'EE1AD'],
        ['11951', 'Andre\' Pink Champagne', '750 ml', 'E51B01'],
        ['11971', 'Andre\' Cold Duck', '750 ml', 'C14C01'],
        ['11883', 'Carlo Rossi Blush', '3.0 lit', 'C04A05'],
        ['11964', 'Carlo Rossi Cabernet Sauvignon', '4.0 lit', 'G18A01'],
        ['11804', 'Carlo Rossi Chianti', '4.0 lit', 'F16A06'],
        ['11834', 'Carlo Rossi White Zinfandel', '4.0 lit', 'D12A02'],
        ['11334', 'Carlo Rossi Paisano', '4.0 lit', 'G09A01'],
        ['11844', 'Carlo Rossi Burgundy', '4.0 lit', 'F09A02'],
        ['11824', 'Carlo Rossi Chablis', '4.0 lit', 'D03A02'],
        ['11854', 'Carlo Rossi Rhine', '4.0 lit', 'F19A01'],
        ['11814', 'Carlo Rossi Vin Rose', '4.0 lit', 'C12A05'],
        ['11884', 'Carlo Rossi Blush', '4.0 lit', 'G22A05'],
        ['11874', 'Carlo Rossi Sangria', '4.0 lit', 'F03B01'],
        ['11271', 'Gallo Sheffield Crm Sherry', '750 ml', 'D08C06'],
        ['11281', 'Gallo Sheffield Tawny Port', '750 ml', 'G14C07'],
        ['11291', 'Gallo Sheffield Very Dry Sherry', '750 ml', 'C20C06'],
        ['11272', 'Gallo Sheffield Crm Sherry', '1.5 lit', 'D18D02'],
        ['11282', 'Gallo Sheffield Tawny Port', '1.5 lit', 'E60A01'],
        ['11292', 'Gallo Sheffield Very Dry Sherry', '1.5 lit', 'E44A01'],
        ['11171', 'Boone\'s Sangria', '750 ml', 'G21B01'],
        ['11121', 'Boone\'s Strawberry Hill', '750 ml', 'D03B04'],
        ['11151', 'Boone\'s Blue Hawaiian', '750 ml', 'D02C03'],
        ['11191', 'Boone\'s Snow Creek Berry', '750 ml', 'G17B01'],
        ['11301', 'Boone\'s Strawberry Daiquiri', '750 ml', 'C17A03'],
        ['11321', 'Boone\'s Fuzzy Navel', '750 ml', 'D19A03'],
        ['12111', 'Mogen David Concord', '750 ml', 'E52B03'],
        ['12121', 'Mogen David Blackberry', '750 ml', 'F14C03'],
        ['12112', 'Mogen David Concord', '1.5 lit', 'C26C01'],
        ['12122', 'Mogen David Blackberry', '1.5 lit', 'G02C01'],
    ];

    public function run(): void
    {
        foreach (['Administrator', 'Employee Adjustment', 'Employee Readonly'] as $level) {
            UserLevel::create(['name' => $level]);
        }

        $admin = new User(['name' => 'Administrator', 'username' => 'admin', 'user_level_id' => 1]);
        $admin->password = config('winelist.demo_password');
        $admin->save();

        foreach (self::ITEMS as [$id, $name, $pack, $slot]) {
            Item::create(['id' => $id, 'name' => $name, 'pack' => $pack, 'slot_location' => $slot]);
        }
    }
}
