<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AirportTransferZone;
use App\Models\ContactMessage;
use App\Models\Driver;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\TourPackage;
use App\Models\Vehicle;
use App\Services\WhatsAppService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'activePackagesCount' => TourPackage::active()->where('category', '!=', 'airport_transfer')->where('category', '!=', 'daily_car_rental')->count(),
            'totalPackagesCount' => TourPackage::where('category', '!=', 'airport_transfer')->where('category', '!=', 'daily_car_rental')->count(),
            'activeVehiclesCount' => Vehicle::active()->count(),
            'totalVehiclesCount' => Vehicle::count(),
            'driversCount' => Driver::active()->count(),
            'galleryCount' => GalleryItem::active()->count(),
            'reviewsCount' => Review::where('is_placeholder', false)->active()->count(),
            'unreadMessagesCount' => ContactMessage::where('is_read', false)->count(),
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
            'whatsappPlaceholder' => WhatsAppService::isPlaceholder(),
        ]);
    }
}
