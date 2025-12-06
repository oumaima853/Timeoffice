<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\Notification;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function markAllAsRead()
    {
        $user = Auth::guard('employe')->user(); // Get the user object
    
        // Filter unread notifications by type (optional)
        $unreadReponseCongeNotifications = $user->unreadNotifications;
    
        // Mark filtered notifications as read (if any)
        if ($unreadReponseCongeNotifications->count() > 0) {
            $unreadReponseCongeNotifications->markAsRead();
        }
    
        return redirect()->back(); // Redirect back to the previous page
    
    
    
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
