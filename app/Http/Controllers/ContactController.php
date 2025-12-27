<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{

    public function index(): View
    {
        try {

            $admins = AppUser::where('role', 'admin')
                ->where('is_active', true)
                ->with(['contact', 'profile']) 
                ->orderBy('is_trusted', 'desc') 
                ->orderBy('created_at', 'desc')
                ->get();
                
            $superAdmin = AppUser::where('role', 'admin')
                ->where('is_active', true)
                ->orderBy('is_trusted', 'desc')
                ->orderBy('id', 'asc')
                ->with('contact')
                ->first();
            
            $systemContact = [
                'phone' => '0999999999',
                'whatsapp' => '0999999999',
                'email' => 'support@realestate.com',
                'address' => 'دمشق - المزة - شارع الرئيس',
                'working_hours' => 'من السبت إلى الخميس: 9:00 ص - 5:00 م',
                'emergency_phone' => '0999999999'
            ];
            
            $socialMedia = [
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'youtube' => '#',
                'telegram' => '#'
            ];
            
            return view('contact.index', compact(
                'admins',
                'superAdmin',
                'systemContact',
                'socialMedia'
            ));
            
        } catch (\Exception $e) {
            return view('contact.index', [
                'admins' => collect(),
                'superAdmin' => null,
                'systemContact' => [
                    'phone' => '0999999999',
                    'whatsapp' => '0999999999',
                    'email' => 'support@realestate.com',
                    'address' => 'دمشق - المزة - شارع الرئيس',
                    'working_hours' => 'من السبت إلى الخميس: 9:00 ص - 5:00 م'
                ],
                'socialMedia' => [
                    'facebook' => '#',
                    'instagram' => '#',
                    'twitter' => '#'
                ]
            ]);
        }
    }
    
    
   
    
}