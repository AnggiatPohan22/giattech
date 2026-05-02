<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ServiceController extends Controller
{
    /**
     * Display list of all services
     */
    public function index(): View
    {
        $services = Service::active()
            ->orderBy('order')
            ->get();

        return view('services.index', [
            'services' => $services,
        ]);
    }

    /**
     * Display a specific service by slug
     */
    public function show(string $slug): View|Response
    {
        $service = Service::active()
            ->where('slug', $slug)
            ->first();

        if (!$service) {
            abort(404, 'Service not found');
        }

        // Get other services untuk sidebar
        $otherServices = Service::active()
            ->where('id', '!=', $service->id)
            ->orderBy('order')
            ->limit(3)
            ->get();

        return view('services.show', [
            'service' => $service,
            'otherServices' => $otherServices,
        ]);
    }

    /**
     * Filter services by type
     */
    public function byType(string $type): View|Response
    {
        $validTypes = array_keys(Service::serviceTypes());

        if (!in_array($type, $validTypes)) {
            abort(404, 'Service type not found');
        }

        $services = Service::active()
            ->byType($type)
            ->get();

        return view('services.by-type', [
            'type' => $type,
            'services' => $services,
        ]);
    }
}
